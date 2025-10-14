<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::orderBy('name')->get();
        $roles = Role::with('permissions')->orderBy('name')->get();
        return view('permissions.index', compact('permissions','roles'));
    }

    public function assign(Request $request)
    {
        $data = $request->validate([
            'role_id' => ['required','exists:roles,id'],
            'permission_ids' => ['array']
        ]);
        $role = Role::findOrFail($data['role_id']);
        $role->permissions()->sync($request->input('permission_ids', []));
        return back()->with('success','Permissions diperbarui untuk role.');
    }
}