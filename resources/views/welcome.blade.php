<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Menu Kafe</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #fffbeb;
            color: #1f2937;
            line-height: 1.5;
        }
        .navbar {
            background: linear-gradient(135deg, #78350f 0%, #92400e 100%);
            color: #ffffff;
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 10px rgba(120, 53, 15, 0.2);
        }
        .nav-container {
            max-width: 1150px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
        }
        .nav-link {
            background-color: #fef3c7;
            color: #78350f;
            padding: 0.45rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
        }
        .hero {
            text-align: center;
            padding: 2.5rem 1rem 1.5rem;
            max-width: 800px;
            margin: 0 auto;
        }
        .hero h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #78350f;
            margin-bottom: 0.4rem;
        }
        .hero p {
            color: #78350f;
            opacity: 0.85;
            font-size: 1rem;
        }
        .filter-box {
            max-width: 900px;
            margin: 0 auto 2rem;
            padding: 0 1rem;
        }
        .search-form {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            background-color: #ffffff;
            padding: 1rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 15px rgba(120, 53, 15, 0.08);
            border: 1px solid #fde68a;
        }
        .search-input {
            flex: 1;
            min-width: 220px;
            padding: 0.65rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            color: #111827 !important;
            background-color: #ffffff !important;
        }
        .category-select {
            padding: 0.65rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            color: #111827 !important;
            background-color: #ffffff !important;
            min-width: 160px;
        }
        .btn-search {
            background-color: #92400e;
            color: #ffffff;
            border: none;
            padding: 0.65rem 1.4rem;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-reset {
            background-color: #f3f4f6;
            color: #374151;
            padding: 0.65rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .menu-grid {
            max-width: 1150px;
            margin: 0 auto 3rem;
            padding: 0 1rem;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(265px, 1fr));
            gap: 1.5rem;
        }
        .card {
            background-color: #ffffff;
            border-radius: 0.85rem;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            border: 1px solid #fde68a;
            display: flex;
            flex-direction: column;
        }
        .card-img-wrap {
            position: relative;
            width: 100%;
            height: 200px;
            background-color: #fef3c7;
        }
        .card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .badge-soldout {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background-color: #dc2626;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
        }
        .card-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .badge-cat {
            align-self: flex-start;
            background-color: #fef3c7;
            color: #92400e;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 0.375rem;
            margin-bottom: 0.5rem;
        }
        .card-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.4rem;
        }
        .card-desc {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 1rem;
            flex: 1;
        }
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.75rem;
            border-top: 1px solid #fef3c7;
        }
        .price {
            font-size: 1.05rem;
            font-weight: 700;
            color: #92400e;
        }
        .status-ready {
            font-size: 0.75rem;
            font-weight: 600;
            color: #166534;
            background-color: #dcfce7;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
        }
        .status-empty {
            font-size: 0.75rem;
            font-weight: 600;
            color: #991b1b;
            background-color: #fee2e2;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
        }
        footer {
            text-align: center;
            padding: 1.5rem;
            background-color: #fef3c7;
            color: #78350f;
            font-size: 0.875rem;
            border-top: 1px solid #fde68a;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ url('/') }}" class="brand">
                <svg style="width: 26px; height: 26px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 1v3M10 1v3M14 1v3" />
                </svg>
                <span>Katalog Kafe</span>
            </a>

            <div>
                @auth
                    <a href="{{ route('menus.index') }}" class="nav-link">Kelola Menu (Admin)</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="hero">
        <h1>Jelajahi Cita Rasa Kafe Kami</h1>
        <p>Nikmati beragam kopi, minuman segar, hingga cemilan.</p>
    </div>

    <div class="filter-box">
        <form action="{{ url('/') }}" method="GET" class="search-form">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama kopi, makanan, atau snack..." class="search-input">

            <select name="category" class="category-select">
                <option value="">Semua Kategori</option>
                <option value="Kopi" {{ request('category') == 'Kopi' ? 'selected' : '' }}>Kopi</option>
                <option value="Non-Kopi" {{ request('category') == 'Non-Kopi' ? 'selected' : '' }}>Non-Kopi</option>
                <option value="Makanan" {{ request('category') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                <option value="Snack" {{ request('category') == 'Snack' ? 'selected' : '' }}>Snack</option>
            </select>

            <button type="submit" class="btn-search">Cari Menu</button>

            @if(request('search') || request('category'))
                <a href="{{ url('/') }}" class="btn-reset">Reset</a>
            @endif
        </form>
    </div>

    <div class="menu-grid">
        @forelse($menus as $menu)
            <div class="card">
                <div class="card-img-wrap">
                    @if($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="card-img">
                    @else
                        <div style="height: 100%; display: flex; align-items: center; justify-content: center; color: #92400e; font-size: 0.875rem;">
                            Belum Ada Foto
                        </div>
                    @endif

                    @if(!$menu->is_available)
                        <span class="badge-soldout">Habis</span>
                    @endif
                </div>

                <div class="card-body">
                    <span class="badge-cat">{{ $menu->category }}</span>
                    <h3 class="card-title">{{ $menu->name }}</h3>
                    <p class="card-desc">{{ $menu->description ?: 'Menu spesial pilihan kafe.' }}</p>

                    <div class="card-footer">
                        <span class="price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        @if($menu->is_available)
                            <span class="status-ready">Tersedia</span>
                        @else
                            <span class="status-empty">Habis</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: #ffffff; border-radius: 0.75rem; border: 1px solid #fde68a; color: #6b7280;">
                Menu yang kamu cari tidak ditemukan.
            </div>
        @endforelse
    </div>

    <footer>
        &copy; {{ date('Y') }} Katalog Menu Kafe. Dibuat dengan Laravel.
    </footer>

</body>
</html>