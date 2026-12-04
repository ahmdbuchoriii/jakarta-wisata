@extends('layouts.public')

@section('title', 'E-Tiket — ' . $order->order_code . ' — Jakarta Wisata')

@push('styles')
<style>
@media print {
    .no-print { display: none !important; }
    body { background: white !important; }
    .print-full { box-shadow: none !important; border: 1px solid #ccc !important; }
}
</style>
@endpush

@section('content')

{{-- Breadcrumb --}}
<div class="border-b border-line py-3.5 bg-surface no-print">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between text-xs text-mid">
        <nav class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-dark transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('orders.index') }}" class="hover:text-dark transition">Pesanan Saya</a>
            <span>/</span>
            <a href="{{ route('orders.show', $order->id) }}" class="hover:text-dark transition">{{ $order->order_code }}</a>
            <span>/</span>
            <span class="text-dark font-semibold">E-Tiket</span>
        </nav>
        <div class="hidden sm:flex items-center gap-3">
            <button onclick="window.print()"
                    class="flex items-center gap-1.5 text-xs font-semibold text-mid hover:text-dark transition">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak
            </button>
            <a href="{{ route('orders.show', $order->id) }}" class="flex items-center gap-1.5 font-semibold hover:text-dark transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Detail Pesanan
            </a>
        </div>
    </div>
</div>

<section class="py-10 lg:py-14 bg-surface min-h-[calc(100vh-200px)]">
    <div class="max-w-3xl mx-auto px-5 sm:px-8">

        {{-- Header Card --}}
        <div class="bg-dark text-white px-6 py-5 flex items-center justify-between print-full">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-brand mb-1">E-Tiket Resmi</p>
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">Jakarta<span class="text-brand">Wisata</span></h1>
            </div>
            <div class="text-right">
                <p class="text-[11px] text-white/50 uppercase tracking-widest mb-1">Kode Booking</p>
                <p class="font-mono font-extrabold text-brand text-lg">{{ $order->order_code }}</p>
            </div>
        </div>

        {{-- Destination + Info --}}
        <div class="bg-white border border-line border-t-0 shadow-sm print-full">
            <div class="p-6 sm:p-8 border-b border-line">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-widest text-mid mb-1">Destinasi Wisata</p>
                        <h2 class="text-xl font-extrabold text-dark leading-tight">{{ $order->destination?->name }}</h2>
                        <p class="text-xs text-mid mt-1 flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3 h-3 shrink-0"></i>
                            {{ $order->destination?->address }}
                        </p>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-widest text-mid mb-0.5">Tanggal Kunjungan</p>
                            <p class="text-base font-extrabold text-dark">
                                {{ \Carbon\Carbon::parse($order->visit_date)->isoFormat('dddd, D MMMM Y') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-widest text-mid mb-0.5">Nama Pemesan</p>
                            <p class="text-sm font-bold text-dark">{{ $order->customer_name }}</p>
                            <p class="text-xs text-mid">{{ $order->customer_phone }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tickets + QR Codes --}}
            <div class="divide-y divide-line">
                @foreach($order->orderDetails as $detail)
                    @foreach($detail->eTickets as $eticket)
                        <div class="p-6 sm:p-8 flex flex-col sm:flex-row items-start gap-6">
                            {{-- Left: ticket info --}}
                            <div class="flex-1 space-y-3">
                                <div>
                                    <span class="inline-flex items-center px-2.5 py-1 border text-[11px] font-bold {{ $eticket->status_color }}">
                                        {{ $eticket->status_label }}
                                    </span>
                                </div>

                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-widest text-mid mb-0.5">Jenis Tiket</p>
                                    <p class="text-base font-extrabold text-dark capitalize">
                                        Tiket {{ $detail->ticket?->ticket_type }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-widest text-mid mb-0.5">Jumlah</p>
                                    <p class="text-sm font-bold text-dark">{{ $detail->quantity }} tiket</p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-widest text-mid mb-0.5">Kode Tiket</p>
                                    <p class="font-mono font-extrabold text-dark text-sm tracking-widest bg-surface border border-line px-3 py-2 inline-block">
                                        {{ $eticket->ticket_code }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-widest text-mid mb-0.5">Harga</p>
                                    <p class="text-sm font-bold text-dark font-mono">
                                        Rp {{ number_format($detail->price, 0, ',', '.') }} × {{ $detail->quantity }} =
                                        <span class="text-brand">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                    </p>
                                </div>
                            </div>

                            {{-- Right: QR Code --}}
                            <div class="shrink-0 text-center">
                                <div class="border border-line bg-white p-3 inline-block">
                                    {!! QrCode::size(140)->generate($eticket->ticket_code) !!}
                                </div>
                                <p class="text-[10px] text-mid mt-1.5 max-w-[140px] leading-relaxed">
                                    Tunjukkan QR Code ini di loket masuk destinasi wisata
                                </p>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>

            {{-- Footer Summary --}}
            <div class="p-6 sm:p-8 bg-surface border-t-2 border-line flex items-center justify-between flex-wrap gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-mid mb-1">Total Pembayaran</p>
                    <p class="text-2xl font-extrabold text-dark font-mono">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </p>
                    @if($order->payment?->verified_at)
                        <p class="text-[11px] text-mid mt-0.5">
                            Disetujui: {{ $order->payment->verified_at->format('d M Y, H:i') }} WIB
                        </p>
                    @endif
                </div>
                <div class="flex items-center gap-2 no-print">
                    <button onclick="window.print()" class="btn-secondary text-sm">
                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak E-Tiket
                    </button>
                    <a href="{{ route('orders.show', $order->id) }}" class="btn-primary text-sm">
                        <i data-lucide="list" class="w-4 h-4"></i> Detail Pesanan
                    </a>
                </div>
            </div>

            {{-- Legal Footer --}}
            <div class="px-6 py-4 border-t border-line text-center">
                <p class="text-[11px] text-mid">
                    E-Tiket ini sah sebagai bukti pembayaran resmi Jakarta Wisata.
                    Simpan baik-baik dan tunjukkan saat memasuki destinasi wisata.
                </p>
            </div>
        </div>

    </div>
</section>

@endsection
