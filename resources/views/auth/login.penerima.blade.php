<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Penerima - Bantuan.N</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdf2f7; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card-login { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; padding: 30px; background: white; }
        .logo-text { color: #333; font-weight: bold; font-size: 24px; text-align: center; }
        .logo-text span { color: #e91e63; }
        .btn-pink { background-color: #e91e63; color: white; border-radius: 10px; padding: 12px; border: none; font-weight: bold; width: 100%; }
    </style>
</head>
<body>

<div class="card-login">
    <div class="logo-text">BANTUAN.<span>N</span></div>
    <p class="text-center text-muted mb-4">Portal Login Penerima</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn-pink">MASUK SEBAGAI PENERIMA</button>
    </form>
</div>

</body>
</html>