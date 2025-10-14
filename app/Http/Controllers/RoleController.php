<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('permissions')->paginate(10);
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:roles,slug'],
        ]);
        Role::create($data);
        return redirect()->route('roles.index')->with('success', 'Role dibuat.');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::orderBy('name')->get();
        $rolePermIds = $role->permissions()->pluck('permissions.id')->toArray();
        return view('roles.edit', compact('role','permissions','rolePermIds'));
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:roles,slug,'.$role->id],
            'permissions' => ['array']
        ]);

        $role->update(['name' => $data['name'], 'slug' => $data['slug']]);
        $role->permissions()->sync($request->input('permissions', []));
        return redirect()->route('roles.index')->with('success','Role diperbarui.');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success','Role dihapus.');
    }
}