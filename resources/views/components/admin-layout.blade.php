<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ProtoSuku Admin' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f6f7f6; color: #1e293b; }
        .ps-admin-nav { background-color: #0f292e; }
        .ps-brand { font-weight: 800; font-size: 1.2rem; text-decoration: none; color: #fff; }
        .ps-brand span { color: #e5a93c; }
        .btn-ps-gold { background-color: #e5a93c; border-color: #e5a93c; color: #0f292e; font-weight: 600; }
        .btn-ps-gold:hover { background-color: #d3962a; border-color: #d3962a; color: #0f292e; }
        .break-link { overflow-wrap: anywhere; word-break: break-word; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark ps-admin-nav mb-4">
        <div class="container">
            <a class="ps-brand" href="{{ route('admin.sukus.index') }}">Proto<span>Suku</span> <small class="badge bg-secondary ms-1 fw-normal">ADMIN</small></a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="{{ route('admin.sukus.index') }}" class="text-white text-decoration-none small">Dashboard</a>
                <a href="{{ route('public.index') }}" class="text-white-50 text-decoration-none small">Lihat situs</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Keluar ({{ auth()->user()->username }})</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="container text-muted small py-3 border-top">
        &copy; {{ date('Y') }} ProtoSuku - Panel Admin
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>