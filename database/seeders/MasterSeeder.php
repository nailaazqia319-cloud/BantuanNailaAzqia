<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        // USERS
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Petugas',
                'email' => 'petugas@gmail.com',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Penerima User',
                'email' => 'penerima@gmail.com',
                'password' => Hash::make('penerima123'),
                'role' => 'penerima',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // PENERIMAS
        DB::table('penerimas')->insert([
            [
                'user_id' => 3,
                'nik' => '3201010101010001',
                'nama' => 'Budi Santoso',
                'alamat' => 'Jl Mawar No 1',
                'telepon' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // KATEGORI
        DB::table('kategori_bantuans')->insert([
            [
                'nama_kategori' => 'Bantuan Sosial',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // JENIS BANTUAN
        DB::table('jenis_bantuans')->insert([
            [
                'kategori_bantuan_id' => 1,
                'nama_bantuan' => 'BLT',
                'deskripsi' => 'Bantuan Langsung Tunai',
                'nominal' => 500000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // STATUS
        DB::table('status_pengajuans')->insert([
            ['nama_status' => 'Pending', 'created_at' => now(), 'updated_at' => now()],
            ['nama_status' => 'Disetujui', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // PENGAJUAN
        DB::table('pengajuans')->insert([
            [
                'penerima_id' => 1,
                'jenis_bantuan_id' => 1,
                'status_pengajuan_id' => 1,
                'tanggal_pengajuan' => now(),
                'keterangan' => 'Pengajuan bantuan BLT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // PENYALURAN
        DB::table('penyalurans')->insert([
            [
                'pengajuan_id' => 1,
                'tanggal_penyaluran' => now(),
                'jumlah' => 500000,
                'keterangan' => 'Penyaluran tahap 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // BERITA
        DB::table('beritas')->insert([
            [
                'judul' => 'Program Bantuan Dibuka',
                'isi' => 'Pendaftaran bantuan telah dibuka.',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}