<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\JenisBantuan;
use Illuminate\Http\Request;

class JenisBantuanController extends Controller
{
    public function index()
    {
        $data = JenisBantuan::all();
        return view('master.jenis-bantuan.index', compact('data'));
    }

    public function store(Request $request)
    {
        JenisBantuan::create([
            'nama_jenis' => $request->nama_jenis
        ]);

        return back();
    }

    public function destroy($id)
    {
        JenisBantuan::destroy($id);
        return back();
    }
}