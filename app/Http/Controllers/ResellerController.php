<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\EndUserOnboarding;

class ResellerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:reseller');
    }

    public function dashboard()
    {
        $endusers = Auth::user()->endusers()->with('endUserOnboarding')->get();
        return view('admin.dashboard', compact('endusers'));
    }

    public function approve($id)
    {
        $onboarding = EndUserOnboarding::findOrFail($id);
        if($onboarding->user->parent_id != Auth::id()) abort(403);
        $onboarding->status = 'approved';
        $onboarding->save();
        return back()->with('success','Approved');
    }

    public function reject($id)
    {
        $onboarding = EndUserOnboarding::findOrFail($id);
        if($onboarding->user->parent_id != Auth::id()) abort(403);
        $onboarding->status = 'rejected';
        $onboarding->save();
        return back()->with('success','Rejected');
    }

    public function requestMoreDocs($id)
    {
        $onboarding = EndUserOnboarding::findOrFail($id);
        if($onboarding->user->parent_id != Auth::id()) abort(403);
        $onboarding->status = 'pending';
        $onboarding->save();
        return back()->with('success','Requested more documents');
    }
}
