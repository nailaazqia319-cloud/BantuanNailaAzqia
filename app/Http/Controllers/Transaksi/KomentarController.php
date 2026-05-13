<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    public function store(Request $request)
    {
        Komentar::create([
            'berita_id' => $request->berita_id,
            'user_id' => Auth::id(),
            'komentar' => $request->komentar
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan');
    }

    public function destroy($id)
    {
        Komentar::destroy($id);

        return back()->with('success', 'Komentar berhasil dihapus');
    }
}