<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\StatusPengajuan;
use Illuminate\Http\Request;

class StatusPengajuanController extends Controller
{
    public function index()
    {
        $data = StatusPengajuan::all();
        return view('master.status-pengajuan.index', compact('data'));
    }

    public function store(Request $request)
    {
        StatusPengajuan::create([
            'nama_status' => $request->nama_status
        ]);

        return back();
    }

    public function destroy($id)
    {
        StatusPengajuan::destroy($id);
        return back();
    }
}