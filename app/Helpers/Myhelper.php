<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class Myhelper
{
    public static function can($permission)
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        // Adjust logic to match your permission system
        // Example: checking a 'permissions' relationship
        return $user->permissions()->where('slug', $permission)->exists();
    }
}
