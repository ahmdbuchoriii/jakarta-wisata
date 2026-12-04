<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — Jakarta Wisata')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand': { DEFAULT: '#E76F32', hover: '#D05A20', light: '#FDF0E8' },
                        'dark': '#191919',
                        'mid': '#777777',
                        'surface': '#F7F7F4',
                        'line': '#E8E8E5',
                    },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * { -webkit-font-smoothing: antialiased; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 9px 12px; font-size: 13px; font-weight: 600; color: #777; border-radius: 2px; transition: background 0.15s, color 0.15s; }
        .nav-item:hover { background: #F7F7F4; color: #191919; }
        .nav-item.active { background: #FDF0E8; color: #E76F32; }
        .nav-item.active i { color: #E76F32; }
        .nav-item i { width: 16px; height: 16px; color: #ccc; }
    </style>
    @stack('styles')
</head>
<body class="bg-surface text-dark min-h-screen flex">

    <!-- Mobile backdrop -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-dark/40 z-40 hidden md:hidden"></div>

    <!-- Sidebar -->
    <aside id="adminSidebar"
           class="fixed top-0 bottom-0 left-0 w-56 bg-white border-r border-line z-50 flex flex-col transition-transform duration-300 -translate-x-full md:translate-x-0">

        <!-- Brand -->
        <div class="h-14 flex items-center justify-between px-5 border-b border-line shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="font-extrabold text-base tracking-tight text-dark">
                Jakarta<span class="text-brand">Wisata</span>
            </a>
            <button id="closeSidebarBtn" class="md:hidden text-mid hover:text-dark p-1">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Nav Links -->
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
            <p class="text-[10px] font-bold uppercase tracking-widest text-mid px-3 mb-3">Menu</p>

            <a href="{{ route('admin.dashboard') }}"
               class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i> Dashboard
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i data-lucide="layers"></i> Kategori
            </a>
            <a href="{{ route('admin.destinations.index') }}"
               class="nav-item {{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
                <i data-lucide="map-pin"></i> Data Wisata
            </a>
            <a href="{{ route('admin.tickets.index') }}"
               class="nav-item {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
                <i data-lucide="ticket"></i> Data Tiket
            </a>
            <a href="{{ route('admin.orders.index') }}"
               class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i data-lucide="shopping-bag"></i> Data Pesanan
            </a>
            <a href="{{ route('admin.payments.index') }}"
               class="nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <i data-lucide="credit-card"></i> Data Pembayaran
            </a>
        </nav>

        <!-- Bottom Actions -->
        <div class="border-t border-line p-3 space-y-0.5">
            <a href="{{ route('home') }}" target="_blank" class="nav-item">
                <i data-lucide="external-link"></i> Lihat Website
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item w-full text-left text-red-500 hover:bg-red-50 hover:text-red-600">
                    <i data-lucide="log-out" style="color: #ef4444;"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main area -->
    <div class="flex-1 flex flex-col md:pl-56 min-h-screen">

        <!-- Top Bar -->
        <header class="sticky top-0 z-30 bg-white border-b border-line h-14 px-5 sm:px-8 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <button id="openSidebarBtn" class="md:hidden p-1.5 text-mid hover:text-dark">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div>
                    <h1 class="text-sm font-bold text-dark">@yield('page_title', 'Dashboard')</h1>
                </div>
            </div>

            <!-- Right side -->
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-2 text-xs text-mid">
                    <span class="font-semibold text-dark">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <span class="px-2 py-0.5 bg-brand-light text-brand text-[10px] font-bold uppercase tracking-wider">{{ ucfirst(Auth::user()->role ?? 'admin') }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" class="p-2 text-mid hover:text-red-600 transition">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </header>

        <!-- Page Body -->
        <main class="flex-1 p-5 sm:p-8">

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 text-sm flex items-start gap-3">
                    <i data-lucide="check-circle" class="w-4 h-4 text-green-600 shrink-0 mt-0.5"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-sm flex items-start gap-3">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-sm flex items-start gap-3">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="border-t border-line bg-white px-5 sm:px-8 py-4 text-xs text-mid flex items-center justify-between">
            <span>&copy; {{ date('Y') }} Jakarta Wisata — Panel Administrator</span>
            <span>v1.0</span>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') lucide.createIcons();

            const openBtn = document.getElementById('openSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            }
            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }

            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
        });
    </script>
    @stack('scripts')
</body>
</html>
