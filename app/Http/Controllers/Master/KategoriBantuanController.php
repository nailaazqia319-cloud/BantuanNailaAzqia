<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriBantuan;
use Illuminate\Http\Request;

class KategoriBantuanController extends Controller
{
    public function index()
    {
        $data = KategoriBantuan::all();
        return view('master.kategori-bantuan.index', compact('data'));
    }

    public function store(Request $request)
    {
        KategoriBantuan::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return back();
    }

    public function destroy($id)
    {
        KategoriBantuan::destroy($id);
        return back();
    }
}