<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jakarta Wisata — Panduan Destinasi Ibu Kota')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand': {
                            DEFAULT: '#E76F32',
                            hover: '#D05A20',
                            light: '#FDF0E8',
                        },
                        'dark': '#191919',
                        'mid': '#777777',
                        'surface': '#F7F7F4',
                        'line': '#E8E8E5',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * { -webkit-font-smoothing: antialiased; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: #191919; background: #fff; }
        .nav-link { position: relative; }
        .nav-link.active::after { content: ''; position: absolute; bottom: -2px; left: 0; right: 0; height: 2px; background: #E76F32; border-radius: 1px; }
        .btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #E76F32; color: #fff; font-weight: 700; font-size: 14px; letter-spacing: 0.01em; border-radius: 4px; transition: background 0.15s; }
        .btn-primary:hover { background: #D05A20; }
        .btn-secondary { display: inline-flex; align-items: center; gap: 8px; padding: 11px 24px; color: #191919; font-weight: 600; font-size: 14px; border: 1.5px solid #E8E8E5; border-radius: 4px; transition: border-color 0.15s, background 0.15s; }
        .btn-secondary:hover { border-color: #191919; background: #F7F7F4; }
        input, select, textarea { outline: none; }
        input:focus, select:focus, textarea:focus { ring: none; }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen bg-white text-dark">

    <!-- Navigation -->
    <header class="sticky top-0 z-50 bg-white border-b border-line" id="mainHeader">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="flex items-center justify-between h-16 md:h-18">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                    <span class="text-dark font-extrabold text-lg tracking-tight">Jakarta<span class="text-brand">Wisata</span></span>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                    <a href="{{ route('home') }}"
                       class="nav-link text-dark hover:text-brand transition-colors {{ request()->routeIs('home') ? 'active font-semibold' : 'text-mid' }}">
                        Beranda
                    </a>
                    <a href="{{ route('destinations.index') }}"
                       class="nav-link text-dark hover:text-brand transition-colors {{ request()->routeIs('destinations.*') ? 'active font-semibold' : 'text-mid' }}">
                        Destinasi
                    </a>
                </nav>

                <!-- Desktop Auth -->
                <div class="hidden md:flex items-center gap-4">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-mid hover:text-dark transition">Panel Admin</a>
                        @else
                            <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-mid hover:text-dark transition {{ request()->routeIs('orders.*') ? 'text-brand font-bold' : '' }}">Pesanan Saya</a>
                            <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-mid hover:text-dark transition">Akun</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-secondary text-xs py-2 px-4">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-mid hover:text-dark transition">Masuk</a>
                        <a href="{{ route('destinations.index') }}" class="btn-primary py-2.5 px-5 text-xs">Jelajahi</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button type="button" id="mobileMenuBtn" class="md:hidden p-2 text-dark" aria-label="Menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-line bg-white">
            <div class="max-w-7xl mx-auto px-5 py-4 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('home') ? 'text-brand' : 'text-dark' }}">Beranda</a>
                <a href="{{ route('destinations.index') }}" class="block px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('destinations.*') ? 'text-brand' : 'text-dark' }}">Destinasi</a>
                <div class="pt-3 border-t border-line space-y-2">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 text-sm font-semibold text-dark">Panel Admin</a>
                        @else
                            <a href="{{ route('orders.index') }}" class="block px-3 py-2.5 text-sm font-semibold text-dark">Pesanan Saya</a>
                            <a href="{{ route('dashboard') }}" class="block px-3 py-2.5 text-sm font-semibold text-dark">Akun Saya</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2.5 text-sm font-semibold text-red-600">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block px-3 py-2.5 text-sm font-semibold text-dark">Masuk</a>
                        <a href="{{ route('register') }}" class="block px-3 py-2.5 text-sm font-semibold text-brand">Daftar Akun</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-16 pb-10 mt-24">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 pb-12 border-b border-white/10">

                <!-- Brand -->
                <div class="md:col-span-5 space-y-4">
                    <a href="{{ route('home') }}">
                        <span class="text-white font-extrabold text-2xl tracking-tight">Jakarta<span class="text-brand">Wisata</span></span>
                    </a>
                    <p class="text-sm text-white/50 leading-relaxed max-w-sm">
                        Platform informasi destinasi pariwisata Daerah Khusus Ibukota Jakarta. Temukan wisata sejarah, budaya, alam, dan rekreasi keluarga dengan informasi lengkap.
                    </p>
                </div>

                <!-- Navigation -->
                <div class="md:col-span-3 space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-white/40">Navigasi</h4>
                    <ul class="space-y-2.5 text-sm text-white/60">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('destinations.index') }}" class="hover:text-white transition">Semua Destinasi</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk Akun</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar Akun</a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div class="md:col-span-4 space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-white/40">Kategori Wisata</h4>
                    <ul class="space-y-2.5 text-sm text-white/60">
                        <li><a href="{{ route('destinations.index', ['category' => 'wisata-sejarah']) }}" class="hover:text-white transition">Wisata Sejarah</a></li>
                        <li><a href="{{ route('destinations.index', ['category' => 'wisata-budaya']) }}" class="hover:text-white transition">Wisata Budaya</a></li>
                        <li><a href="{{ route('destinations.index', ['category' => 'wisata-alam']) }}" class="hover:text-white transition">Wisata Alam</a></li>
                        <li><a href="{{ route('destinations.index', ['category' => 'wisata-rekreasi']) }}" class="hover:text-white transition">Wisata Rekreasi</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/30">
                <p>&copy; {{ date('Y') }} Jakarta Wisata. Seluruh hak cipta dilindungi.</p>
                <p>Sistem Informasi Pariwisata Ibu Kota Jakarta</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') lucide.createIcons();

            const btn = document.getElementById('mobileMenuBtn');
            const menu = document.getElementById('mobileMenu');
            if (btn && menu) {
                btn.addEventListener('click', () => menu.classList.toggle('hidden'));
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
