<?php

// ==========================================
// File: Auth/RegisterPenerimaController.php
// ==========================================

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterPenerimaController extends Controller
{
    public function index()
    {
        return view('auth.register-penerima');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'penerima'
        ]);

        return redirect('/login')
            ->with('success', 'Registrasi penerima berhasil');
    }
}