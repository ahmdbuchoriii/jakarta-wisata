@extends('layouts.public')

@section('title', 'Informasi Pembayaran — ' . $order->order_code . ' — Jakarta Wisata')

@section('content')

{{-- Breadcrumb --}}
<div class="border-b border-line py-3.5 bg-surface">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between text-xs text-mid">
        <nav class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-dark transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('orders.index') }}" class="hover:text-dark transition">Pesanan Saya</a>
            <span>/</span>
            <a href="{{ route('checkout.success', $order->id) }}" class="hover:text-dark transition">Checkout</a>
            <span>/</span>
            <span class="text-dark font-semibold">Tahap Pembayaran</span>
        </nav>
        <a href="{{ route('orders.index') }}" class="hidden sm:flex items-center gap-1.5 font-semibold hover:text-dark transition">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Pesanan Saya
        </a>
    </div>
</div>

<section class="py-12 lg:py-16 bg-surface min-h-[calc(100vh-200px)]">
    <div class="max-w-3xl mx-auto px-5 sm:px-8">

        {{-- Phase 10 Information Card --}}
        <div class="bg-white border border-line p-6 sm:p-10 space-y-8 shadow-sm">

            {{-- Notice Header --}}
            <div class="flex items-start gap-4 p-5 bg-surface border border-line">
                <div class="w-12 h-12 bg-brand/10 border border-brand/20 flex items-center justify-center text-brand shrink-0">
                    <i data-lucide="credit-card" class="w-6 h-6"></i>
                </div>
                <div class="space-y-1">
                    <span class="text-xs font-bold uppercase tracking-widest text-brand block">Pengumuman Sistem</span>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-dark tracking-tight">
                        Tahap Pembayaran Akan Diproses Pada Phase 10
                    </h1>
                    <p class="text-xs sm:text-sm text-mid leading-relaxed">
                        Fitur pembayaran tiket wisata online (metode transfer bank, gateway pembayaran, dan verifikasi otomatis) sedang disiapkan dan akan diimplementasikan secara terintegrasi pada <strong>Phase 10</strong>.
                    </p>
                </div>
            </div>

            {{-- Status Pesanan Anda Saat Ini --}}
            <div class="space-y-4">
                <h2 class="text-xs font-bold uppercase tracking-widest text-dark border-b border-line pb-3">
                    Status Data Checkout Anda
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-4 border border-line bg-white">
                        <span class="text-[11px] font-bold text-mid uppercase tracking-wider block mb-1">Nomor Pesanan</span>
                        <span class="font-extrabold text-dark font-mono text-base">{{ $order->order_code }}</span>
                    </div>

                    <div class="p-4 border border-line bg-white">
                        <span class="text-[11px] font-bold text-mid uppercase tracking-wider block mb-1">Total Tagihan</span>
                        <span class="font-extrabold text-brand font-mono text-base">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="p-4 border border-line bg-white">
                        <span class="text-[11px] font-bold text-mid uppercase tracking-wider block mb-1">Destinasi</span>
                        <span class="font-bold text-dark">{{ $order->destination?->name }}</span>
                    </div>

                    <div class="p-4 border border-line bg-white">
                        <span class="text-[11px] font-bold text-mid uppercase tracking-wider block mb-1">Status Saat Ini</span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-bold uppercase tracking-wider {{ $order->status_color }}">
                            {{ $order->status_label }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Security / Readiness Notice --}}
            <div class="p-4 border-l-2 border-brand bg-surface text-xs text-mid space-y-1">
                <strong class="text-dark font-bold block">Data Tersimpan Aman:</strong>
                <p class="leading-relaxed">
                    Seluruh data checkout pesanan Anda telah tersimpan dengan aman pada database sistem Jakarta Wisata. Anda dapat memeriksa kembali detail pesanan ini kapan saja melalui menu <strong>Pesanan Saya</strong>.
                </p>
            </div>

            {{-- Navigation Action Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-line">
                <a href="{{ route('orders.index') }}" class="btn-primary w-full sm:w-auto justify-center">
                    <i data-lucide="list" class="w-4 h-4"></i>
                    Lihat Riwayat Pesanan Saya
                </a>

                <a href="{{ route('destinations.index') }}" class="btn-secondary w-full sm:w-auto justify-center">
                    <i data-lucide="compass" class="w-4 h-4"></i>
                    Jelajahi Wisata Lain
                </a>
            </div>

        </div>

    </div>
</section>

@endsection
