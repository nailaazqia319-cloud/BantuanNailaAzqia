<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\BuktiPenyaluran;
use Illuminate\Http\Request;

class BuktiPenyaluranController extends Controller
{
    public function index()
    {
        $data = BuktiPenyaluran::latest()->get();

        return view('transaksi.bukti-penyaluran.index', compact('data'));
    }

    public function store(Request $request)
    {
        $file = $request->file('bukti');

        $filename = time() . '_' . $file->getClientOriginalName();

        $file->move(public_path('uploads/bukti'), $filename);

        BuktiPenyaluran::create([
            'penyaluran_id' => $request->penyaluran_id,
            'file_bukti' => $filename
        ]);

        return back()->with('success', 'Bukti berhasil diupload');
    }

    public function destroy($id)
    {
        BuktiPenyaluran::destroy($id);

        return back()->with('success', 'Bukti berhasil dihapus');
    }
}