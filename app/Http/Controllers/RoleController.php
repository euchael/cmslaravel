<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $roles      = Role::with('permissions', 'users')->get();
        $users      = User::with('roles')->latest()->get();
        $totalUsers = $users->count();
        $permissions = Permission::orderBy('name')->get();

        if ($request->filled('search')) {
            $search = $request->search;
            $users = $users->filter(fn($u) =>
                str_contains(strtolower($u->name), strtolower($search)) ||
                str_contains(strtolower($u->email), strtolower($search))
            );
        }

        return view('roles.index', compact('roles', 'users', 'totalUsers', 'permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
        ]);

        $role = Role::create(['name' => $request->name]);

        if ($request->filled('permissions')) {
            $role->syncPermissions($request->input('permissions', []));
        }

        return redirect()->route('roles.index')
            ->with('success', "Role \"{$role->name}\" berhasil dibuat.");
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => "required|string|max:100|unique:roles,name,{$role->id}",
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->input('permissions', []));

        return redirect()->route('roles.index')
            ->with('success', "Role \"{$role->name}\" berhasil diperbarui.");
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'Administrator') {
            return redirect()->route('roles.index')
                ->with('error', 'Role Administrator tidak dapat dihapus.');
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', "Role \"{$role->name}\" berhasil dihapus.");
    }
}
