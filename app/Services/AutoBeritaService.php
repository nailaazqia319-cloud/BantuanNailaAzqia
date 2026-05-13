<?php

namespace App\Services;

use App\Models\Berita;
use Illuminate\Support\Str;

class AutoBeritaService
{
    /**
     * Membuat berita otomatis (system generated news)
     */
    public function createAutoBerita(string $judul, string $isi): Berita
    {
        return Berita::create([
            'user_id' => null, // system generated
            'judul'   => $judul,
            'isi'     => $isi,
        ]);
    }

    /**
     * Generate berita dari aktivitas pengajuan
     */
    public function beritaPengajuanBaru($pengajuan): Berita
    {
        $judul = "Pengajuan Baru Masuk: " . $pengajuan->judul;

        $isi = "Sistem mencatat adanya pengajuan baru dari user dengan ID "
            . $pengajuan->user_id
            . ". Silakan lakukan proses verifikasi.";

        return $this->createAutoBerita($judul, $isi);
    }

    /**
     * Generate berita dari verifikasi
     */
    public function beritaVerifikasi($pengajuan, string $status): Berita
    {
        $judul = "Status Pengajuan Diperbarui";

        $isi = "Pengajuan berjudul '" . $pengajuan->judul . "' telah "
            . strtoupper($status)
            . " oleh petugas.";

        return $this->createAutoBerita($judul, $isi);
    }

    /**
     * Generate berita dari penyaluran bantuan
     */
    public function beritaPenyaluran($penyaluran): Berita
    {
        $judul = "Bantuan Telah Disalurkan";

        $isi = "Bantuan untuk pengajuan ID "
            . $penyaluran->pengajuan_id
            . " telah berhasil disalurkan pada tanggal "
            . $penyaluran->tanggal_penyaluran . ".";

        return $this->createAutoBerita($judul, $isi);
    }

    /**
     * Slug generator (opsional jika nanti dipakai SEO)
     */
    public function generateSlug(string $title): string
    {
        return Str::slug($title . '-' . time());
    }
}