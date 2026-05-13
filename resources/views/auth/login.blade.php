<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bantuan.N</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdf2f7; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'sans-serif'; }
        .card-login { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; padding: 20px; }
        .logo-text { color: #333; font-weight: bold; font-size: 24px; text-align: center; }
        .logo-text span { color: #e91e63; }
        .btn-pink { background-color: #e91e63; color: white; border-radius: 10px; padding: 12px; border: none; font-weight: bold; transition: 0.3s; width: 100%; }
        .btn-pink:hover { background-color: #c2185b; transform: translateY(-2px); }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #ddd; }
        .form-control:focus { border-color: #e91e63; box-shadow: none; }
    </style>
</head>
<body>

<div class="card card-login">
    <div class="mb-4">
        <div class="logo-text">BANTUAN.<span>N</span></div>
        <p class="text-center text-muted small">Sistem Bantuan Terpadu</p>
    </div>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">Username</label>
            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="Masukkan username" value="{{ old('username') }}">
            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password">
        </div>

        <button type="submit" class="btn-pink">MASUK KE PANEL</button>
    </form>

    <div class="text-center mt-4">
        <a href="/" class="text-decoration-none small" style="color: #e91e63;">← Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>