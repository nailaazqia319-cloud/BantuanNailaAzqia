<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $fillable = ['nama_status'];

    public function penerima()
    {
        return $this->hasMany(Penerima::class);
    }
}