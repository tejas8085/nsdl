<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SystemActivityController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $selectedRoles = $request->input('roles', []);
        $perPage = $request->input('per_page', 15); // items per page

        $applyRoleFilter = !empty($selectedRoles) && !in_array('all', $selectedRoles);

        $activities = DB::table('user_logins')
            ->join('users', 'user_logins.user_id', '=', 'users.id')
            ->select(
                'users.id as user_id',
                'users.name',
                'users.role',
                'user_logins.ip_address',
                'user_logins.logged_in_at',
                'user_logins.logged_out_at'
            )
            ->whereDate('user_logins.logged_in_at', $date)
            ->when($applyRoleFilter, function ($query) use ($selectedRoles) {
                $query->whereIn('users.role', $selectedRoles);
            })
            ->orderByDesc('user_logins.logged_in_at')
            ->paginate($perPage)
            ->withQueryString()
            ->through(function ($item) {
                $item->status = is_null($item->logged_out_at) ? 'online' : 'logout';
                return $item;
            });

        $roles = DB::table('users')->distinct()->pluck('role');

        return view('admin.login.activity', compact('activities', 'date', 'roles', 'selectedRoles'));
    }
}
