<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Pangkat;
use Illuminate\Http\Request;

class PangkatController extends Controller
{
    public function index()
    {
        $data = Pangkat::all();
        return view('master.pangkat.index', compact('data'));
    }

    public function store(Request $request)
    {
        Pangkat::create([
            'nama_pangkat' => $request->nama_pangkat
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        Pangkat::findOrFail($id)->update([
            'nama_pangkat' => $request->nama_pangkat
        ]);

        return back();
    }

    public function destroy($id)
    {
        Pangkat::destroy($id);
        return back();
    }
}