<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'Active') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->status === 'Pending') {
                $query->whereNull('email_verified_at');
            }
        }

        $users   = $query->latest()->paginate(10)->withQueryString();
        $total   = User::count();
        $active  = User::whereNotNull('email_verified_at')->count();
        $pending = User::whereNull('email_verified_at')->count();
        $today   = User::whereDate('created_at', today())->count();
        $roles   = Role::orderBy('name')->get();

        return view('users.list', compact('users', 'total', 'active', 'pending', 'today', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['nullable', 'string', 'exists:roles,name'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->filled('role')) {
            $user->assignRole($request->role);
        }

        return redirect()->route('users.list')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', "unique:users,email,{$user->id}"],
            'role'  => ['nullable', 'string', 'exists:roles,name'],
        ]);

        $user->update(['name' => $request->name, 'email' => $request->email]);

        $user->syncRoles($request->filled('role') ? [$request->role] : []);

        return redirect()->route('users.list')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.list')
                ->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('users.list')
            ->with('success', 'User berhasil dihapus.');
    }

    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', 'string', 'exists:roles,name'],
        ]);

        $user->syncRoles([$request->role]);

        return back()->with('success', "Role \"{$request->role}\" ditetapkan ke {$user->name}.");
    }
}
