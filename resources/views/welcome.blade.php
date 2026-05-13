<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BANTUAN.N - Keamanan & Kepercayaan Utama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fffafa; overflow-x: hidden; }
        
        .pink-gradient-text { 
            background: linear-gradient(to right, #ec4899, #f43f5e); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent; 
        }

        .btn-pink { 
            background: linear-gradient(135deg, #ec4899 0%, #db2777 100%); 
            box-shadow: 0 10px 25px -5px rgba(236, 72, 153, 0.4); 
        }

        .glass-nav { 
            background: rgba(255, 255, 255, 0.8); 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px); 
        }

        /* Animasi Mengambang */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        /* Hover Effect untuk Dropdown Cards */
        .dropdown-card:hover {
            transform: translateY(-5px);
            border-color: #fce7f3;
        }
    </style>
</head>
<body>

    <nav class="fixed top-0 w-full z-50 glass-nav border-b border-pink-100/50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="#beranda" class="text-3xl font-extrabold pink-gradient-text tracking-tighter italic hover:opacity-80 transition-all">BANTUAN.N</a>
            
            <div class="hidden md:flex space-x-10 font-bold text-gray-500 uppercase text-xs tracking-widest">
                <a href="#beranda" class="hover:text-pink-500 transition-all">Beranda</a>
                <a href="#tentang" class="hover:text-pink-500 transition-all">Tentang</a>
                <a href="#kontak" class="hover:text-pink-500 transition-all">Kontak</a>
            </div>

            <div class="relative group">
                <button class="btn-pink text-white px-8 py-3 rounded-2xl font-bold flex items-center gap-2 hover:scale-105 transition-all">
                    Login <i class="fa-solid fa-chevron-down text-xs"></i>
                </button>
                
                <div class="absolute right-0 mt-4 w-[480px] bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)] p-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-4 z-50 border border-pink-50">
                    <div class="flex gap-4">
                        <a href="{{ route('login') }}" class="dropdown-card flex-1 flex flex-col items-center p-6 rounded-[2rem] bg-pink-50/30 hover:bg-pink-50 border border-transparent transition-all">
                            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-pink-600 mb-4 shadow-sm">
                                <i class="fa-solid fa-user-shield text-2xl"></i>
                            </div>
                            <p class="text-sm font-extrabold text-gray-800">LOGIN STAFF</p>
                            <p class="text-[9px] text-gray-400 font-bold mt-1 uppercase">Admin & Petugas</p>
                        </a>
                        
                        <div class="w-px bg-pink-100 my-4"></div>

                        <a href="{{ route('login.penerima') }}" class="dropdown-card flex-1 flex flex-col items-center p-6 rounded-[2rem] bg-rose-50/30 hover:bg-rose-50 border border-transparent transition-all">
                            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-rose-600 mb-4 shadow-sm">
                                <i class="fa-solid fa-hand-holding-heart text-2xl"></i>
                            </div>
                            <p class="text-sm font-extrabold text-gray-800">LOGIN PENERIMA</p>
                            <p class="text-[9px] text-gray-400 font-bold mt-1 uppercase">Masyarakat</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section id="beranda" class="relative pt-52 pb-32 px-6 overflow-hidden">
        <div class="absolute top-20 left-10 w-64 h-64 bg-pink-200/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-rose-200/20 rounded-full blur-3xl"></div>

        <div class="max-w-6xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-5 py-2 bg-white text-pink-600 rounded-full text-[10px] font-black uppercase tracking-[0.2em] mb-10 border border-pink-100 shadow-sm floating">
                <i class="fa-solid fa-shield-check"></i> Sistem Bantuan Teraman & Terpercaya
            </div>

            <h1 class="text-6xl md:text-8xl font-extrabold text-gray-900 mb-8 tracking-tighter leading-none">
                Selamat Datang di <br>
                <span class="pink-gradient-text italic">Aplikasi Bantuan</span> Terpercaya.
            </h1>
            
            <p class="text-gray-500 max-w-2xl mx-auto mb-14 text-xl font-medium leading-relaxed">
                "Gunakan aplikasi ini agar semua data Anda <span class="text-pink-500 font-bold underline">tetap aman</span> dan terpercaya."
            </p>
            
            <div class="flex flex-col md:flex-row gap-6 justify-center items-center">
                <a href="{{ route('register.penerima') }}" class="btn-pink text-white px-12 py-5 rounded-[2rem] font-black text-lg hover:scale-105 hover:rotate-1 transition-all w-full md:w-auto">
                    AJUKAN BANTUAN SEKARANG
                </a>
                <a href="#tentang" class="bg-white border-2 border-pink-100 text-pink-500 px-12 py-5 rounded-[2rem] font-bold text-lg hover:bg-pink-50 transition-all w-full md:w-auto text-center">
                    PELAJARI SELENGKAPNYA
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-24 max-w-4xl mx-auto">
                <div class="p-6 bg-white rounded-[2rem] border border-pink-50 shadow-sm">
                    <p class="text-3xl font-black text-gray-800">120+</p>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Pengajuan</p>
                </div>
                <div class="p-6 bg-white rounded-[2rem] border border-pink-50 shadow-sm">
                    <p class="text-3xl font-black text-pink-500">98%</p>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Terverifikasi</p>
                </div>
                <div class="p-6 bg-white rounded-[2rem] border border-pink-50 shadow-sm">
                    <p class="text-3xl font-black text-gray-800">85</p>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Penyaluran</p>
                </div>
                <div class="p-6 bg-white rounded-[2rem] border border-pink-50 shadow-sm">
                    <p class="text-3xl font-black text-pink-500">24/7</p>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Dukungan</p>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-32 bg-white rounded-[5rem] mx-4 shadow-sm border border-pink-50 overflow-hidden">
        <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-16 items-center px-6">
            <div class="relative">
                <div class="w-full h-[400px] bg-pink-100 rounded-[3rem] flex items-center justify-center">
                    <i class="fa-solid fa-hands-holding-heart text-[150px] text-white"></i>
                </div>
                <div class="absolute -bottom-6 -right-6 bg-white p-8 rounded-[2rem] shadow-xl border border-pink-50 floating">
                    <p class="text-pink-500 font-black text-4xl">100%</p>
                    <p class="text-gray-400 font-bold text-[10px] uppercase tracking-widest">Transparan</p>
                </div>
            </div>
            <div>
                <p class="text-pink-500 font-black text-xs uppercase tracking-[0.3em] mb-4">Misi Kemanusiaan</p>
                <h2 class="text-5xl font-extrabold text-gray-900 mb-8 tracking-tighter">Keamanan Data Anda Adalah <span class="pink-gradient-text italic">Prioritas.</span></h2>
                <p class="text-gray-500 text-lg leading-relaxed mb-8">
                    Kami membangun BANTUAN.N dengan teknologi enkripsi terkini. Setiap pengajuan bantuan akan diverifikasi secara ketat oleh staff ahli kami untuk memastikan bantuan sampai ke tangan yang tepat tanpa kebocoran informasi pribadi.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 font-bold text-gray-700">
                        <i class="fa-solid fa-circle-check text-pink-500"></i> Verifikasi Identitas Otomatis
                    </li>
                    <li class="flex items-center gap-3 font-bold text-gray-700">
                        <i class="fa-solid fa-circle-check text-pink-500"></i> Laporan Penyaluran Real-time
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <footer id="kontak" class="bg-gray-900 text-white pt-32 pb-12 px-8 rounded-t-[5rem] mt-24">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-20 border-b border-gray-800 pb-20">
            <div>
                <h2 class="text-3xl font-black text-pink-500 italic mb-6">BANTUAN.N</h2>
                <p class="text-gray-400 leading-relaxed italic">
                    "Menggunakan aplikasi ini agar semua data tetap aman, terpercaya, dan memberikan harapan baru bagi sesama."
                </p>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-8 uppercase tracking-widest text-pink-200">Navigasi</h4>
                <ul class="space-y-4 text-gray-400 font-medium">
                    <li><a href="#beranda" class="hover:text-white transition-all">Beranda Utama</a></li>
                    <li><a href="#tentang" class="hover:text-white transition-all">Tentang Kami</a></li>
                    <li><a href="{{ route('register.penerima') }}" class="hover:text-white transition-all">Daftar Penerima</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-8 uppercase tracking-widest text-pink-200">Hubungi Kami</h4>
                <ul class="space-y-6 text-gray-400 font-medium">
                    <li class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center text-pink-500">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        support@bantuan.n
                    </li>
                    <li class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center text-pink-500">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        Jakarta, Indonesia
                    </li>
                </ul>
            </div>
        </div>
        <div class="text-center mt-12 text-gray-500 text-xs font-bold uppercase tracking-widest">
            &copy; 2026 BANTUAN.N - All Rights Reserved.
        </div>
    </footer>

</body>
</html>