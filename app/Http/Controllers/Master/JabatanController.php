<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index()
    {
        $data = Jabatan::all();
        return view('master.jabatan.index', compact('data'));
    }

    public function store(Request $request)
    {
        Jabatan::create([
            'nama_jabatan' => $request->nama_jabatan
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        Jabatan::findOrFail($id)->update([
            'nama_jabatan' => $request->nama_jabatan
        ]);

        return back();
    }

    public function destroy($id)
    {
        Jabatan::destroy($id);
        return back();
    }
}