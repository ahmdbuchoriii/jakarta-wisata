@extends('layouts.public')

@section('title', 'Pesan Tiket — ' . $destination->name)

@section('content')

{{-- Breadcrumb --}}
<div class="border-b border-line py-3.5 bg-surface">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between text-xs text-mid">
        <nav class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-dark transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('destinations.index') }}" class="hover:text-dark transition">Destinasi</a>
            <span>/</span>
            <a href="{{ route('destinations.show', $destination->slug) }}" class="hover:text-dark transition truncate max-w-[160px]">{{ $destination->name }}</a>
            <span>/</span>
            <span class="text-dark font-semibold">Form Pemesanan</span>
        </nav>
        <a href="{{ route('destinations.show', $destination->slug) }}" class="hidden sm:flex items-center gap-1.5 font-semibold hover:text-dark transition">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Wisata
        </a>
    </div>
</div>

<section class="py-12 lg:py-16 bg-surface min-h-[calc(100vh-200px)]">
    <div class="max-w-4xl mx-auto px-5 sm:px-8">

        {{-- Section Title --}}
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Reservasi Tiket</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-dark tracking-tight">Formulir Pemesanan Tiket</h1>
            <p class="text-sm text-mid mt-1">Lengkapi data kunjungan dan pilih jumlah tiket yang ingin dipesan.</p>
        </div>

        {{-- Error Alerts --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-sm">
                <div class="font-bold flex items-center gap-2 mb-1">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i> Terdapat kesalahan pada formulir:
                </div>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('orders.store', $destination->slug) }}" method="POST" id="order-form">
            @csrf

            <div class="space-y-6">

                {{-- Destination Brief Card --}}
                <div class="bg-white border border-line p-5 sm:p-6 flex flex-col sm:flex-row gap-5 items-start sm:items-center">
                    <div class="w-full sm:w-32 h-24 overflow-hidden shrink-0 bg-surface border border-line">
                        <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="text-[11px] font-bold text-brand uppercase tracking-wider">{{ $destination->category?->name ?? 'Wisata' }}</span>
                        <h2 class="text-lg font-extrabold text-dark tracking-tight mt-0.5">{{ $destination->name }}</h2>
                        <p class="text-xs text-mid mt-1 line-clamp-1 flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0 text-mid"></i>
                            {{ $destination->address }}
                        </p>
                    </div>
                </div>

                {{-- Data Pemesan --}}
                <div class="bg-white border border-line p-6 sm:p-8 space-y-5">
                    <div class="border-b border-line pb-4">
                        <h2 class="text-base font-extrabold text-dark">1. Data Pemesan & Tanggal Kunjungan</h2>
                        <p class="text-xs text-mid mt-0.5">Informasi kontak pemesan tiket resmi.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Nama Lengkap --}}
                        <div>
                            <label for="customer_name" class="block text-xs font-bold text-dark uppercase tracking-wider mb-2">
                                Nama Lengkap Pemesan <span class="text-brand">*</span>
                            </label>
                            <input type="text"
                                   id="customer_name"
                                   name="customer_name"
                                   value="{{ old('customer_name', auth()->user()->name) }}"
                                   required
                                   placeholder="Contoh: Budi Santoso"
                                   class="w-full border border-line bg-white px-3.5 py-2.5 text-sm text-dark focus:outline-none focus:border-brand transition">
                            @error('customer_name')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nomor Telepon / WA --}}
                        <div>
                            <label for="customer_phone" class="block text-xs font-bold text-dark uppercase tracking-wider mb-2">
                                Nomor WhatsApp / Telepon <span class="text-brand">*</span>
                            </label>
                            <input type="text"
                                   id="customer_phone"
                                   name="customer_phone"
                                   value="{{ old('customer_phone', auth()->user()->phone) }}"
                                   required
                                   placeholder="Contoh: 08123456789"
                                   class="w-full border border-line bg-white px-3.5 py-2.5 text-sm text-dark focus:outline-none focus:border-brand transition">
                            @error('customer_phone')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tanggal Kunjungan --}}
                        <div class="sm:col-span-2">
                            <label for="visit_date" class="block text-xs font-bold text-dark uppercase tracking-wider mb-2">
                                Tanggal Kunjungan <span class="text-brand">*</span>
                            </label>
                            <input type="date"
                                   id="visit_date"
                                   name="visit_date"
                                   value="{{ old('visit_date', date('Y-m-d', strtotime('+1 day'))) }}"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   required
                                   class="w-full sm:w-1/2 border border-line bg-white px-3.5 py-2.5 text-sm text-dark focus:outline-none focus:border-brand transition">
                            <p class="text-[11px] text-mid mt-1">Pemesanan minimal H+1 dari hari ini.</p>
                            @error('visit_date')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Pilih Tiket --}}
                <div class="bg-white border border-line p-6 sm:p-8 space-y-5">
                    <div class="border-b border-line pb-4 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-extrabold text-dark">2. Pilih Jenis & Jumlah Tiket</h2>
                            <p class="text-xs text-mid mt-0.5">Tentukan tiket yang ingin Anda pesan.</p>
                        </div>
                    </div>

                    <div class="divide-y divide-line">
                        @foreach($destination->activeTickets as $ticket)
                            <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-bold text-dark capitalize">Tiket {{ $ticket->ticket_type }}</h3>
                                        <span class="text-[11px] font-semibold px-2 py-0.5 bg-surface border border-line text-mid">
                                            Sisa Kuota: {{ number_format($ticket->quota, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="text-sm font-extrabold text-brand">
                                        Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                        <span class="text-xs text-mid font-normal">/ tiket</span>
                                    </div>
                                </div>

                                {{-- Quantity Selector --}}
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center border border-line">
                                        <button type="button"
                                                onclick="adjustQty('qty_{{ $ticket->id }}', -1, {{ $ticket->quota }})"
                                                class="w-9 h-9 flex items-center justify-center bg-surface hover:bg-gray-200 text-dark transition">
                                            <i data-lucide="minus" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <input type="number"
                                               id="qty_{{ $ticket->id }}"
                                               name="qty[{{ $ticket->id }}]"
                                               value="{{ old('qty.' . $ticket->id, 0) }}"
                                               min="0"
                                               max="{{ $ticket->quota }}"
                                               data-price="{{ $ticket->price }}"
                                               class="ticket-qty-input w-16 h-9 text-center border-x border-line text-sm font-bold text-dark focus:outline-none"
                                               onchange="calcTotal()"
                                               onkeyup="calcTotal()">
                                        <button type="button"
                                                onclick="adjustQty('qty_{{ $ticket->id }}', 1, {{ $ticket->quota }})"
                                                class="w-9 h-9 flex items-center justify-center bg-surface hover:bg-gray-200 text-dark transition">
                                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                    <div class="w-28 text-right hidden sm:block">
                                        <span class="text-xs text-mid block">Subtotal</span>
                                        <span id="subtotal_{{ $ticket->id }}" class="text-xs font-bold text-dark">Rp 0</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Ringkasan & Submit --}}
                <div class="bg-white border border-line p-6 sm:p-8 space-y-5">
                    <div class="flex items-center justify-between border-b border-line pb-4">
                        <span class="text-sm font-bold text-mid uppercase tracking-wider">Total Pembayaran</span>
                        <div class="text-right">
                            <span id="total-price-display" class="text-2xl font-extrabold text-dark">Rp 0</span>
                            <span id="total-qty-display" class="block text-xs text-mid">0 tiket terpilih</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
                        <p class="text-xs text-mid">
                            Dengan mengklik tombol, Anda menyetujui pemesanan tiket sesuai kuota dan tarif resmi.
                        </p>
                        <button type="submit"
                                id="btn-submit"
                                class="btn-primary w-full sm:w-auto px-8 py-3 justify-center text-sm">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            Pesan Tiket Sekarang
                        </button>
                    </div>
                </div>

            </div>
        </form>

    </div>
</section>

<script>
function formatRupiah(number) {
    return 'Rp ' + Number(number).toLocaleString('id-ID');
}

function adjustQty(id, delta, maxQuota) {
    const input = document.getElementById(id);
    let currentVal = parseInt(input.value) || 0;
    let nextVal = currentVal + delta;
    if (nextVal < 0) nextVal = 0;
    if (nextVal > maxQuota) nextVal = maxQuota;
    input.value = nextVal;
    calcTotal();
}

function calcTotal() {
    const inputs = document.querySelectorAll('.ticket-qty-input');
    let grandTotal = 0;
    let totalQty = 0;

    inputs.forEach(input => {
        const qty = parseInt(input.value) || 0;
        const price = parseFloat(input.getAttribute('data-price')) || 0;
        const subtotal = qty * price;

        const ticketId = input.id.replace('qty_', '');
        const subtotalEl = document.getElementById('subtotal_' + ticketId);
        if (subtotalEl) {
            subtotalEl.textContent = formatRupiah(subtotal);
        }

        grandTotal += subtotal;
        totalQty += qty;
    });

    const totalEl = document.getElementById('total-price-display');
    const totalQtyEl = document.getElementById('total-qty-display');
    const submitBtn = document.getElementById('btn-submit');

    if (totalEl) totalEl.textContent = formatRupiah(grandTotal);
    if (totalQtyEl) totalQtyEl.textContent = totalQty + ' tiket terpilih';

    if (submitBtn) {
        if (totalQty === 0) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    calcTotal();
});
</script>

@endsection
