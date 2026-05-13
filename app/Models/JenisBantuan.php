<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisBantuan extends Model
{
    protected $fillable = [
        'nama_jenis',
        'kategori_bantuan_id'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBantuan::class, 'kategori_bantuan_id');
    }
}