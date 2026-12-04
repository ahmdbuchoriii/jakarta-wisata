@extends('layouts.public')

@section('title', 'Detail Pesanan ' . $order->order_code . ' — Jakarta Wisata')

@section('content')

{{-- Breadcrumb --}}
<div class="border-b border-line py-3.5 bg-surface print:hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between text-xs text-mid">
        <nav class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-dark transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('orders.index') }}" class="hover:text-dark transition">Pesanan Saya</a>
            <span>/</span>
            <span class="text-dark font-semibold">{{ $order->order_code }}</span>
        </nav>
        <a href="{{ route('orders.index') }}" class="hidden sm:flex items-center gap-1.5 font-semibold hover:text-dark transition">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Riwayat Pesanan
        </a>
    </div>
</div>

<section class="py-12 lg:py-16 bg-surface min-h-[calc(100vh-200px)]">
    <div class="max-w-3xl mx-auto px-5 sm:px-8">

        {{-- Flash Success Message --}}
        @if (session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <div>
                    <strong class="font-bold">Pemesanan Berhasil!</strong>
                    <p class="text-xs text-emerald-700 mt-0.5">{{ session('success') }} Simpan kode pesanan Anda di bawah ini.</p>
                </div>
            </div>
        @endif

        {{-- Invoice / Receipt Card --}}
        <div class="bg-white border border-line p-6 sm:p-10 space-y-8 shadow-sm">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-line pb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Bukti Reservasi Tiket</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-dark tracking-tight">{{ $order->order_code }}</h1>
                    <p class="text-xs text-mid mt-1">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                </div>
                <div class="self-start sm:self-center">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 border text-xs font-bold tracking-wide uppercase {{ $order->status_color }}">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        {{ $order->status_label }}
                    </span>
                </div>
            </div>

            {{-- Destinasi Info --}}
            @if($order->destination)
                <div class="p-4 bg-surface border border-line flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                    <div class="w-full sm:w-28 h-20 bg-white border border-line overflow-hidden shrink-0">
                        <img src="{{ $order->destination->image_url }}" alt="{{ $order->destination->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="text-[11px] font-bold text-brand uppercase">{{ $order->destination->category?->name ?? 'Destinasi' }}</span>
                        <h2 class="text-base font-extrabold text-dark tracking-tight mt-0.5">{{ $order->destination->name }}</h2>
                        <p class="text-xs text-mid mt-0.5 flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0 text-mid"></i>
                            {{ $order->destination->address }}
                        </p>
                    </div>
                </div>
            @endif

            {{-- Data Pemesan & Tanggal --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 py-4 border-y border-line text-sm">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-1">Nama Pemesan</span>
                    <p class="font-bold text-dark">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-1">No. Kontak / WA</span>
                    <p class="font-bold text-dark">{{ $order->customer_phone }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-1">Tanggal Kunjungan</span>
                    <p class="font-bold text-brand">{{ \Carbon\Carbon::parse($order->visit_date)->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
            </div>

            {{-- Rincian Tiket --}}
            <div>
                <h2 class="text-xs font-bold uppercase tracking-widest text-dark mb-4">Rincian Tiket Dipesan</h2>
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
                                <tr>
                                    <td class="p-3.5 sm:px-4 font-bold text-dark capitalize">
                                        Tiket {{ $detail->ticket?->ticket_type ?? 'Wisata' }}
                                    </td>
                                    <td class="p-3.5 sm:px-4 text-center text-mid">
                                        Rp {{ number_format($detail->price, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3.5 sm:px-4 text-center font-bold text-dark">
                                        {{ $detail->quantity }}
                                    </td>
                                    <td class="p-3.5 sm:px-4 text-right font-bold text-dark">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-surface border-t-2 border-line">
                            <tr>
                                <td colspan="3" class="p-4 text-right font-bold text-dark uppercase text-xs">Total Pembayaran:</td>
                                <td class="p-4 text-right text-lg sm:text-xl font-extrabold text-brand">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Petunjuk Pembayaran / Konfirmasi --}}
            <div class="bg-surface border border-line p-4 sm:p-5 text-xs text-mid space-y-2">
                <div class="flex items-center gap-2 font-bold text-dark">
                    <i data-lucide="info" class="w-4 h-4 text-brand"></i>
                    Informasi Penting
                </div>
                <p class="leading-relaxed">
                    1. Tunjukkan kode pesanan <strong>{{ $order->order_code }}</strong> kepada petugas loket saat berkunjung pada tanggal yang telah ditentukan.<br>
                    2. Status tiket saat ini adalah <strong>{{ $order->status_label }}</strong>.<br>
                    3. Tiket yang sudah dipesan tidak dapat dibatalkan atau ditukar ke hari lain.
                </p>
            </div>

            {{-- Status Action Callout --}}
            @if($order->status === 'approved')
                <div class="p-5 bg-blue-50 border border-blue-200 text-blue-900 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 font-bold text-blue-950 text-sm">
                            <i data-lucide="check-circle" class="w-5 h-5 text-blue-600 shrink-0"></i>
                            <span>Pesanan Telah Disetujui Administrator</span>
                        </div>
                        <p class="text-xs text-blue-800">
                            Pesanan Anda telah diverifikasi oleh admin. Silakan lanjutkan ke tahap checkout untuk mengonfirmasi pesanan Anda.
                        </p>
                    </div>
                    <a href="{{ route('checkout.show', $order->id) }}" class="btn-primary shrink-0 w-full sm:w-auto justify-center bg-blue-600 hover:bg-blue-700">
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i> Lanjut ke Checkout
                    </a>
                </div>
            @elseif($order->status === 'checked_out')
                <div class="p-5 bg-indigo-50 border border-indigo-200 text-indigo-900 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 font-bold text-indigo-950 text-sm">
                            <i data-lucide="check-circle-2" class="w-5 h-5 text-indigo-600 shrink-0"></i>
                            <span>Pesanan Telah Berhasil Di-checkout</span>
                        </div>
                        <p class="text-xs text-indigo-800">
                            Checkout telah selesai{{ $order->checked_out_at ? ' pada ' . $order->checked_out_at->format('d M Y, H:i') . ' WIB' : '' }}. Silakan lanjutkan ke tahap pembayaran.
                        </p>
                    </div>
                    <a href="{{ route('payment.show', $order->id) }}" class="btn-primary shrink-0 w-full sm:w-auto justify-center bg-indigo-600 hover:bg-indigo-700">
                        <i data-lucide="credit-card" class="w-4 h-4"></i> Lanjut ke Pembayaran
                    </a>
                </div>
            @elseif($order->status === 'paid')
                <div class="p-5 bg-emerald-50 border border-emerald-200 text-emerald-900 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 font-bold text-emerald-950 text-sm">
                            <i data-lucide="badge-check" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                            <span>Pembayaran Lunas — E-Tiket Tersedia</span>
                        </div>
                        <p class="text-xs text-emerald-800">
                            Pembayaran Anda telah diverifikasi oleh admin. E-tiket sudah siap digunakan saat kunjungan.
                        </p>
                    </div>
                    <a href="{{ route('eticket.show', $order->id) }}" class="btn-primary shrink-0 w-full sm:w-auto justify-center">
                        <i data-lucide="qr-code" class="w-4 h-4"></i> Lihat E-Tiket
                    </a>
                </div>
            @elseif($order->status === 'rejected')
                <div class="p-4 bg-red-50 border border-red-200 text-red-900 text-xs flex items-center gap-3">
                    <i data-lucide="x-circle" class="w-5 h-5 text-red-600 shrink-0"></i>
                    <p>
                        <strong>Pesanan Ditolak:</strong> Pesanan ini telah ditolak oleh administrator. Silakan hubungi kami jika ada pertanyaan.
                    </p>
                </div>
            @elseif($order->status === 'pending')
                <div class="p-4 bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center gap-3">
                    <i data-lucide="clock" class="w-5 h-5 text-amber-600 shrink-0"></i>
                    <p>
                        <strong>Menunggu Persetujuan:</strong> Pesanan Anda sedang ditinjau oleh Administrator Jakarta Wisata. Tombol checkout akan aktif setelah pesanan disetujui.
                    </p>
                </div>
            @endif

            {{-- Payment Status Info (if payment exists) --}}
            @if($order->payment && $order->status === 'checked_out')
                @if($order->payment->payment_status === 'rejected')
                    <div class="p-4 bg-red-50 border border-red-200 text-red-900 text-xs flex items-start gap-3">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-red-600 shrink-0 mt-0.5"></i>
                        <div>
                            <p class="font-bold text-sm mb-1">Bukti Pembayaran Ditolak</p>
                            @if($order->payment->rejection_note)
                                <p class="text-red-800 mb-2"><strong>Alasan:</strong> {{ $order->payment->rejection_note }}</p>
                            @endif
                            <a href="{{ route('payment.show', $order->id) }}" class="inline-flex items-center gap-1.5 font-bold text-red-700 hover:text-red-900 underline">
                                <i data-lucide="upload" class="w-3.5 h-3.5"></i> Upload Ulang Bukti Pembayaran
                            </a>
                        </div>
                    </div>
                @elseif($order->payment->payment_status === 'pending')
                    <div class="p-4 bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center gap-3">
                        <i data-lucide="clock" class="w-5 h-5 text-amber-600 shrink-0"></i>
                        <p><strong>Menunggu Verifikasi Pembayaran:</strong> Bukti transfer Anda sedang ditinjau oleh admin.</p>
                    </div>
                @endif
            @endif

            {{-- Action Buttons --}}
            <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-line print:hidden">
                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.print()" class="btn-secondary">
                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak Bukti
                    </button>
                    <a href="{{ route('orders.index') }}" class="btn-secondary">
                        <i data-lucide="list" class="w-4 h-4"></i> Semua Pesanan
                    </a>
                </div>
                <a href="{{ route('destinations.index') }}" class="btn-primary">
                    <i data-lucide="compass" class="w-4 h-4"></i> Jelajahi Wisata Lain
                </a>
            </div>

        </div>

    </div>
</section>

@endsection
