<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LelangSisa') — Marketplace Lelang Makanan Sisa Layak Jual</title>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
        <style>
            :root { --primary:#047857; --primary-dark:#065f46; --accent:#d97706; --bg:#f8fafc; --card:#ffffff; --text:#0f172a; --muted:#475569; --border:#e2e8f0; }
            * { box-sizing:border-box; }
            body { margin:0; font-family:system-ui,-apple-system,sans-serif; background:var(--bg); color:var(--text); line-height:1.5; }
            .container { max-width:1100px; margin:0 auto; padding:0 1rem; }
            .nav { background:#fff; border-bottom:1px solid var(--border); padding:.85rem 0; }
            .nav-inner { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
            .brand { font-weight:800; font-size:1.25rem; color:var(--primary); text-decoration:none; }
            .nav-links { display:flex; align-items:center; gap:.75rem; flex-wrap:wrap; }
            .btn { display:inline-block; padding:.5rem .9rem; border-radius:.5rem; border:1px solid transparent; font-weight:600; font-size:.9rem; text-decoration:none; cursor:pointer; }
            .btn-primary { background:var(--primary); color:#fff; }
            .btn-primary:hover { background:var(--primary-dark); }
            .btn-outline { background:#fff; color:var(--text); border-color:var(--border); }
            .btn-danger { background:#dc2626; color:#fff; }
            .card { background:var(--card); border:1px solid var(--border); border-radius:.75rem; padding:1.25rem; }
            .grid { display:grid; gap:1rem; grid-template-columns:repeat(auto-fill,minmax(290px,1fr)); }
            .badge { display:inline-block; padding:.2rem .55rem; border-radius:999px; font-size:.75rem; font-weight:600; }
            .badge-open { background:#d1fae5; color:#065f46; }
            .badge-sold { background:#fef3c7; color:#92400e; }
            .badge-closed { background:#e2e8f0; color:#334155; }
            .alert { padding:.75rem 1rem; border-radius:.5rem; margin:1rem 0; font-size:.95rem; }
            .alert-success { background:#d1fae5; color:#065f46; border:1px solid #6ee7b7; }
            .alert-error { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }
            input, select, textarea { width:100%; padding:.55rem .75rem; border:1px solid #cbd5e1; border-radius:.5rem; font-size:.95rem; }
            label { display:block; font-weight:600; font-size:.9rem; margin-bottom:.3rem; }
            .field { margin-bottom:.9rem; }
            table { width:100%; border-collapse:collapse; }
            th, td { padding:.65rem; border-bottom:1px solid var(--border); text-align:left; font-size:.9rem; }
            footer { margin-top:3rem; padding:1.5rem 0; border-top:1px solid var(--border); color:var(--muted); font-size:.85rem; text-align:center; }
        </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">
    <nav class="nav bg-white border-b border-slate-200">
        <div class="container nav-inner max-w-6xl mx-auto px-4 py-3 flex items-center justify-between flex-wrap gap-3">
            <a href="{{ route('auctions.index') }}" class="brand text-xl font-bold text-emerald-700">LelangSisa</a>
            <div class="nav-links flex items-center gap-3 flex-wrap">
                <a href="{{ route('auctions.index') }}" class="btn btn-outline text-sm">Katalog</a>
                @auth
                    @if (auth()->user()->isSeller())
                        <a href="{{ route('auctions.mine') }}" class="btn btn-outline text-sm">Barang Saya</a>
                        <a href="{{ route('auctions.create') }}" class="btn btn-primary text-sm">+ Tambah Lelang</a>
                    @endif
                    <span class="badge badge-closed">{{ auth()->user()->name }} ({{ auth()->user()->role === 'seller' ? 'Penjual' : 'Pembeli' }})</span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline text-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline text-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary text-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container max-w-6xl mx-auto px-4 py-6 flex-1 w-full">
        @if (session('success'))
            <div class="alert alert-success bg-emerald-100 text-emerald-900 border border-emerald-300 rounded-lg px-4 py-3 mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error bg-red-100 text-red-900 border border-red-300 rounded-lg px-4 py-3 mb-4">
                <ul style="margin:0; padding-left:1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 py-5 text-center text-sm text-slate-500">
        LelangSisa v{{ config('lelangsisa.version') }} — Selamatkan makanan sisa layak jual melalui lelang transparan.
    </footer>
</body>
</html>
