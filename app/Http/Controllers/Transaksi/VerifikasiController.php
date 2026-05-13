<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    public function index()
    {
        $data = Pengajuan::latest()->get();

        return view('transaksi.verifikasi.index', compact('data'));
    }

    public function verifikasi($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        $pengajuan->update([
            'status' => 'disetujui',
            'diverifikasi_oleh' => Auth::id(),
            'tanggal_verifikasi' => now()
        ]);

        return back()->with('success', 'Pengajuan berhasil diverifikasi');
    }

    public function tolak($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        $pengajuan->update([
            'status' => 'ditolak'
        ]);

        return back()->with('success', 'Pengajuan ditolak');
    }
}