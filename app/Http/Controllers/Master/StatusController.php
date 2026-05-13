<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index()
    {
        $data = Status::all();
        return view('master.status.index', compact('data'));
    }

    public function store(Request $request)
    {
        Status::create([
            'nama_status' => $request->nama_status
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        Status::findOrFail($id)->update([
            'nama_status' => $request->nama_status
        ]);

        return back();
    }

    public function destroy($id)
    {
        Status::destroy($id);
        return back();
    }
}