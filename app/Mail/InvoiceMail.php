<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;
    public $invoicePath;

    public function __construct($transaction, $invoicePath)
    {
        $this->transaction = $transaction;
        $this->invoicePath = $invoicePath;
    }

    public function build()
    {
        return $this->subject('Your Transaction Invoice')
            ->view('emails.invoice')
            ->attach($this->invoicePath);
    }
}
