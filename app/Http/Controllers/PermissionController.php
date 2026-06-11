<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    private array $roleColors = [
        'Administrator'   => 'bg-label-primary',
        'Manager'         => 'bg-label-warning',
        'Users'           => 'bg-label-success',
        'Support'         => 'bg-label-info',
        'Restricted User' => 'bg-label-danger',
    ];

    public function index()
    {
        $permissions = Permission::with('roles')->orderBy('name')->get();
        $roleColors  = $this->roleColors;

        // Map permission name → menu yang menggunakannya
        $menuMap = \App\Models\Menu::whereNotNull('permission')
            ->get()
            ->groupBy('permission')
            ->map(fn($items) => $items->pluck('name')->join(', '));

        return view('permissions.index', compact('permissions', 'roleColors', 'menuMap'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:permissions,name',
        ]);

        Permission::create(['name' => $request->name]);

        return redirect()->route('permissions.index')
            ->with('success', "Permission \"{$request->name}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => "required|string|max:100|unique:permissions,name,{$permission->id}",
        ]);

        $permission->update(['name' => $request->name]);

        return redirect()->route('permissions.index')
            ->with('success', "Permission \"{$permission->name}\" berhasil diperbarui.");
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()->route('permissions.index')
            ->with('success', "Permission \"{$permission->name}\" berhasil dihapus.");
    }
}
