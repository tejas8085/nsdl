<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');

        $webhookSecret = env('RAZORPAY_WEBHOOK_SECRET');

        try {
            // ✅ Verify signature
            $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);
            if ($signature !== $expectedSignature) {
                Log::warning('Razorpay Webhook: Invalid signature', ['payload' => $payload]);
                return response()->json(['status' => 'invalid signature'], 400);
            }

            $data = json_decode($payload, true);
            Log::info('Razorpay Webhook received', $data);

            $event = $data['event'] ?? null;
            $paymentId = $data['payload']['payment']['entity']['id'] ?? null;
            $orderId = $data['payload']['payment']['entity']['order_id'] ?? null;
            $status = $data['payload']['payment']['entity']['status'] ?? null;
            $amount = $data['payload']['payment']['entity']['amount'] ?? null;

            if (!$orderId || !$paymentId) {
                return response()->json(['status' => 'missing order/payment id'], 400);
            }

            // ✅ Map Razorpay → local status
            $localStatus = match ($status) {
                'captured', 'authorized' => 'success',
                'failed'                 => 'failed',
                default                  => 'pending',
            };

            // ✅ Update transaction
            $transaction = PaymentTransaction::where('razorpay_order_id', $orderId)->first();
            if ($transaction) {
                $transaction->update([
                    'razorpay_payment_id' => $paymentId,
                    'status'              => $localStatus,
                    'amount'              => $amount / 100, // convert paisa → INR
                ]);
            }

            // ✅ Update user on success
            if ($localStatus === 'success' && $transaction) {
                $user = $transaction->user;
                $user->is_paid = 1;
                $user->payment_status = 'paid';
                $user->save();
            }

            return response()->json(['status' => 'success'], 200);

        } catch (\Exception $e) {
            Log::error('Razorpay Webhook Error', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'error'], 500);
        }
    }
}
