<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Penyaluran;
use Illuminate\Http\Request;

class PenyaluranController extends Controller
{
    public function index()
    {
        $data = Penyaluran::latest()->get();

        return view('transaksi.penyaluran.index', compact('data'));
    }

    public function create()
    {
        return view('transaksi.penyaluran.create');
    }

    public function store(Request $request)
    {
        Penyaluran::create([
            'pengajuan_id' => $request->pengajuan_id,
            'tanggal_penyaluran' => $request->tanggal_penyaluran,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('penyaluran.index')
            ->with('success', 'Penyaluran berhasil ditambahkan');
    }

    public function destroy($id)
    {
        Penyaluran::destroy($id);

        return back()->with('success', 'Data penyaluran berhasil dihapus');
    }
}