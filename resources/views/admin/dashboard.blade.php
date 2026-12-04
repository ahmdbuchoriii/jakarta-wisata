@extends('layouts.admin')

@section('title', 'Dashboard Administrator — Jakarta Wisata')
@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-8">

    {{-- Welcome Card --}}
    <div class="bg-dark text-white p-6 sm:p-8 border border-line">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/10 text-white text-[11px] font-bold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 bg-brand" style="background-color:#E76F32;"></span>
                    Mode Administrator Aktif
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h2>
                <p class="text-xs sm:text-sm text-white/60 max-w-xl leading-relaxed">
                    Sistem siap digunakan untuk memantau data destinasi, mengelola kategori wisata Jakarta, dan mengatur informasi tarif tiket.
                </p>
            </div>
            <div class="hidden md:block text-right">
                <span class="text-xs text-white/40 block">Tanggal Operasional</span>
                <span class="text-sm font-semibold text-white font-mono">{{ now()->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    {{-- 4 Stat Cards --}}
    <div>
        <div class="mb-4">
            <h3 class="text-xs font-bold uppercase tracking-widest text-mid">Ikhtisar Data Wisata</h3>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            {{-- Stat 1 --}}
            <div class="bg-white border border-line p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-mid block mb-2">Kategori Wisata</span>
                    <span class="text-3xl font-extrabold text-dark block tracking-tight">
                        {{ number_format($totalCategories, 0, ',', '.') }}
                    </span>
                </div>
                <span class="text-xs text-mid mt-3 pt-3 border-t border-line block">Kategori terdaftar</span>
            </div>

            {{-- Stat 2 --}}
            <div class="bg-white border border-line p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-mid block mb-2">Total Destinasi</span>
                    <span class="text-3xl font-extrabold text-dark block tracking-tight">
                        {{ number_format($totalDestinations, 0, ',', '.') }}
                    </span>
                </div>
                <span class="text-xs text-mid mt-3 pt-3 border-t border-line block">Objek wisata ibu kota</span>
            </div>

            {{-- Stat 3 --}}
            <div class="bg-white border border-line p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-mid block mb-2">Wisata Aktif</span>
                    <span class="text-3xl font-extrabold text-brand block tracking-tight" style="color:#E76F32;">
                        {{ number_format($totalActiveDestinations, 0, ',', '.') }}
                    </span>
                </div>
                <span class="text-xs text-green-700 mt-3 pt-3 border-t border-line block font-medium">Tayang di website</span>
            </div>

            {{-- Stat 4 --}}
            <div class="bg-white border border-line p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-mid block mb-2">Jenis Tiket</span>
                    <span class="text-3xl font-extrabold text-dark block tracking-tight">
                        {{ number_format($totalTickets, 0, ',', '.') }}
                    </span>
                </div>
                <span class="text-xs text-mid mt-3 pt-3 border-t border-line block">Tarif dewasa &amp; anak</span>
            </div>
        </div>
    </div>

    {{-- Quick Access Shortcuts --}}
    <div>
        <div class="mb-4">
            <h3 class="text-xs font-bold uppercase tracking-widest text-mid">Akses Cepat Pengelolaan</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            <a href="{{ route('admin.categories.index') }}"
               class="group bg-white border border-line p-5 hover:border-brand transition-colors flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-surface border border-line flex items-center justify-center text-dark group-hover:text-brand group-hover:border-brand transition-colors">
                        <i data-lucide="layers" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-dark group-hover:text-brand transition-colors">Kelola Kategori</h4>
                        <p class="text-xs text-mid">Atur kategori tempat wisata</p>
                    </div>
                </div>
                <i data-lucide="arrow-right" class="w-4 h-4 text-mid group-hover:text-brand transition-colors"></i>
            </a>

            <a href="{{ route('admin.destinations.index') }}"
               class="group bg-white border border-line p-5 hover:border-brand transition-colors flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-surface border border-line flex items-center justify-center text-dark group-hover:text-brand group-hover:border-brand transition-colors">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-dark group-hover:text-brand transition-colors">Kelola Destinasi</h4>
                        <p class="text-xs text-mid">Tambah &amp; edit objek wisata</p>
                    </div>
                </div>
                <i data-lucide="arrow-right" class="w-4 h-4 text-mid group-hover:text-brand transition-colors"></i>
            </a>

            <a href="{{ route('admin.tickets.index') }}"
               class="group bg-white border border-line p-5 hover:border-brand transition-colors flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-surface border border-line flex items-center justify-center text-dark group-hover:text-brand group-hover:border-brand transition-colors">
                        <i data-lucide="ticket" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-dark group-hover:text-brand transition-colors">Kelola Tiket</h4>
                        <p class="text-xs text-mid">Pengaturan tarif &amp; kuota</p>
                    </div>
                </div>
                <i data-lucide="arrow-right" class="w-4 h-4 text-mid group-hover:text-brand transition-colors"></i>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="group bg-white border border-line p-5 hover:border-brand transition-colors flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-surface border border-line flex items-center justify-center text-dark group-hover:text-brand group-hover:border-brand transition-colors">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-dark group-hover:text-brand transition-colors">Data Pesanan</h4>
                        <p class="text-xs text-mid">{{ number_format($totalOrders, 0, ',', '.') }} total pesanan</p>
                    </div>
                </div>
                <i data-lucide="arrow-right" class="w-4 h-4 text-mid group-hover:text-brand transition-colors"></i>
            </a>

            <a href="{{ route('admin.payments.index') }}"
               class="group bg-white border border-line p-5 hover:border-brand transition-colors flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-surface border border-line flex items-center justify-center text-dark group-hover:text-brand group-hover:border-brand transition-colors">
                        <i data-lucide="credit-card" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-dark group-hover:text-brand transition-colors">Data Pembayaran</h4>
                        <p class="text-xs text-mid">{{ number_format($totalPayments, 0, ',', '.') }} pembayaran · {{ $pendingPayments }} menunggu</p>
                    </div>
                </div>
                <i data-lucide="arrow-right" class="w-4 h-4 text-mid group-hover:text-brand transition-colors"></i>
            </a>
        </div>
    </div>

    {{-- Recent Destinations Table --}}
    <div class="bg-white border border-line overflow-hidden">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <div>
                <h3 class="font-bold text-dark text-sm">Destinasi Wisata Terbaru</h3>
                <p class="text-xs text-mid">Daftar objek wisata yang terakhir ditambahkan di sistem</p>
            </div>
            <a href="{{ route('admin.destinations.index') }}" class="text-xs font-semibold text-brand hover:underline" style="color:#E76F32;">
                Lihat Semua
            </a>
        </div>

        @if($recentDestinations->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface text-[11px] font-bold uppercase tracking-wider text-mid">
                            <th class="px-6 py-3">Wisata</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Harga Mulai</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Tanggal Ditambahkan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($recentDestinations as $dest)
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $dest->image_url }}" alt="{{ $dest->name }}"
                                             class="w-10 h-10 object-cover shrink-0 bg-surface border border-line">
                                        <div>
                                            <span class="font-semibold text-dark block leading-snug">{{ $dest->name }}</span>
                                            <span class="text-xs text-mid truncate block max-w-xs">{{ $dest->address }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="text-xs font-semibold text-mid bg-surface border border-line px-2.5 py-1">
                                        {{ $dest->category?->name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 font-bold text-dark text-sm">
                                    @if($dest->min_price !== null)
                                        Rp {{ number_format($dest->min_price, 0, ',', '.') }}
                                    @else
                                        <span class="text-mid font-normal text-xs">Belum ada tiket</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5">
                                    @if($dest->status === 'active')
                                        <span class="text-xs font-semibold text-green-700 bg-green-50 border border-green-200 px-2.5 py-1">Aktif</span>
                                    @else
                                        <span class="text-xs font-semibold text-mid bg-surface border border-line px-2.5 py-1">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-xs text-mid whitespace-nowrap">
                                    {{ $dest->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="py-16 text-center">
                <i data-lucide="map-pin-off" class="w-8 h-8 text-line mx-auto mb-3"></i>
                <h4 class="text-sm font-bold text-dark">Belum Ada Tempat Wisata</h4>
                <p class="text-xs text-mid mt-1">Data objek wisata belum tersedia di sistem.</p>
                <div class="mt-4">
                    <a href="{{ route('admin.destinations.create') }}" class="text-xs font-bold text-brand hover:underline" style="color:#E76F32;">
                        Tambah Destinasi Baru
                    </a>
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
