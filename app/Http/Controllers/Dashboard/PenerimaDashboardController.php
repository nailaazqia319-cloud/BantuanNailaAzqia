<?php

// =================================================
// File: Dashboard/PenerimaDashboardController.php
// =================================================

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PenerimaDashboardController extends Controller
{
    public function index()
    {
        // Pastikan hanya penerima
        if (Auth::user()->role !== 'penerima') {
            abort(403, 'Akses ditolak');
        }

        return view('dashboard.penerima', [
            'title' => 'Dashboard Penerima',
            'user' => Auth::user()
        ]);
    }
}