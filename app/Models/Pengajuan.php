<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';

    protected $fillable = [
        'penerima_id',
        'jenis_bantuan_id',
        'status_pengajuan_id',
        'tanggal_pengajuan',
        'keterangan'
    ];

    public function penerima()
    {
        return $this->belongsTo(Penerima::class);
    }

    public function jenisBantuan()
    {
        return $this->belongsTo(JenisBantuan::class);
    }

    public function statusPengajuan()
    {
        return $this->belongsTo(StatusPengajuan::class);
    }

    public function penyaluran()
    {
        return $this->hasMany(Penyaluran::class);
    }
}