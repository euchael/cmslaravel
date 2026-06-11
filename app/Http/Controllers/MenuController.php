<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $menus = Menu::when($request->search, function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('path', 'like', '%' . $request->search . '%');
        })->orderBy('order')->get();

        $permissions = Permission::orderBy('name')->get();

        return view('account.list-menu', compact('menus', 'permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'path'       => 'required|string|max:255',
            'icon'       => 'nullable|string|max:100',
            'group'      => 'nullable|string|max:100',
            'permission' => 'nullable|string|max:100',
            'status'     => 'required|in:Active,Inactive',
        ]);

        $maxOrder = Menu::max('order') ?? 0;

        Menu::create([
            'name'       => $request->name,
            'icon'       => $request->icon ?? 'bx-circle',
            'path'       => $request->path,
            'group'      => $request->group,
            'permission' => $request->permission ?: null,
            'status'     => $request->status,
            'order'      => $maxOrder + 1,
        ]);

        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'path'       => 'required|string|max:255',
            'icon'       => 'nullable|string|max:100',
            'group'      => 'nullable|string|max:100',
            'permission' => 'nullable|string|max:100',
            'status'     => 'required|in:Active,Inactive',
        ]);

        $menu->update([
            'name'       => $request->name,
            'icon'       => $request->icon ?? 'bx-circle',
            'path'       => $request->path,
            'group'      => $request->group,
            'permission' => $request->permission ?: null,
            'status'     => $request->status,
        ]);

        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return back()->with('success', 'Menu berhasil dihapus.');
    }
}
