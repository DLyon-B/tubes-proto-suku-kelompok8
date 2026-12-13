<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ProtoSuku — Peta Suku Indonesia Interaktif' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        :root {
            --ps-dark: #0f292e;
            --ps-dark-2: #14353b;
            --ps-gold: #e5a93c;
            --ps-gold-hover: #d3962a;
            --ps-bg: #f6f7f6;
        }
        body { background-color: var(--ps-bg); color: #1e293b; font-family: system-ui, -apple-system, sans-serif; }
        .ps-hero-bg {
            background-color: var(--ps-dark);
            background-image: repeating-linear-gradient(125deg, rgba(255,255,255,0.03) 0px, rgba(255,255,255,0.03) 1px, transparent 1px, transparent 28px);
            color: #fff;
        }
        .ps-brand { font-weight: 800; font-size: 1.25rem; text-decoration: none; color: #fff; }
        .ps-brand span { color: var(--ps-gold); }
        .ps-nav-link { color: #cbd5e1; text-decoration: none; font-size: 0.92rem; font-weight: 500; transition: color .2s; }
        .ps-nav-link:hover, .ps-nav-link.active { color: var(--ps-gold); }
        .btn-ps-gold { background-color: var(--ps-gold); border-color: var(--ps-gold); color: #0f292e; font-weight: 600; }
        .btn-ps-gold:hover { background-color: var(--ps-gold-hover); border-color: var(--ps-gold-hover); color: #0f292e; }
        .ps-stat-num { color: var(--ps-gold); font-size: 2rem; font-weight: 800; line-height: 1.1; }
        .ps-map-wrapper {
            margin-top: -4.5rem;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(15, 41, 46, 0.12);
            overflow: hidden;
        }
        #map { height: 440px; width: 100%; z-index: 1; }
        .ps-chip {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #1e293b;
            border-radius: 999px;
            padding: 0.35rem 1rem;
            font-size: 0.88rem;
            font-weight: 500;
            cursor: pointer;
            transition: all .15s;
        }
        .ps-chip:hover { border-color: var(--ps-dark); }
        .ps-chip.active { background-color: var(--ps-dark); border-color: var(--ps-dark); color: #fff; }
    </style>
</head>
<body>
    <header class="ps-hero-bg">
        <div class="container py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="{{ route('public.index') }}" class="ps-brand">Proto<span>Suku</span></a>
            <nav class="d-flex flex-wrap align-items-center gap-4">
                <a href="{{ route('public.index') }}#peta" class="ps-nav-link active">Peta</a>
                <a href="{{ route('public.index') }}#daftar-suku" class="ps-nav-link">Daftar suku</a>
                <a href="{{ route('public.index') }}#cara-pakai" class="ps-nav-link">Cara pakai</a>
                <a href="{{ route('public.index') }}#tentang" class="ps-nav-link">Tentang</a>
                @auth
                    <a href="{{ route('admin.sukus.index') }}" class="ps-nav-link">Admin</a>
                @else
                    <a href="{{ route('login') }}" class="ps-nav-link">Admin</a>
                @endauth
            </nav>
        </div>
        {{ $hero ?? '' }}
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="border-top bg-white py-4 mt-5">
        <div class="container d-flex flex-wrap justify-content-between text-muted small">
            <span>&copy; {{ date('Y') }} ProtoSuku — Peta Suku Indonesia Interaktif</span>
            <span>Kelompok 8 • S1 Teknologi Informasi, Telkom University</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    {{ $scripts ?? '' }}
</body>
</html>