<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Penyaluran;
use Illuminate\Http\Request;

class LaporanBulananController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $pengajuan = Pengajuan::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->get();

        $penyaluran = Penyaluran::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->get();

        return view('laporan.bulanan.index', compact(
            'pengajuan',
            'penyaluran',
            'bulan',
            'tahun'
        ));
    }

    public function cetak(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $pengajuan = Pengajuan::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->get();

        $penyaluran = Penyaluran::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->get();

        return view('laporan.bulanan.cetak', compact(
            'pengajuan',
            'penyaluran',
            'bulan',
            'tahun'
        ));
    }
}