<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BANTU.IN - Sebarkan Kebaikan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 182, 193, 0.3);
        }

        /* Animasi mengapung untuk ikon */
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .animate-float { animation: floating 3s ease-in-out infinite; }
    </style>
</head>
<body class="bg-[#fffafa] text-gray-800">

   <nav class="fixed top-0 w-full z-50 bg-white/70 backdrop-blur-lg border-b border-pink-50 px-6 py-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="text-2xl font-extrabold text-pink-600 tracking-tighter italic">BANTU.IN</div>
            
            <div class="hidden md:flex space-x-8 font-bold text-gray-500">
                <a href="#beranda" class="hover:text-pink-500 transition-colors">Beranda</a>
                <a href="#berita" class="hover:text-pink-500 transition-colors">Berita</a>
                <a href="#tentang" class="hover:text-pink-500 transition-colors">Tentang</a>
                <a href="#kontak" class="hover:text-pink-500 transition-colors">Kontak</a>
            </div>

            <div class="flex items-center">
                <a href="/login" class="bg-pink-500 text-white px-8 py-2.5 rounded-full font-bold shadow-lg shadow-pink-200 hover:bg-pink-600 transition-all hover:scale-105 flex items-center gap-2">
                    <i class="fa-solid fa-user-circle text-lg"></i>
                    Login User
                </a>
            </div>
        </div>
    </nav>

    <header id="beranda" class="relative pt-32 pb-20 px-4 text-center overflow-hidden">
        <div class="absolute top-20 -left-10 w-72 h-72 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-pulse"></div>
        <div class="absolute top-40 -right-10 w-72 h-72 bg-rose-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-pulse transition-delay-700"></div>

        <div class="relative z-10">
            <span class="bg-pink-100 text-pink-600 px-4 py-2 rounded-full text-sm font-bold uppercase tracking-widest mb-6 inline-block">
                💖 Platform Donasi Terpercaya
            </span>
            
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 text-gray-900 leading-tight">
                Selamat Datang di <br>
                <span class="text-pink-500">Aplikasi Bantuan Terpercaya</span>
            </h1>
            
            <p class="text-lg text-gray-500 max-w-2xl mx-auto mb-10 italic">
                "Menggunakan aplikasi ini agar lebih mudah, terjaga, dan terpercaya."
            </p>
            <div class="flex flex-col md:flex-row justify-center gap-4">
                <a href="#kontak" class="bg-pink-500 text-white px-8 py-4 rounded-2xl font-bold shadow-xl shadow-pink-200 hover:bg-pink-600 transition transform hover:-translate-y-1">
                    Ajukan Bantuan Sekarang
                </a>
                <a href="#tentang" class="bg-white text-pink-500 border-2 border-pink-100 px-8 py-4 rounded-2xl font-bold hover:bg-pink-50 transition transform hover:-translate-y-1">
                    Pelajari Selengkapnya
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-24">
            <div class="glass-card p-8 rounded-[2.5rem] shadow-xl shadow-pink-50 flex items-center space-x-6 border-2 border-white">
                <div class="p-5 bg-pink-500 rounded-2xl text-white animate-float">
                    <i class="fa-solid fa-file-circle-check text-4xl"></i>
                </div>
                <div>
                    <h3 class="text-gray-400 font-bold uppercase tracking-widest text-xs">Total Pengajuan</h3>
                    <p class="text-4xl font-extrabold text-gray-800">{{ $totalPengajuan }}</p>
                </div>
            </div>

            <div class="glass-card p-8 rounded-[2.5rem] shadow-xl shadow-pink-50 flex items-center space-x-6 border-2 border-white">
                <div class="p-5 bg-rose-400 rounded-2xl text-white animate-float" style="animation-delay: 1.5s">
                    <i class="fa-solid fa-hand-holding-heart text-4xl"></i>
                </div>
                <div>
                    <h3 class="text-gray-400 font-bold uppercase tracking-widest text-xs">Total Penyaluran</h3>
                    <p class="text-4xl font-extrabold text-gray-800">{{ $totalPenyaluran }}</p>
                </div>
            </div>
        </div>

        <section id="berita" class="py-10">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-4xl font-extrabold text-gray-900 leading-none">Berita <span class="text-pink-500">Kemanusiaan</span></h2>
                    <p class="text-gray-400 mt-2 font-medium">Update terkini penyaluran bantuan di lapangan.</p>
                </div>
                <a href="#" class="text-pink-500 font-bold hover:underline">Lihat Semua</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                @forelse($berita as $item)
                    <div class="bg-white rounded-[2rem] overflow-hidden shadow-lg border border-pink-50 group hover:shadow-2xl transition duration-500">
                        <div class="h-52 bg-pink-100 flex items-center justify-center relative">
                            <i class="fa-solid fa-heart text-pink-200 text-6xl group-hover:scale-110 transition duration-500"></i>
                            <div class="absolute bottom-4 left-4 bg-white/90 px-3 py-1 rounded-full text-xs font-bold text-pink-500 shadow-sm italic">
                                #Terbaru
                            </div>
                        </div>
                        <div class="p-8">
                            <h4 class="font-extrabold text-xl mb-4 text-gray-800 line-clamp-2">{{ $item->judul }}</h4>
                            <p class="text-gray-500 text-sm mb-6 leading-relaxed">
                                {{ Str::limit(strip_tags($item->konten), 100) }}
                            </p>
                            <a href="#" class="text-pink-500 font-bold flex items-center group-hover:gap-3 transition-all">
                                Baca Cerita <i class="fa-solid fa-arrow-right-long ml-2"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 py-20 text-center bg-white rounded-[2rem] border-4 border-dashed border-pink-100 font-bold text-pink-200 text-xl">
                        Belum ada berita hari ini.
                    </div>
                @endforelse
            </div>
        </section>

        <section id="tentang" class="py-24">
            <div class="bg-gradient-to-br from-pink-500 to-rose-400 rounded-[3rem] p-10 md:p-20 text-white flex flex-col md:flex-row items-center gap-12 shadow-2xl shadow-pink-200">
                <div class="md:w-1/2">
                    <h2 class="text-4xl md:text-5xl font-extrabold mb-6 leading-tight">Siapa Kami & <br>Apa Misi Kami?</h2>
                    <p class="text-pink-50 opacity-90 mb-8 leading-relaxed text-lg">
                        BANTU.IN lahir dari keinginan untuk memastikan setiap bantuan sampai ke tangan yang tepat. Kami menggunakan teknologi untuk transparansi dan kemudahan akses bantuan bagi semua.
                    </p>
                    <div class="grid grid-cols-2 gap-4 font-bold text-sm">
                        <div class="bg-white/10 p-4 rounded-2xl border border-white/20"><i class="fa-solid fa-shield-heart mr-2"></i> Aman & Terverifikasi</div>
                        <div class="bg-white/10 p-4 rounded-2xl border border-white/20"><i class="fa-solid fa-bolt mr-2"></i> Penyaluran Cepat</div>
                    </div>
                </div>
                <div class="md:w-1/2 flex justify-center">
                    <div class="w-64 h-64 bg-white/20 rounded-full flex items-center justify-center border-4 border-white/30 animate-pulse">
                        <i class="fa-solid fa-handshake-angle text-8xl text-white"></i>
                    </div>
                </div>
            </div>
        </section>

        <section id="kontak" class="py-10 mb-20">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-extrabold text-gray-900 mb-4">Butuh <span class="text-pink-500">Bantuan</span>?</h2>
                <p class="text-gray-400 font-medium">Tim kami siap merespon pertanyaan Anda secepat mungkin.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-[2rem] text-center shadow-lg border-b-4 border-pink-500 hover:scale-105 transition">
                    <div class="w-16 h-16 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-envelope text-pink-500 text-2xl"></i>
                    </div>
                    <h4 class="font-extrabold text-lg mb-2 text-gray-800">Email Admin</h4>
                    <p class="text-gray-500 italic">bantuan@bantu.in</p>
                </div>

                <div class="bg-white p-8 rounded-[2rem] text-center shadow-lg border-b-4 border-pink-500 hover:scale-105 transition">
                    <div class="w-16 h-16 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-whatsapp text-pink-500 text-2xl"></i>
                    </div>
                    <h4 class="font-extrabold text-lg mb-2 text-gray-800">WhatsApp</h4>
                    <p class="text-gray-500 italic">0812-9988-7766</p>
                </div>

                <div class="bg-white p-8 rounded-[2rem] text-center shadow-lg border-b-4 border-pink-500 hover:scale-105 transition">
                    <div class="w-16 h-16 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-location-dot text-pink-500 text-2xl"></i>
                    </div>
                    <h4 class="font-extrabold text-lg mb-2 text-gray-800">Kantor Pusat</h4>
                    <p class="text-gray-500 italic">Jakarta, Indonesia</p>
                </div>
            </div>
        </section>

    </main>

    <footer class="bg-white border-t border-pink-50 py-12">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-2xl font-extrabold text-pink-600 italic">BANTU.IN</div>
            <p class="text-gray-400 font-medium">&copy; 2026 Aplikasi Bantuan Kemanusiaan. All rights reserved.</p>
            <div class="flex space-x-4 text-pink-400">
                <i class="fa-brands fa-instagram text-xl cursor-pointer hover:text-pink-600 transition"></i>
                <i class="fa-brands fa-facebook text-xl cursor-pointer hover:text-pink-600 transition"></i>
                <i class="fa-brands fa-twitter text-xl cursor-pointer hover:text-pink-600 transition"></i>
            </div>
        </div>
    </footer>

</body>
</html>