<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;

class LogSuccessfulLogin
{
    public function handle(Login $event)
    {
        $user = $event->user;

        // Update the user's last login info
        $user->last_login_at = now();
        $user->last_login_ip = request()->ip();
        $user->save();

        // Optional: Store in a separate table for history
        DB::table('user_logins')->insert([
            'user_id' => $user->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'logged_in_at' => now(),
        ]);
    }
}
