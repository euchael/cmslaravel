<?php

namespace App\Http\View\Composers;

use App\Models\Menu;
use Illuminate\View\View;

class MenuComposer
{
    public function compose(View $view): void
    {
        $user = auth()->user();

        $sidebarMenus = Menu::where('status', 'Active')
            ->orderBy('order')
            ->get()
            ->filter(function (Menu $menu) use ($user) {
                if (!$user) return false;
                if (!$menu->permission) return true;
                try {
                    return $user->hasPermissionTo($menu->permission);
                } catch (\Exception $e) {
                    return false;
                }
            });

        $view->with('sidebarMenus', $sidebarMenus);
    }
}
