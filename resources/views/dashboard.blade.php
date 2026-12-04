<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-extrabold text-xl text-dark leading-tight">
                    Dashboard Pengguna
                </h1>
                <p class="text-xs text-mid mt-0.5">Selamat datang kembali, {{ Auth::user()->name }}</p>
            </div>
            <a href="{{ route('destinations.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-white text-xs font-bold hover:opacity-90 transition" style="background:#E76F32;">
                <i data-lucide="compass" class="w-4 h-4"></i>
                <span>Jelajahi Wisata Jakarta</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 space-y-6">
            <!-- Welcome Greeting Card -->
            <div class="bg-white p-6 sm:p-8 border border-line flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <span class="inline-block px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-dark bg-surface border border-line">
                        Akun Terverifikasi
                    </span>
                    <h2 class="text-2xl font-extrabold text-dark tracking-tight">
                        Halo, {{ Auth::user()->name }}
                    </h2>
                    <p class="text-sm text-mid max-w-xl leading-relaxed">
                        Anda saat ini masuk sebagai <strong>{{ Auth::user()->role === 'admin' ? 'Administrator' : 'Pengunjung / Pembeli' }}</strong>. Anda dapat melihat informasi lengkap seluruh destinasi wisata di Jakarta serta mengelola informasi profil Anda.
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('orders.index') }}" class="px-4 py-2.5 bg-brand text-white font-semibold text-xs hover:opacity-90 transition">
                        Pesanan Saya
                    </a>
                    <a href="{{ route('profile.edit') }}" class="px-4 py-2.5 border border-line text-dark font-semibold text-xs hover:bg-surface transition">
                        Edit Profil
                    </a>
                    <a href="{{ route('destinations.index') }}" class="px-4 py-2.5 bg-dark text-white font-semibold text-xs hover:bg-brand transition">
                        Daftar Wisata
                    </a>
                </div>
            </div>

            <!-- Info Summary Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white p-5 border border-line flex items-center gap-4">
                    <div class="w-10 h-10 bg-surface border border-line flex items-center justify-center text-dark">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-xs text-mid block">Nama Akun</span>
                        <span class="text-sm font-bold text-dark">{{ Auth::user()->name }}</span>
                    </div>
                </div>

                <div class="bg-white p-5 border border-line flex items-center gap-4">
                    <div class="w-10 h-10 bg-surface border border-line flex items-center justify-center text-dark">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                    </div>
                    <div class="truncate">
                        <span class="text-xs text-mid block">Email Terdaftar</span>
                        <span class="text-sm font-bold text-dark truncate block">{{ Auth::user()->email }}</span>
                    </div>
                </div>

                <div class="bg-white p-5 border border-line flex items-center gap-4">
                    <div class="w-10 h-10 bg-surface border border-line flex items-center justify-center text-dark">
                        <i data-lucide="shield" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-xs text-mid block">Peran Sistem</span>
                        <span class="text-sm font-bold text-dark capitalize">{{ Auth::user()->role }}</span>
                    </div>
                </div>
            </div>

            <!-- Information Card -->
            <div class="bg-white p-6 border border-line space-y-3">
                <h3 class="font-bold text-dark text-sm">Pemesanan Tiket Wisata Online</h3>
                <p class="text-xs text-mid leading-relaxed">
                    Fitur pemesanan tiket wisata telah aktif. Anda dapat memesan tiket destinasi wisata favorit Anda langsung melalui halaman detail wisata, memilih tanggal kunjungan dan jumlah tiket dewasa maupun anak-anak.
                </p>
                <div class="pt-2 flex items-center gap-4">
                    <a href="{{ route('orders.index') }}" class="text-xs font-bold text-brand hover:underline inline-flex items-center gap-1" style="color:#E76F32;">
                        <span>Lihat Riwayat Pesanan Anda</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                    <span class="text-mid text-xs">&bull;</span>
                    <a href="{{ route('destinations.index') }}" class="text-xs font-bold text-dark hover:text-brand transition inline-flex items-center gap-1">
                        <span>Pesan Tiket Sekarang</span>
                        <i data-lucide="compass" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
