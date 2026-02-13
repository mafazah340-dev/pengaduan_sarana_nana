<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Proses login (USERNAME + PASSWORD)
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('username', 'password'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // 🔑 CEK ROLE
            if ($user->role === 'admin') {
                return redirect()->route('admin.index');
            }

            if ($user->role === 'kepsek') {
                return redirect()->route('kepsek.dashboard'); 
                // atau route khusus kepsek kalau ada
            }

            // Default → siswa
             return redirect()->to('/#kirim-aspirasi')->with('login_redirect', true);
        }

        return back()->with('error', 'Username atau Password salah');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
