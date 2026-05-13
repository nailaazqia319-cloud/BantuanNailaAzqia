<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Pengajuan;
use App\Models\Penyaluran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LandingController extends Controller
{
    /**
     * Menampilkan halaman utama (Landing Page)
     * Menampilkan list berita terbaru dan statistik bantuan.
     */
    public function index()
    {
        try {
            // Mengambil 6 berita terbaru
            $berita = Berita::latest()->take(6)->get();

            // Menghitung statistik untuk counter di landing page
            $totalPengajuan  = Pengajuan::count();
            $totalPenyaluran = Penyaluran::count();

            // Opsional: Jika ingin menghitung total dana yang disalurkan (asumsi ada kolom 'nominal')
            // $totalDana = Penyaluran::sum('nominal');

            return view('landing.index', compact(
                'berita',
                'totalPengajuan',
                'totalPenyaluran'
            ));
            
        } catch (\Exception $e) {
            // Jika ada error (misal tabel belum dimigrasi), catat di log dan tampilkan pesan ramah
            Log::error("Error pada LandingController: " . $e->getMessage());
            return view('landing.index')->with('error', 'Gagal memuat beberapa data statistik.');
        }
    }

    /**
     * Menampilkan halaman Detail Berita
     */
    public function showBerita($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        
        return view('landing.berita_detail', compact('berita'));
    }

    /**
     * Menampilkan halaman Tentang Kami
     */
    public function about()
    {
        return view('landing.about');
    }

    /**
     * Menampilkan halaman Kontak
     */
    public function contact()
    {
        return view('landing.contact');
    }
}