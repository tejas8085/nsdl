<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use PDF; 


class PaymentTransactionController extends Controller
{
    public function index()
    {
        $transactions = PaymentTransaction::with('user')->latest()->paginate(20);

        return view('admin.service-payment.index', compact('transactions'));
    }

 public function approve($id)
{
    $transaction = PaymentTransaction::findOrFail($id);

    $transaction->status = 'approved';
    $transaction->approved_at = now(); // ✅ add approved date
    $invoicePath = $this->generateInvoice($transaction);
    $transaction->invoice_path = $invoicePath; // ✅ save path
    $transaction->save();

    // send mail / whatsapp (already there)
    \Mail::to($transaction->user->email)->send(new \App\Mail\InvoiceMail($transaction, $invoicePath));
    $this->sendWhatsAppMessage($transaction->user->phone, $invoicePath);

    return back()->with('success', 'Transaction approved and invoice sent.');
}


public function reject($id)
{
    $transaction = PaymentTransaction::findOrFail($id);
    $transaction->status = 'rejected';
    $transaction->save();

    // Notify user via email/whatsapp
    \Mail::to($transaction->user->email)->send(new \App\Mail\TransactionRejectedMail($transaction));

    return back()->with('error', 'Transaction rejected.');
}

protected function generateInvoice($transaction)
{
    // Ensure the directory exists
    $directory = storage_path("app/public/invoices");
    if (!file_exists($directory)) {
        mkdir($directory, 0755, true);
    }

    $filePath = $directory . "/invoice-{$transaction->id}.pdf";

    $pdf = PDF::loadView('admin.invoices.transaction', compact('transaction'));
    $pdf->save($filePath);

    // Return the relative path for storage linking
    return "invoices/invoice-{$transaction->id}.pdf";
}


    protected function sendWhatsAppMessage($phone, $invoicePath)
{
    // Placeholder logic (you can integrate Twilio or WhatsApp API here later)
    \Log::info("WhatsApp message would be sent to {$phone} with invoice: {$invoicePath}");
}

}
