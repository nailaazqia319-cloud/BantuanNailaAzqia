<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyaluran extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     * Secara default Laravel akan mencari tabel 'penyalurans'.
     * Jika nama tabel di database kamu adalah 'penyaluran', baris ini wajib ada.
     */
    protected $table = 'penyaluran';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     * Masukkan nama kolom database kamu di sini agar bisa di-input lewat Form.
     */
    protected $fillable = [
        'tanggal',
        'penerima',
        'jumlah_bantuan',
        'keterangan',
        'status', // Contoh: 'terkirim', 'proses'
    ];

    /**
     * Jika kamu ingin otomatis mengubah format tanggal atau angka
     */
    protected $casts = [
        'tanggal' => 'date',
        'jumlah_bantuan' => 'decimal:2',
    ];

    /**
     * Relasi: Penyaluran mungkin dimiliki oleh satu Pengajuan
     */
    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}