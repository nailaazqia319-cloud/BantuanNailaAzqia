<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function index()
    {
        $data = Pengajuan::latest()->get();

        return view('transaksi.pengajuan.index', compact('data'));
    }

    public function create()
    {
        return view('transaksi.pengajuan.create');
    }

    public function store(Request $request)
    {
        Pengajuan::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'tanggal_pengajuan' => now(),
            'status' => 'pending'
        ]);

        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil dibuat');
    }

    public function show($id)
    {
        $data = Pengajuan::findOrFail($id);

        return view('transaksi.pengajuan.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Pengajuan::findOrFail($id);

        return view('transaksi.pengajuan.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Pengajuan::findOrFail($id);

        $data->update([
            'judul' => $request->judul,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil diupdate');
    }

    public function destroy($id)
    {
        Pengajuan::destroy($id);

        return back()->with('success', 'Pengajuan berhasil dihapus');
    }
}