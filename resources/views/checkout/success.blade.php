@extends('layouts.public')

@section('title', 'Checkout Berhasil — ' . $order->order_code . ' — Jakarta Wisata')

@section('content')

{{-- Breadcrumb --}}
<div class="border-b border-line py-3.5 bg-surface print:hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between text-xs text-mid">
        <nav class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-dark transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('orders.index') }}" class="hover:text-dark transition">Pesanan Saya</a>
            <span>/</span>
            <span class="text-dark font-semibold">Checkout Berhasil</span>
        </nav>
        <a href="{{ route('orders.index') }}" class="hidden sm:flex items-center gap-1.5 font-semibold hover:text-dark transition">
            <i data-lucide="list" class="w-3.5 h-3.5"></i> Riwayat Pesanan
        </a>
    </div>
</div>

<section class="py-12 lg:py-16 bg-surface min-h-[calc(100vh-200px)]">
    <div class="max-w-3xl mx-auto px-5 sm:px-8">

        {{-- Success Banner --}}
        <div class="bg-emerald-50 border border-emerald-200 p-6 sm:p-8 text-center space-y-3 mb-6">
            <div class="w-14 h-14 bg-emerald-600 text-white rounded-full flex items-center justify-center mx-auto shadow-sm">
                <i data-lucide="check" class="w-8 h-8 stroke-[3]"></i>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-emerald-950 tracking-tight">Checkout Berhasil!</h1>
            <p class="text-sm text-emerald-800 max-w-lg mx-auto leading-relaxed">
                Pesanan tiket Anda telah berhasil dikonfirmasi dan status saat ini siap untuk tahap pembayaran.
            </p>
        </div>

        {{-- Summary Card --}}
        <div class="bg-white border border-line p-6 sm:p-10 space-y-8 shadow-sm">

            {{-- Order Identifier --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-line pb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Bukti Konfirmasi Checkout</span>
                    <span class="text-2xl font-extrabold text-dark tracking-tight font-mono">{{ $order->order_code }}</span>
                    @if($order->checked_out_at)
                        <span class="text-xs text-mid mt-1 block">Waktu Checkout: {{ $order->checked_out_at->format('d M Y, H:i') }} WIB</span>
                    @endif
                </div>
                <div class="self-start sm:self-center">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 border text-xs font-bold tracking-wide uppercase {{ $order->status_color }}">
                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                        {{ $order->status_label }}
                    </span>
                </div>
            </div>

            {{-- Destinasi & Pembeli --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                <div class="p-4 bg-surface border border-line space-y-1">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-mid block">Destinasi Wisata</span>
                    <h3 class="font-bold text-dark text-base">{{ $order->destination?->name }}</h3>
                    <p class="text-xs text-mid">{{ $order->destination?->address }}</p>
                </div>

                <div class="p-4 bg-surface border border-line space-y-1">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-mid block">Data Pemesan</span>
                    <h3 class="font-bold text-dark text-base">{{ $order->customer_name }}</h3>
                    <p class="text-xs text-mid">{{ $order->customer_phone }}</p>
                    <p class="text-xs text-brand font-semibold pt-1">
                        Kunjungan: {{ \Carbon\Carbon::parse($order->visit_date)->isoFormat('dddd, D MMMM Y') }}
                    </p>
                </div>
            </div>

            {{-- Table Breakdown --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-widest text-dark mb-3">Ringkasan Pembayaran</h3>
                <div class="border border-line overflow-hidden">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-surface text-mid font-bold uppercase text-[11px] border-b border-line">
                            <tr>
                                <th class="p-3 sm:px-4">Jenis Tiket</th>
                                <th class="p-3 sm:px-4 text-center">Jumlah</th>
                                <th class="p-3 sm:px-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach($order->orderDetails as $detail)
                                <tr>
                                    <td class="p-3 sm:px-4 font-bold text-dark capitalize">
                                        Tiket {{ $detail->ticket?->ticket_type }}
                                    </td>
                                    <td class="p-3 sm:px-4 text-center font-bold text-dark">
                                        {{ $detail->quantity }}
                                    </td>
                                    <td class="p-3 sm:px-4 text-right font-bold text-dark font-mono">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-surface border-t-2 border-line">
                            <tr>
                                <td colspan="2" class="p-4 text-right font-bold text-dark uppercase text-xs">Total yang Harus Dibayar:</td>
                                <td class="p-4 text-right text-xl font-extrabold text-brand font-mono">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Next Step Callout --}}
            <div class="p-5 bg-brand-light border border-brand/20 space-y-2">
                <div class="flex items-center gap-2 text-dark font-extrabold text-sm">
                    <i data-lucide="arrow-right-circle" class="w-5 h-5 text-brand shrink-0"></i>
                    <span>Langkah Selanjutnya: Pembayaran</span>
                </div>
                <p class="text-xs text-mid leading-relaxed">
                    Pesanan Anda telah selesai di-checkout. Klik tombol di bawah untuk melanjutkan ke tahap pembayaran tiket resmi Jakarta Wisata.
                </p>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-line print:hidden">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <button type="button" onclick="window.print()" class="btn-secondary w-full sm:w-auto justify-center">
                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak Bukti
                    </button>
                    <a href="{{ route('orders.index') }}" class="btn-secondary w-full sm:w-auto justify-center">
                        <i data-lucide="list" class="w-4 h-4"></i> Riwayat Pesanan
                    </a>
                </div>

                <a href="{{ route('payment.show', $order->id) }}"
                   id="btn-go-to-payment"
                   class="btn-primary w-full sm:w-auto px-7 py-3 justify-center text-sm font-bold">
                    <span>Lanjutkan ke Pembayaran</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

        </div>

    </div>
</section>

@endsection
