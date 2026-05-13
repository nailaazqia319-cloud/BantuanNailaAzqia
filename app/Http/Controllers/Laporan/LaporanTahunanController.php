<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Penyaluran;
use Illuminate\Http\Request;

class LaporanTahunanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');

        $pengajuan = Pengajuan::whereYear('created_at', $tahun)->get();

        $penyaluran = Penyaluran::whereYear('created_at', $tahun)->get();

        return view('laporan.tahunan.index', compact(
            'pengajuan',
            'penyaluran',
            'tahun'
        ));
    }

    public function cetak(Request $request)
    {
        $tahun = $request->tahun;

        $pengajuan = Pengajuan::whereYear('created_at', $tahun)->get();

        $penyaluran = Penyaluran::whereYear('created_at', $tahun)->get();

        return view('laporan.tahunan.cetak', compact(
            'pengajuan',
            'penyaluran',
            'tahun'
        ));
    }
}