@extends('layouts.public')

@section('title', 'Riwayat Pesanan Saya — Jakarta Wisata')

@section('content')

{{-- Breadcrumb --}}
<div class="border-b border-line py-3.5 bg-surface">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between text-xs text-mid">
        <nav class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-dark transition">Beranda</a>
            <span>/</span>
            <span class="text-dark font-semibold">Riwayat Pesanan</span>
        </nav>
        <a href="{{ route('destinations.index') }}" class="hidden sm:flex items-center gap-1.5 font-semibold hover:text-dark transition">
            <i data-lucide="compass" class="w-3.5 h-3.5"></i> Jelajahi Destinasi
        </a>
    </div>
</div>

<section class="py-12 lg:py-16 bg-surface min-h-[calc(100vh-200px)]">
    <div class="max-w-6xl mx-auto px-5 sm:px-8">

        {{-- Section Title --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Akun Saya</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-dark tracking-tight">Riwayat Pemesanan Tiket</h1>
                <p class="text-sm text-mid mt-1">Daftar semua pesanan tiket wisata yang pernah Anda lakukan.</p>
            </div>
            <a href="{{ route('destinations.index') }}" class="btn-primary self-start sm:self-auto">
                <i data-lucide="plus" class="w-4 h-4"></i> Pesan Tiket Baru
            </a>
        </div>

        {{-- Filter Status --}}
        <form method="GET" action="{{ route('orders.index') }}" class="mb-6">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold text-mid uppercase tracking-wider">Filter:</span>
                @foreach([
                    '' => 'Semua',
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'checked_out' => 'Checkout',
                    'paid' => 'Lunas',
                    'rejected' => 'Ditolak',
                ] as $val => $label)
                    <a href="{{ route('orders.index', $val ? ['status' => $val] : []) }}"
                       class="px-3 py-1.5 border text-xs font-bold tracking-wide uppercase transition
                           {{ request('status', '') === $val
                               ? 'bg-dark text-white border-dark'
                               : 'bg-white text-mid border-line hover:border-dark hover:text-dark' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </form>

        @if($orders->isNotEmpty())
            <div class="bg-white border border-line overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-surface text-mid font-bold uppercase text-[11px] border-b border-line">
                            <tr>
                                <th class="p-4">Kode Pesanan</th>
                                <th class="p-4">Destinasi</th>
                                <th class="p-4">Tanggal Kunjungan</th>
                                <th class="p-4 text-center">Jumlah Tiket</th>
                                <th class="p-4 text-right">Total Harga</th>
                                <th class="p-4 text-center">Status Pesanan</th>
                                <th class="p-4 text-center">Status Bayar</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach($orders as $order)
                                <tr class="hover:bg-surface/50 transition">
                                    <td class="p-4 font-bold text-dark whitespace-nowrap">
                                        <a href="{{ route('orders.show', $order->id) }}" class="hover:text-brand transition">
                                            {{ $order->order_code }}
                                        </a>
                                        <span class="block text-[11px] text-mid font-normal">
                                            {{ $order->created_at->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="p-4 font-semibold text-dark">
                                        {{ $order->destination?->name ?? 'Destinasi Terhapus' }}
                                    </td>
                                    <td class="p-4 text-mid whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($order->visit_date)->format('d M Y') }}
                                    </td>
                                    <td class="p-4 text-center font-bold text-dark">
                                        {{ $order->orderDetails->sum('quantity') }}
                                    </td>
                                    <td class="p-4 text-right font-extrabold text-dark whitespace-nowrap">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="p-4 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 border text-[11px] font-bold tracking-wide uppercase {{ $order->status_color }}">
                                            {{ $order->status_label }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-center whitespace-nowrap">
                                        @if($order->payment)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 border text-[11px] font-bold tracking-wide uppercase {{ $order->payment->status_color }}">
                                                {{ $order->payment->status_label }}
                                            </span>
                                        @else
                                            <span class="text-[11px] text-mid">—</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            @if($order->status === 'paid')
                                                <a href="{{ route('eticket.show', $order->id) }}" class="btn-primary px-3 py-1.5 text-xs bg-emerald-600 hover:bg-emerald-700 text-white font-bold">
                                                    <i data-lucide="qr-code" class="w-3.5 h-3.5"></i> E-Tiket
                                                </a>
                                            @elseif($order->status === 'approved')
                                                <a href="{{ route('checkout.show', $order->id) }}" class="btn-primary px-3 py-1.5 text-xs bg-blue-600 hover:bg-blue-700 text-white font-bold">
                                                    Checkout <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                                </a>
                                            @elseif($order->status === 'checked_out')
                                                <a href="{{ route('payment.show', $order->id) }}" class="btn-primary px-3 py-1.5 text-xs bg-indigo-600 hover:bg-indigo-700 text-white font-bold">
                                                    Bayar <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('orders.show', $order->id) }}" class="btn-secondary px-3 py-1.5 text-xs">
                                                Detail <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($orders->hasPages())
                    <div class="p-4 border-t border-line bg-surface">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        @else
            <div class="bg-white border border-line p-12 text-center space-y-4">
                <div class="w-12 h-12 bg-surface border border-line flex items-center justify-center mx-auto text-mid">
                    <i data-lucide="ticket" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-dark">Belum Ada Pesanan</h3>
                    <p class="text-xs text-mid max-w-sm mx-auto mt-1">Anda belum pernah memesan tiket wisata Jakarta. Temukan berbagai destinasi menarik dan pesan sekarang.</p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('destinations.index') }}" class="btn-primary">
                        <i data-lucide="compass" class="w-4 h-4"></i> Jelajahi Destinasi Wisata
                    </a>
                </div>
            </div>
        @endif

    </div>
</section>

@endsection
