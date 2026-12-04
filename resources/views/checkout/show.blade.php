@extends('layouts.public')

@section('title', 'Checkout Pesanan ' . $order->order_code . ' — Jakarta Wisata')

@section('content')

{{-- Breadcrumb --}}
<div class="border-b border-line py-3.5 bg-surface">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between text-xs text-mid">
        <nav class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-dark transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('orders.index') }}" class="hover:text-dark transition">Pesanan Saya</a>
            <span>/</span>
            <a href="{{ route('orders.show', $order->id) }}" class="hover:text-dark transition">{{ $order->order_code }}</a>
            <span>/</span>
            <span class="text-dark font-semibold">Checkout</span>
        </nav>
        <a href="{{ route('orders.show', $order->id) }}" class="hidden sm:flex items-center gap-1.5 font-semibold hover:text-dark transition">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Detail Pesanan
        </a>
    </div>
</div>

<section class="py-12 lg:py-16 bg-surface min-h-[calc(100vh-200px)]">
    <div class="max-w-4xl mx-auto px-5 sm:px-8">

        {{-- Header Title --}}
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-bold uppercase tracking-widest text-brand">Tahap 2 &bull; Konfirmasi Checkout</span>
                <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200">
                    Disetujui Admin
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-dark tracking-tight">Checkout Tiket Wisata</h1>
            <p class="text-sm text-mid mt-1">Periksa kembali rincian pesanan Anda sebelum mengonfirmasi checkout dan melanjutkan ke pembayaran.</p>
        </div>

        {{-- Flash Messages --}}
        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-sm flex items-start gap-3">
                <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 shrink-0 mt-0.5"></i>
                <div>
                    <strong class="font-bold">Perhatian:</strong>
                    <p class="text-xs text-red-600 mt-0.5">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="space-y-6">

            {{-- 1. Destinasi & Order Identification Card --}}
            <div class="bg-white border border-line p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row gap-6 items-start">
                    {{-- Foto Destinasi --}}
                    <div class="w-full sm:w-48 h-36 bg-surface border border-line overflow-hidden shrink-0">
                        @if($order->destination)
                            <img src="{{ $order->destination->image_url }}"
                                 alt="{{ $order->destination->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-mid text-xs">
                                Foto Tidak Tersedia
                            </div>
                        @endif
                    </div>

                    {{-- Informasi Utama --}}
                    <div class="flex-1 min-w-0 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
                            <div>
                                <span class="text-[11px] font-bold text-mid uppercase tracking-wider block">Nomor Pesanan</span>
                                <span class="text-lg font-extrabold text-dark font-mono">{{ $order->order_code }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[11px] font-bold text-mid uppercase tracking-wider block">Waktu Pemesanan</span>
                                <span class="text-xs font-semibold text-dark">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                        </div>

                        <div>
                            <span class="text-[11px] font-bold text-brand uppercase tracking-wider">
                                {{ $order->destination?->category?->name ?? 'Destinasi Wisata' }}
                            </span>
                            <h2 class="text-xl font-extrabold text-dark tracking-tight mt-0.5">
                                {{ $order->destination?->name ?? 'Objek Wisata' }}
                            </h2>
                            <p class="text-xs text-mid mt-1 flex items-start gap-1">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0 text-brand mt-0.5"></i>
                                <span>{{ $order->destination?->address ?? 'DKI Jakarta' }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. Data Pembeli & Jadwal Kunjungan --}}
            <div class="bg-white border border-line p-6 sm:p-8">
                <h3 class="text-xs font-bold uppercase tracking-widest text-dark border-b border-line pb-3 mb-4">
                    Data Pembeli &amp; Jadwal
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-sm">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-1">Nama Pembeli</span>
                        <p class="font-bold text-dark text-base">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-1">Nomor Telepon / WhatsApp</span>
                        <p class="font-bold text-dark text-base">{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-1">Tanggal Kunjungan</span>
                        <p class="font-bold text-brand text-base">
                            {{ \Carbon\Carbon::parse($order->visit_date)->isoFormat('dddd, D MMMM Y') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- 3. Rincian Tiket & Biaya --}}
            <div class="bg-white border border-line p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between border-b border-line pb-3">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-dark">
                        Rincian Tiket yang Di-checkout
                    </h3>
                    <span class="text-xs text-mid font-medium">
                        {{ $order->orderDetails->sum('quantity') }} tiket total
                    </span>
                </div>

                <div class="border border-line overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm min-w-[440px]">
                        <thead class="bg-surface text-mid font-bold uppercase text-[11px] border-b border-line">
                            <tr>
                                <th class="p-3.5 sm:px-4">Jenis Tiket</th>
                                <th class="p-3.5 sm:px-4 text-center">Harga Satuan</th>
                                <th class="p-3.5 sm:px-4 text-center">Jumlah</th>
                                <th class="p-3.5 sm:px-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach($order->orderDetails as $detail)
                                <tr class="hover:bg-surface/50 transition">
                                    <td class="p-3.5 sm:px-4 font-bold text-dark capitalize">
                                        Tiket {{ $detail->ticket?->ticket_type ?? 'Wisata' }}
                                    </td>
                                    <td class="p-3.5 sm:px-4 text-center text-mid font-mono">
                                        Rp {{ number_format($detail->price, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3.5 sm:px-4 text-center font-extrabold text-dark">
                                        {{ $detail->quantity }}
                                    </td>
                                    <td class="p-3.5 sm:px-4 text-right font-bold text-dark font-mono">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-surface border-t-2 border-line">
                            <tr>
                                <td colspan="3" class="p-4 text-right font-bold text-dark uppercase text-xs">
                                    Total Pembayaran:
                                </td>
                                <td class="p-4 text-right text-xl sm:text-2xl font-extrabold text-brand font-mono">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="bg-surface border border-line p-4 text-xs text-mid space-y-1">
                    <div class="flex items-center gap-1.5 font-bold text-dark">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                        <span>Jaminan Tiket Resmi Terverifikasi</span>
                    </div>
                    <p class="leading-relaxed">
                        Pesanan ini telah diverifikasi dan disetujui oleh pengelola Jakarta Wisata. Setelah menekan tombol Konfirmasi Checkout, data pesanan akan dikunci dan siap untuk proses pembayaran.
                    </p>
                </div>
            </div>

            {{-- 4. Tombol Aksi Konfirmasi Checkout --}}
            <div class="bg-white border border-line p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="{{ route('orders.show', $order->id) }}" class="btn-secondary w-full sm:w-auto justify-center">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali
                </a>

                <form method="POST" action="{{ route('checkout.process', $order->id) }}" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit"
                            id="btn-confirm-checkout"
                            class="btn-primary w-full sm:w-auto px-8 py-3.5 justify-center text-sm font-bold shadow-sm hover:opacity-95 transition">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                        Konfirmasi Checkout Sekarang
                    </button>
                </form>
            </div>

        </div>

    </div>
</section>

@endsection
