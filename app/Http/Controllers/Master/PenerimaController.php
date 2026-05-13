<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Penerima;
use Illuminate\Http\Request;

class PenerimaController extends Controller
{
    public function index()
    {
        $data = Penerima::all();
        return view('master.penerima.index', compact('data'));
    }

    public function store(Request $request)
    {
        Penerima::create($request->all());

        return back();
    }

    public function update(Request $request, $id)
    {
        Penerima::findOrFail($id)->update($request->all());

        return back();
    }

    public function destroy($id)
    {
        Penerima::destroy($id);
        return back();
    }
}