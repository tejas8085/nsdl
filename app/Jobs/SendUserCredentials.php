<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class SendUserCredentials implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $password;
    protected $services;
    protected $payable;
    protected $sendFullNotification;

    /**
     * Create a new job instance.
     *
     * @param  object  $user
     * @param  string  $password
     * @param  array   $services
     * @param  float   $payable
     * @param  bool    $sendFullNotification
     */
    public function __construct($user, $password, $services, $payable, $sendFullNotification = true)
    {
        $this->user                  = $user;
        $this->password              = $password;
        $this->services              = $services;
        $this->payable               = $payable;
        $this->sendFullNotification  = $sendFullNotification;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $user = $this->user;
        $domain = $user->domain_name;
        $acceptUrl = route('user.accept', $user->id);

        // ----------------
        // Format services summary
        // ----------------
        $serviceSummary = "";
        foreach ($this->services as $s) {
            $serviceSummary .= "- {$s['name']} : ₹{$s['cost']} per month";
            if (!empty($s['sub_service'])) $serviceSummary .= " | Sub: {$s['sub_service']}";
            if (!empty($s['provider']))    $serviceSummary .= " | Provider: {$s['provider']}";
            if (!empty($s['circle']))      $serviceSummary .= " | Circle: {$s['circle']}";
            $serviceSummary .= "\n";
        }

        // ----------------
        // WhatsApp Notification
        // ----------------
        $whatsappUrl   = config('services.whatsapp.url');
        $whatsappToken = config('services.whatsapp.token');

        if ($user->phone && $whatsappUrl && $whatsappToken) {
            $phone = strlen($user->phone) === 10 ? '91'.$user->phone : $user->phone;
            $whatsAppMessage = "Hello {$user->iname},\n\n".
                "Your account has been created on *https://{$domain}*.\n".
                "Role: {$user->role}\nCompany: {$user->company_name}\nDomain: {$domain}\n".
                "Services:\n{$serviceSummary}".
                "Tenure: {$user->tenure} month(s)\nAdvance Payment: ₹{$user->advance_payment}\n".
                "Discount: ".($user->discount_type ? "{$user->discount_value} ({$user->discount_type})" : "N/A")."\n".
                "Total Payable: ₹{$this->payable}\n".
                "Login: https://{$domain}/login\nID: {$user->email}\nPassword: {$this->password}\n".
                "Accept user: {$acceptUrl}\nSupport: support@tpipay.ai, +91 9040888400";

            try {
                $response = Http::timeout(10)->post($whatsappUrl, [
                    'api_token' => $whatsappToken,
                    'mobile'    => $phone,
                    'message'   => $whatsAppMessage,
                ]);
                if (!$response->successful()) {
                    \Log::error('WhatsApp API error', [
                        'status' => $response->status(),
                        'body'   => $response->body(),
                        'phone'  => $phone
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('WhatsApp API exception', [
                    'message' => $e->getMessage(),
                    'phone'   => $phone
                ]);
            }
        }

        // ----------------
        // Email Notification
        // ----------------
        if ($user->email) {
            try {
                $view = $this->sendFullNotification ? 'emails.new_account' : 'emails.simple_account';

                Mail::send($view, [
                    'user'           => $user,
                    'password'       => $this->password,
                    'acceptUrl'      => $acceptUrl,
                    'serviceSummary' => $serviceSummary,
                    'advance'        => $user->advance_payment,
                    'discountType'   => $user->discount_type,
                    'discountValue'  => $user->discount_value,
                    'tenure'         => $user->tenure,
                    'payable'        => $this->payable
                ], function ($mail) use ($user) {
                    $mail->to($user->email)
                         ->subject("Welcome - Your Login Credentials");
                });
            } catch (\Exception $e) {
                \Log::error('Email sending error', [
                    'message' => $e->getMessage(),
                    'email'   => $user->email
                ]);
            }
        }
    }
}
