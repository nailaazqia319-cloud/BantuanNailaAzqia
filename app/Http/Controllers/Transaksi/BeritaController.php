<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeritaController extends Controller
{
    public function index()
    {
        $data = Berita::latest()->get();

        return view('transaksi.berita.index', compact('data'));
    }

    public function create()
    {
        return view('transaksi.berita.create');
    }

    public function store(Request $request)
    {
        Berita::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'isi' => $request->isi
        ]);

        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil dibuat');
    }

    public function show($id)
    {
        $data = Berita::findOrFail($id);

        return view('transaksi.berita.show', compact('data'));
    }

    public function destroy($id)
    {
        Berita::destroy($id);

        return back()->with('success', 'Berita berhasil dihapus');
    }
}