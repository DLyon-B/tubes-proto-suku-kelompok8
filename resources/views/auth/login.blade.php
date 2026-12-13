<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk sebagai admin — ProtoSuku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #0f292e;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .login-card { width: 100%; max-width: 400px; border-radius: 12px; }
        .ps-brand { font-weight: 800; font-size: 1.15rem; color: #0f292e; }
        .ps-brand span { color: #e5a93c; }
        .btn-ps-gold { background-color: #e5a93c; border-color: #e5a93c; color: #0f292e; font-weight: 600; }
        .btn-ps-gold:hover { background-color: #d3962a; border-color: #d3962a; color: #0f292e; }
    </style>
</head>
<body>
    <div class="card login-card border-0 shadow-lg p-4">
        <div class="ps-brand mb-3">Proto<span>Suku</span></div>
        <h4 class="fw-bold mb-1">Masuk sebagai admin</h4>
        <p class="text-muted small mb-4">Halaman ini hanya untuk pengelola data suku.</p>

        <form action="{{ route('login.attempt') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label small fw-semibold">Nama pengguna</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}"
                       class="form-control @error('username') is-invalid @enderror" required autofocus>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="password" class="form-label small fw-semibold">Kata sandi</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-ps-gold w-100 py-2">Masuk</button>
        </form>
    </div>
</body>
</html>