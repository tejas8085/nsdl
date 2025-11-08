<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Create Razorpay Order + Local Transaction
     */
    public function createOrder(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        // ✅ Create Razorpay Order
        $order = $api->order->create([
            'receipt'         => uniqid('TPIPAY_'),
            'amount'          => $request->amount, // in paisa
            'currency'        => 'INR',
            'payment_capture' => 1
        ]);

// ✅ Store pending transaction in DB
$transaction = PaymentTransaction::create([
    'user_id'           => auth()->id(),
    'service_name'      => $request->service_name ?? 'Unknown',
    'amount'            => $request->amount / 100, // INR
    'razorpay_order_id' => $order['id'],           // MUST be saved
    'status'            => 'pending',
]);

        return response()->json([
            'key'               => env('RAZORPAY_KEY'),
            'amount'            => $order['amount'],
            'currency'          => $order['currency'],
            'razorpay_order_id' => $order['id'],
            'tpipay_order_id'   => $transaction->id,       // ✅ Local transaction id
        ]);
    }

  public function verify(Request $request)
{
    $data = $request->all();

    try {
        // Verify signature
        $generated_signature = hash_hmac(
            'sha256',
            $data['razorpay_order_id'].'|'.$data['razorpay_payment_id'],
            env('RAZORPAY_SECRET')
        );

        if ($generated_signature !== $data['razorpay_signature']) {
            return response()->json(['success' => false, 'message' => 'Signature mismatch']);
        }

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $payment = $api->payment->fetch($data['razorpay_payment_id']);

        $localStatus = match ($payment->status) {
            'captured', 'authorized' => 'success',
            'failed'                 => 'failed',
            default                  => 'pending',
        };

        // ✅ Update the transaction (find by order_id)
        $transaction = PaymentTransaction::where('razorpay_order_id', $data['razorpay_order_id'])->first();

        if ($transaction) {
            $transaction->update([
                'razorpay_payment_id' => $data['razorpay_payment_id'], // ✅ Store payment id
                'amount'              => $payment->amount / 100,       // ✅ Ensure amount updated
                'status'              => $localStatus,
            ]);
        } else {
            // If not found, create fallback log
            Log::error("Transaction not found for order_id: ".$data['razorpay_order_id']);
        }

        // ✅ Update user if success
        if ($localStatus === 'success') {
            $user = auth()->user();
            $user->is_paid = 1;
            $user->payment_status = 'paid';
            $user->save();

            auth()->setUser($user->fresh());
        }

        return response()->json(['success' => true, 'status' => $localStatus]);

    } catch (\Exception $e) {
        Log::error('Payment verification failed: '.$e->getMessage());
        return response()->json(['success' => false, 'message' => 'Verification error']);
    }
}

   public function webhook(Request $request)
{
    $payload   = $request->getContent();
    $signature = $request->header('X-Razorpay-Signature');

    $expected = hash_hmac('sha256', $payload, env('RAZORPAY_WEBHOOK_SECRET'));

    if ($signature !== $expected) {
        return response()->json(['status' => 'invalid signature'], 400);
    }

    $event = json_decode($payload, true);

    if ($event['event'] === 'payment.captured') {
        $payment = $event['payload']['payment']['entity'];

        PaymentTransaction::where('razorpay_order_id', $payment['order_id'])
            ->update([
                'razorpay_payment_id' => $payment['id'],
                'amount'              => $payment['amount'] / 100,
                'status'              => 'success',
            ]);
    }

    return response()->json(['status' => 'ok']);
}

}
