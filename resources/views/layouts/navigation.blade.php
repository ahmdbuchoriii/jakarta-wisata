<nav x-data="{ open: false }" class="bg-white border-b border-line">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-extrabold text-lg tracking-tight text-dark">
                        Jakarta<span class="text-brand" style="color:#E76F32;">Wisata</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}" class="text-mid hover:text-dark transition">
                        Beranda
                    </a>
                    <a href="{{ route('destinations.index') }}" class="text-mid hover:text-dark transition">
                        Daftar Wisata
                    </a>
                    <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'text-dark font-bold' : 'text-mid hover:text-dark' }} transition">
                        Pesanan Saya
                    </a>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-dark font-bold' : 'text-mid hover:text-dark' }} transition">
                        Dashboard
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:gap-4">
                <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-mid hover:text-dark transition">
                    {{ Auth::user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold px-3 py-1.5 border border-line text-mid hover:text-red-600 hover:border-red-200 transition">
                        Keluar
                    </button>
                </form>
            </div>

            <!-- Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 text-mid hover:text-dark">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-line bg-white px-5 py-4 space-y-3">
        <a href="{{ route('home') }}" class="block text-sm font-medium text-dark">Beranda</a>
        <a href="{{ route('destinations.index') }}" class="block text-sm font-medium text-dark">Daftar Wisata</a>
        <a href="{{ route('orders.index') }}" class="block text-sm font-medium text-dark">Pesanan Saya</a>
        <a href="{{ route('dashboard') }}" class="block text-sm font-bold text-dark">Dashboard</a>
        <div class="pt-3 border-t border-line space-y-2">
            <a href="{{ route('profile.edit') }}" class="block text-xs font-semibold text-mid">{{ Auth::user()->name }} (Profil)</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs font-semibold text-red-600">Keluar</button>
            </form>
        </div>
    </div>
</nav>
