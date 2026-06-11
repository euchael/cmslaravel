<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active'      => User::whereNotNull('email_verified_at')->count(),
            'pending'     => User::whereNull('email_verified_at')->count(),
            'today'       => User::whereDate('created_at', today())->count(),
            'by_role'     => Role::withCount('users')->get()->pluck('users_count', 'name'),
        ];

        return view('dashboard', compact('stats'));
    }
}
