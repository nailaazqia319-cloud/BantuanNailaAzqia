<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Penyaluran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $totalPengajuan = Pengajuan::count();
        $totalPenyaluran = Penyaluran::count();

        return view('laporan.index', compact(
            'totalPengajuan',
            'totalPenyaluran'
        ));
    }

    public function cetak()
    {
        $pengajuan = Pengajuan::latest()->get();
        $penyaluran = Penyaluran::latest()->get();

        return view('laporan.cetak', compact(
            'pengajuan',
            'penyaluran'
        ));
    }
}