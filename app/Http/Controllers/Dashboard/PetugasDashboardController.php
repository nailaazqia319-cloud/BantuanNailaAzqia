<?php

// ===============================================
// File: Dashboard/PetugasDashboardController.php
// ===============================================

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        // Pastikan hanya petugas
        if (Auth::user()->role !== 'petugas') {
            abort(403, 'Akses ditolak');
        }

        return view('dashboard.petugas', [
            'title' => 'Dashboard Petugas',
            'user' => Auth::user()
        ]);
    }
}