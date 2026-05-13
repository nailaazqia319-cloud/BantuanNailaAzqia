<?php

// =========================================
// File: Auth/PenerimaAuthController.php
// =========================================

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenerimaAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.penerima-login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role !== 'penerima') {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akses hanya untuk penerima.'
                ]);
            }

            return redirect('/penerima/dashboard')
                ->with('success', 'Login penerima berhasil');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}