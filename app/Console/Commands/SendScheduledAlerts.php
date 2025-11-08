<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Alert;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendScheduledAlerts extends Command
{
    protected $signature = 'alerts:send';
    protected $description = 'Send alerts scheduled for their start_time';

    public function handle()
    {
        $now = now();
        $alerts = Alert::where('status', 'active')
            ->whereNotNull('start_time')
            ->where('start_time', '<=', $now)
            ->where(function ($q) use ($now) {
                $q->whereNull('end_time')->orWhere('end_time', '>=', $now);
            })
            ->whereNull('sent_at') // only send once
            ->get();

        if ($alerts->isEmpty()) {
            $this->info('No alerts to send at ' . $now);
            return;
        }

        foreach ($alerts as $alert) {
            $users = User::whereIn('role', $alert->target_roles)->get();

            $whatsappUrl = config('services.whatsapp.url');
            $whatsappToken = config('services.whatsapp.token');

            foreach ($users as $user) {
                $message = "📢 *New Alert: {$alert->title}*\n\n{$alert->description}\n\nSupport:\nEmail: support@tpipay.ai\nPhone: +91 9040888400\nWebsite: https://nsdl.tpipay.ai/";

                // WhatsApp
                if (in_array('whatsapp', $alert->type) && $user->phone && $whatsappUrl && $whatsappToken) {
                    $phone = strlen($user->phone) === 10 ? '91' . $user->phone : $user->phone;
                    try {
                        Http::timeout(10)->post($whatsappUrl, [
                            'api_token' => $whatsappToken,
                            'mobile' => $phone,
                            'message' => $message,
                            'image' => 'https://i.ibb.co/DPZzVdFB/tpipay-nsdl-logo.jpg',
                        ]);
                    } catch (\Exception $e) {
                        Log::error('Scheduled WhatsApp error', ['error' => $e->getMessage(), 'phone' => $phone]);
                    }
                }

                // Email
                if (in_array('email', $alert->type) && $user->email) {
                    try {
                        Mail::send('emails.alert_notification', [
                            'user'  => $user,
                            'alert' => $alert,
                        ], function ($mail) use ($user, $alert) {
                            $mail->to($user->email)->subject("📢 Scheduled Alert: {$alert->title}");
                        });
                    } catch (\Exception $e) {
                        Log::error('Scheduled Email error: ' . $e->getMessage());
                    }
                }
            }

            $alert->update(['sent_at' => now()]); // mark as sent
            $this->info("Alert '{$alert->title}' sent successfully.");
        }
    }
}
