<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Tahun;
use Illuminate\Http\Request;

class TahunController extends Controller
{
    public function index()
    {
        $data = Tahun::all();
        return view('master.tahun.index', compact('data'));
    }

    public function store(Request $request)
    {
        Tahun::create([
            'tahun' => $request->tahun
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        Tahun::findOrFail($id)->update([
            'tahun' => $request->tahun
        ]);

        return back();
    }

    public function destroy($id)
    {
        Tahun::destroy($id);
        return back();
    }
}