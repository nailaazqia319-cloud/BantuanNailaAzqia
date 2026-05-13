<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penerima - BANTUAN.N</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fffafa; }
        .btn-pink { background: linear-gradient(135deg, #ec4899 0%, #db2777 100%); }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">
    <div class="w-full max-w-lg bg-white rounded-[2.5rem] shadow-2xl p-10 border border-pink-50">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-black text-pink-500 italic uppercase">BANTUAN.N</h1>
            <p class="text-gray-400 font-bold text-sm mt-2 uppercase tracking-widest">Registrasi Penerima</p>
        </div>
        <form action="#" method="POST" class="space-y-5">
            @csrf
            <input type="text" placeholder="Nama Lengkap" class="w-full px-5 py-4 bg-pink-50/50 rounded-2xl outline-none" required>
            <input type="text" placeholder="NIK (16 Digit)" class="w-full px-5 py-4 bg-pink-50/50 rounded-2xl outline-none" required>
            <textarea placeholder="Alasan Membutuhkan Bantuan" class="w-full px-5 py-4 bg-pink-50/50 rounded-2xl outline-none" rows="3" required></textarea>
            <button type="submit" class="w-full btn-pink text-white py-4 rounded-2xl font-bold">Kirim Pengajuan</button>
        </form>
        <div class="text-center mt-6">
            <a href="{{ url('/') }}" class="text-xs text-gray-400 font-bold hover:text-pink-500 transition-all">Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>