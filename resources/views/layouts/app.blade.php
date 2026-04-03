<!DOCTYPE html>
<html lang="vi" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MovieTinh - Xem phim online miễn phí, chất lượng HD. Phim bộ, phim lẻ, phim chiếu rạp mới nhất.">
    <title>{{ $title ?? 'MovieTinh - Xem Phim Online HD' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        :root {
            --bg-primary: #0a0a0f;
            --bg-secondary: #111118;
            --bg-card: #16161f;
            --bg-glass: rgba(22, 22, 31, 0.7);
            --accent: #e50914;
            --accent-hover: #ff1a24;
            --accent-glow: rgba(229, 9, 20, 0.3);
            --text-primary: #f5f5f7;
            --text-secondary: #a0a0b0;
            --text-muted: #606075;
            --border: rgba(255,255,255,0.08);
            --radius: 12px;
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-primary); }
        ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 3px; }

        /* Nav */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: rgba(10,10,15,0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .nav-logo {
            font-size: 1.6rem; font-weight: 900;
            background: linear-gradient(135deg, var(--accent), #ff6b35);
            background-clip: text;
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none; letter-spacing: -0.5px;
        }
        .nav-links { display: flex; gap: 4px; align-items: center; }
        .nav-link {
            padding: 8px 14px; border-radius: 8px;
            color: var(--text-secondary); text-decoration: none;
            font-size: 0.875rem; font-weight: 500;
            transition: var(--transition);
        }
        .nav-link:hover { color: var(--text-primary); background: var(--border); }
        .nav-link.active { color: var(--accent); }

        /* Dropdown */
        .nav-dropdown-trigger:hover .nav-dropdown {
            opacity: 1; visibility: visible; transform: translateY(0);
        }
        .nav-dropdown {
            position: absolute; top: 100%; left: 0; min-width: 180px;
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            opacity: 0; visibility: hidden; transform: translateY(10px);
            transition: var(--transition); z-index: 10;
        }
        .nav-dropdown a {
            display: block; padding: 10px 14px; border-radius: 8px;
            color: var(--text-secondary); text-decoration: none;
            font-size: 0.8rem; font-weight: 500; transition: var(--transition);
        }
        .nav-dropdown a:hover { background: var(--border); color: var(--accent); }
        .nav-search {
            display: flex; align-items: center; gap: 8px;
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: 10px; padding: 8px 14px;
            transition: var(--transition);
        }
        .nav-search:focus-within { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow); }
        .nav-search input {
            background: none; border: none; outline: none;
            color: var(--text-primary); font-size: 0.875rem; width: 180px;
        }
        .nav-search input::placeholder { color: var(--text-muted); }
        .nav-search svg { color: var(--text-muted); width: 16px; height: 16px; flex-shrink: 0; }

        /* Main */
        .main { padding-top: 64px; min-height: 100vh; }

        /* Movie card */
        .movie-card {
            position: relative; border-radius: var(--radius);
            overflow: hidden; cursor: pointer;
            transition: var(--transition);
            background: var(--bg-card);
        }
        .movie-card:hover { transform: translateY(-6px) scale(1.02); box-shadow: 0 20px 60px rgba(0,0,0,0.6); }
        .movie-card:hover .card-overlay { opacity: 1; }
        .movie-card img {
            width: 100%; aspect-ratio: 2/3; object-fit: cover;
            display: block; transition: var(--transition);
        }
        .card-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.3) 60%, transparent 100%);
            opacity: 0; transition: var(--transition);
            display: flex; flex-direction: column; justify-content: flex-end; padding: 14px;
        }
        .card-title { font-size: 0.8rem; font-weight: 600; line-height: 1.3; color: #fff; margin-bottom: 4px; }
        .card-meta { font-size: 0.7rem; color: var(--text-secondary); display: flex; gap: 6px; flex-wrap: wrap; }
        .card-badge {
            position: absolute; top: 8px; left: 8px;
            background: var(--accent); color: #fff;
            font-size: 0.6rem; font-weight: 700; padding: 3px 7px;
            border-radius: 4px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .card-quality {
            position: absolute; top: 8px; right: 8px;
            background: rgba(0,0,0,0.7); color: #facc15;
            font-size: 0.6rem; font-weight: 700; padding: 3px 7px;
            border-radius: 4px; border: 1px solid rgba(250,204,21,0.4);
        }

        /* Grid */
        .movie-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 16px;
        }

        /* Section */
        .section { padding: 40px 24px; max-width: 1400px; margin: 0 auto; }
        .section-heading {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px;
        }
        .section-title {
            font-size: 1.25rem; font-weight: 700;
            display: flex; align-items: center; gap: 10px;
        }
        .section-title::before {
            content: ''; display: inline-block;
            width: 4px; height: 22px; background: var(--accent);
            border-radius: 2px;
        }
        .section-link { font-size: 0.8rem; color: var(--accent); text-decoration: none; font-weight: 500; }
        .section-link:hover { text-decoration: underline; }

        /* Tabs */
        .tabs { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 24px; }
        .tab-btn {
            padding: 7px 16px; border-radius: 8px; border: 1px solid var(--border);
            background: transparent; color: var(--text-secondary); cursor: pointer;
            font-size: 0.8rem; font-weight: 500; transition: var(--transition);
            font-family: 'Inter', sans-serif;
        }
        .tab-btn:hover { border-color: var(--accent); color: var(--accent); }
        .tab-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }

        /* Hero banner */
        .hero {
            position: relative; overflow: hidden;
            min-height: 60vh; display: flex; align-items: flex-end;
        }
        .hero-bg {
            position: absolute; inset: 0;
            background: linear-gradient(135deg, #0a0a0f 0%, #1a0510 50%, #0a0010 100%);
        }
        .hero-bg::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(to right, rgba(10,10,15,0.95) 40%, transparent 100%),
                        linear-gradient(to top, rgba(10,10,15,1) 0%, transparent 60%);
        }
        .hero-content {
            position: relative; z-index: 2;
            padding: 40px 24px 48px; max-width: 600px;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--accent-glow); border: 1px solid var(--accent);
            color: var(--accent); font-size: 0.75rem; font-weight: 600;
            padding: 4px 12px; border-radius: 20px; margin-bottom: 16px;
        }
        .hero-title { font-size: clamp(1.8rem, 5vw, 3rem); font-weight: 900; line-height: 1.1; margin-bottom: 12px; }
        .hero-desc { color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6; margin-bottom: 24px; max-width: 500px; }
        .hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--accent); color: #fff; font-weight: 700;
            padding: 12px 28px; border-radius: 10px; text-decoration: none;
            font-size: 0.9rem; transition: var(--transition); border: none; cursor: pointer;
            font-family: 'Inter', sans-serif;
        }
        .btn-primary:hover { background: var(--accent-hover); box-shadow: 0 8px 25px var(--accent-glow); transform: translateY(-2px); }
        .btn-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--bg-glass); backdrop-filter: blur(10px);
            border: 1px solid var(--border); color: var(--text-primary);
            padding: 12px 24px; border-radius: 10px; text-decoration: none;
            font-size: 0.9rem; font-weight: 600; transition: var(--transition);
        }
        .btn-secondary:hover { border-color: var(--accent); color: var(--accent); }

        /* Search input (page) */
        .search-input {
            width: 100%; background: var(--bg-card);
            border: 1px solid var(--border); outline: none;
            border-radius: var(--radius); color: var(--text-primary);
            padding: 16px 20px; font-size: 1.1rem; font-family: 'Inter', sans-serif;
            transition: var(--transition);
        }
        .search-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow); }

        /* Episode buttons */
        .ep-grid { display: flex; flex-wrap: wrap; gap: 8px; }
        .ep-btn {
            padding: 6px 14px; border-radius: 8px;
            background: var(--bg-card); border: 1px solid var(--border);
            color: var(--text-secondary); cursor: pointer; font-size: 0.8rem;
            transition: var(--transition); font-family: 'Inter', sans-serif;
        }
        .ep-btn:hover { border-color: var(--accent); color: var(--accent); }
        .ep-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }

        /* Player */
        .player-wrap {
            position: relative; width: 100%; aspect-ratio: 16/9;
            background: #000; border-radius: var(--radius); overflow: hidden;
        }
        .player-wrap iframe { width: 100%; height: 100%; border: none; }

        /* Tag */
        .tag {
            display: inline-block; padding: 3px 10px;
            border-radius: 6px; font-size: 0.72rem; font-weight: 500;
            background: var(--bg-secondary); border: 1px solid var(--border);
            color: var(--text-secondary); text-decoration: none;
        }
        .tag:hover { border-color: var(--accent); color: var(--accent); }
        .tag-red { background: var(--accent-glow); border-color: var(--accent); color: var(--accent); }

        /* Load more */
        .load-more-btn {
            display: block; margin: 32px auto 0;
            background: var(--bg-card); border: 1px solid var(--border);
            color: var(--text-primary); padding: 12px 40px;
            border-radius: var(--radius); cursor: pointer; font-size: 0.9rem;
            font-weight: 600; transition: var(--transition); font-family: 'Inter', sans-serif;
        }
        .load-more-btn:hover { border-color: var(--accent); color: var(--accent); }

        /* Footer */
        footer {
            border-top: 1px solid var(--border);
            padding: 32px 24px; margin-top: 60px;
            text-align: center; color: var(--text-muted); font-size: 0.8rem;
        }
        footer a { color: var(--accent); text-decoration: none; }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .nav-search input { width: 120px; }
            .movie-grid { grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 10px; }
            .section { padding: 24px 16px; }
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeInUp 0.4s ease both; }

        /* Livewire loading indicator */
        [wire\:loading] { opacity: 0.6; pointer-events: none; }
        .spinner {
            display: inline-block; width: 16px; height: 16px;
            border: 2px solid var(--border); border-top-color: var(--accent);
            border-radius: 50%; animation: spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div style="display:flex;align-items:center;gap:24px">
            <a href="{{ route('home') }}" class="nav-logo">🎬 MovieTinh</a>
            <div class="nav-links">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Trang chủ</a>
                
                <!-- Category Dropdown (Simplified) -->
                <div style="position:relative" class="nav-dropdown-trigger">
                    <a href="#" class="nav-link">Thể loại ▾</a>
                    <div class="nav-dropdown">
                        <a href="{{ route('movies.category', 'hanh-dong') }}">Hành động</a>
                        <a href="{{ route('movies.category', 'tinh-cam') }}">Tình cảm</a>
                        <a href="{{ route('movies.category', 'hai-huoc') }}">Hài hước</a>
                        <a href="{{ route('movies.category', 'vien-tuong') }}">Viễn tưởng</a>
                        <a href="{{ route('movies.category', 'kinh-di') }}">Kinh dị</a>
                        <a href="{{ route('movies.category', 'hoat-hinh') }}">Hoạt hình</a>
                    </div>
                </div>

                <a href="{{ route('movies.list', 'phim-bo') }}" class="nav-link">Phim Bộ</a>
                <a href="{{ route('movies.list', 'phim-le') }}" class="nav-link">Phim Lẻ</a>
                
                <!-- Year Dropdown (Simplified) -->
                <div style="position:relative" class="nav-dropdown-trigger">
                    <a href="#" class="nav-link">Năm ▾</a>
                    <div class="nav-dropdown">
                        @foreach(range(date('Y'), date('Y')-5) as $year)
                            <a href="{{ route('movies.year', $year) }}">{{ $year }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <form action="{{ route('search') }}" method="GET" class="nav-search">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" placeholder="Tìm phim..." value="{{ request('q') }}">
        </form>
    </nav>

    <main class="main">
        {{ $slot }}
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} <a href="{{ route('home') }}">MovieTinh</a>. Dữ liệu từ <a href="https://ophim1.com" target="_blank">OPhim</a>.</p>
    </footer>

    @livewireScripts
</body>
</html>
