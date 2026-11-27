<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Menampilkan halaman profil
    public function index()
    {
        return view('profile', [
            'user' => Auth::user(),
        ]);
    }

    // Update nama, username, dan email
    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'nullable', 'string', 'max:50',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required', 'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // Ganti password
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // Model User memakai cast 'hashed' (Laravel 11+), jadi tidak perlu Hash::make.
        // Kalau Laravel 10 ke bawah, ganti jadi Hash::make($request->password).
        Auth::user()->update([
            'password' => $request->password,
        ]);

        return back()->with('success', 'Password berhasil diganti.');
    }
}