<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Penyaluran;
use Illuminate\Http\Request;

class LaporanPenyaluranController extends Controller
{
    public function index()
    {
        $data = Penyaluran::latest()->get();

        return view('laporan.penyaluran.index', compact('data'));
    }

    public function detail($id)
    {
        $data = Penyaluran::findOrFail($id);

        return view('laporan.penyaluran.detail', compact('data'));
    }

    public function cetak()
    {
        $data = Penyaluran::latest()->get();

        return view('laporan.penyaluran.cetak', compact('data'));
    }
}