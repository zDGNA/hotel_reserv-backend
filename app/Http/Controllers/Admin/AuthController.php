<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)
            ->whereIn('role', ['admin', 'cashier'])
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau password salah, atau akun tidak memiliki akses admin.',
            ])->withInput($request->only('email'));
        }

        // Simpan data user ke session
        session([
            'admin_user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ],
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Selamat datang, {$user->name}!");
    }

    public function logout(Request $request)
    {
        session()->forget('admin_user');
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Berhasil logout.');
    }
}
