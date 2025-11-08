<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\DB;

class LogSuccessfulLogout
{
    public function handle(Logout $event)
    {
        $user = $event->user;

        if ($user) {
            $user->update([
                'last_activity_at' => now(), // mark last seen time
            ]);

            // Optional: store logout time in login history
            DB::table('user_logins')
                ->where('user_id', $user->id)
                ->orderByDesc('id')
                ->limit(1)
                ->update(['logged_out_at' => now()]);
        }
    }
}
