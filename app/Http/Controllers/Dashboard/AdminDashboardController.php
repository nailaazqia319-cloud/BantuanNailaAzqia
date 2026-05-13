<?php

// =============================================
// File: Dashboard/AdminDashboardController.php
// =============================================

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Pastikan hanya admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak');
        }

        return view('dashboard.admin', [
            'title' => 'Dashboard Admin',
            'user' => Auth::user()
        ]);
    }
}