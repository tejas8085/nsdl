<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\User;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::orderBy('type')->get();
        return view('admin.permissions.index', compact('permissions'));
    }

    public function create()
    {
        return view('admin.permissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:permissions,slug',
            'type' => 'required|string|max:50',
        ]);

        Permission::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'type' => $request->type,
        ]);

        return redirect()->route('admin.permissions.index')->with('success', 'Permission created successfully!');
    }

    public function getUserPermissions($id)
{
    $permissionIds = \App\Models\UserPermission::where('user_id', $id)->pluck('permission_id');
    return response()->json($permissionIds);
}

public function assignPermissions(Request $request)
{
    try {
        $user = User::findOrFail($request->user_id);

        // Sync permissions (detach + attach)
        $user->permissions()->sync($request->permissions ?? []);

        return response()->json(['success' => true, 'message' => 'Permissions updated successfully']);
    } catch (\Exception $e) {
        \Log::error('Permission Update Error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Error updating permissions: ' . $e->getMessage()
        ], 500);
    }
}


}
