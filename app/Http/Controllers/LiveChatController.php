<?php

namespace App\Http\Controllers;

use App\Models\User;

class LiveChatController extends Controller
{
    public function index()
    {
        // Fetch all users except the logged-in one and exclude endusers
        $users = User::where('id', '!=', auth()->id())
            ->where('role', '!=', 'enduser')
            ->get();

        return view('admin.live_chat.index', compact('users'));
    }
}
