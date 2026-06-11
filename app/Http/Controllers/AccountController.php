<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index()
    {
        return view('account.index', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'organization' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:255',
            'state'        => 'nullable|string|max:100',
            'zip_code'     => 'nullable|string|max:10',
            'country'      => 'nullable|string|max:100',
            'language'     => 'nullable|string|max:10',
            'timezone'     => 'nullable|string|max:10',
            'currency'     => 'nullable|string|max:20',
        ]);

        Auth::user()->update([
            'name'         => $request->first_name . ' ' . $request->last_name,
            'first_name'   => $request->first_name,
            'last_name'    => $request->last_name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'organization' => $request->organization,
            'address'      => $request->address,
            'state'        => $request->state,
            'zip_code'     => $request->zip_code,
            'country'      => $request->country,
            'language'     => $request->language,
            'timezone'     => $request->timezone,
            'currency'     => $request->currency,
        ]);

        return back()->with('success', 'Perubahan berhasil disimpan.');
    }
}
