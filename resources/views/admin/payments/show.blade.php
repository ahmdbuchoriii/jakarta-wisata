@extends('layouts.admin')

@section('title', 'Detail Pembayaran — ' . $payment->order?->order_code . ' — Admin Jakarta Wisata')
@section('page_title', 'Detail Pembayaran')

@section('content')
<div class="p-6 sm:p-8 space-y-6">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-mid">
        <a href="{{ route('admin.payments.index') }}" class="hover:text-dark transition font-semibold">Data Pembayaran</a>
        <span>/</span>
        <span class="text-dark font-bold">{{ $payment->order?->order_code }}</span>
    </div>

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div>
            <h2 class="text-xl font-extrabold text-dark tracking-tight">Detail Pembayaran</h2>
            <p class="text-xs text-mid mt-0.5">Pesanan #{{ $payment->order?->order_code }}</p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 border text-xs font-bold {{ $payment->status_color }}">
            {{ $payment->status_label }}
        </span>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="flex items-start gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0 mt-0.5 text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="flex items-start gap-3 p-4 bg-red-50 border border-red-200 text-red-800 text-sm">
            <i data-lucide="alert-circle" class="w-5 h-5 shrink-0 mt-0.5 text-red-600"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- LEFT: Proof Image + Verification --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Bukti Pembayaran --}}
            <div class="bg-white border border-line shadow-sm">
                <div class="px-5 py-4 border-b border-line flex items-center gap-2">
                    <i data-lucide="image" class="w-4 h-4 text-brand"></i>
                    <h3 class="text-xs font-extrabold text-dark uppercase tracking-widest">Bukti Pembayaran</h3>
                </div>
                <div class="p-5">
                    @if($payment->proof_of_payment)
                        <a href="{{ Storage::disk('public')->url($payment->proof_of_payment) }}"
                           target="_blank"
                           class="block border border-line overflow-hidden hover:border-brand transition group">
                            <img src="{{ Storage::disk('public')->url($payment->proof_of_payment) }}"
                                 alt="Bukti Pembayaran"
                                 class="w-full object-contain max-h-80 bg-surface">
                            <div class="px-4 py-2.5 bg-surface border-t border-line flex items-center gap-2 text-xs text-mid group-hover:text-brand transition">
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                Klik untuk buka gambar penuh
                            </div>
                        </a>
                        <p class="text-[11px] text-mid mt-2">
                            Diunggah: {{ $payment->uploaded_at?->format('d M Y, H:i') }} WIB
                        </p>
                    @else
                        <div class="py-12 text-center space-y-2 bg-surface border border-dashed border-line">
                            <i data-lucide="image-off" class="w-8 h-8 text-mid mx-auto"></i>
                            <p class="text-xs font-semibold text-mid">Belum ada bukti yang diunggah.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Panel Verifikasi --}}
            <div class="bg-white border border-line shadow-sm">
                <div class="px-5 py-4 border-b border-line flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-brand"></i>
                    <h3 class="text-xs font-extrabold text-dark uppercase tracking-widest">Verifikasi Pembayaran</h3>
                </div>
                <div class="p-5 space-y-4">

                    @if($payment->payment_status === 'pending')
                        @if($payment->proof_of_payment)
                            {{-- Tombol Setujui --}}
                            <form method="POST" action="{{ route('admin.payments.approve', $payment->id) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        onclick="return confirm('Setujui pembayaran ini? E-tiket akan dibuat otomatis untuk pembeli.')"
                                        class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                    Setujui Pembayaran
                                </button>
                            </form>

                            {{-- Form Tolak (expandable) --}}
                            <div x-data="{ open: false }">
                                <button type="button"
                                        @click="open = !open"
                                        class="w-full flex items-center justify-center gap-2 px-4 py-3 border border-red-300 bg-red-50 text-red-700 text-sm font-bold hover:bg-red-100 transition">
                                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                                    <span x-text="open ? 'Tutup Form Penolakan' : 'Tolak Pembayaran'"></span>
                                </button>

                                <div x-show="open" x-transition class="mt-3">
                                    <form method="POST" action="{{ route('admin.payments.reject', $payment->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="space-y-3">
                                            <div>
                                                <label class="text-xs font-bold text-dark block mb-1.5">
                                                    Alasan Penolakan <span class="text-red-500">*</span>
                                                </label>
                                                <textarea name="rejection_note"
                                                          rows="4"
                                                          required
                                                          minlength="10"
                                                          maxlength="500"
                                                          placeholder="Contoh: Jumlah transfer tidak sesuai dengan total tagihan. Mohon transfer ulang dengan nominal yang tepat."
                                                          class="w-full border border-line bg-surface text-sm text-dark px-3 py-2 focus:outline-none focus:border-brand resize-none">{{ old('rejection_note') }}</textarea>
                                                @error('rejection_note')
                                                    <p class="text-red-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                                                @enderror
                                                <p class="text-[11px] text-mid mt-1">Minimal 10 karakter. Alasan akan ditampilkan kepada pembeli.</p>
                                            </div>
                                            <button type="submit"
                                                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition">
                                                <i data-lucide="x-circle" class="w-4 h-4"></i>
                                                Konfirmasi Penolakan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="p-4 bg-amber-50 border border-amber-200 text-xs text-amber-800 flex items-start gap-2">
                                <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0 text-amber-600"></i>
                                <span>Pembeli belum mengunggah bukti pembayaran. Verifikasi tidak dapat dilakukan.</span>
                            </div>
                        @endif

                    @elseif($payment->payment_status === 'approved')
                        <div class="p-4 bg-emerald-50 border border-emerald-200 space-y-2">
                            <div class="flex items-center gap-2 text-emerald-800 font-bold text-sm">
                                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
                                Pembayaran Disetujui
                            </div>
                            <p class="text-xs text-emerald-700">
                                Diverifikasi oleh: <strong>{{ $payment->verifier?->name ?? 'Admin' }}</strong><br>
                                Waktu verifikasi: {{ $payment->verified_at?->format('d M Y, H:i') }} WIB
                            </p>
                        </div>

                    @elseif($payment->payment_status === 'rejected')
                        <div class="p-4 bg-red-50 border border-red-200 space-y-2">
                            <div class="flex items-center gap-2 text-red-800 font-bold text-sm">
                                <i data-lucide="x-circle" class="w-5 h-5 text-red-600"></i>
                                Pembayaran Ditolak
                            </div>
                            <p class="text-xs text-red-700">
                                Diverifikasi oleh: <strong>{{ $payment->verifier?->name ?? 'Admin' }}</strong><br>
                                Waktu verifikasi: {{ $payment->verified_at?->format('d M Y, H:i') }} WIB
                            </p>
                            <div class="mt-2 p-3 bg-white border border-red-200">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-red-600 mb-1">Alasan Penolakan:</p>
                                <p class="text-xs text-red-800">{{ $payment->rejection_note }}</p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Info Rekening --}}
            <div class="bg-white border border-line shadow-sm">
                <div class="px-5 py-4 border-b border-line flex items-center gap-2">
                    <i data-lucide="landmark" class="w-4 h-4 text-brand"></i>
                    <h3 class="text-xs font-extrabold text-dark uppercase tracking-widest">Info Rekening Tujuan</h3>
                </div>
                <div class="p-5 space-y-3 text-sm">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-0.5">Bank</span>
                        <p class="font-bold text-dark">{{ $payment->bank_name ?: config('payment.bank_name') }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-0.5">Atas Nama</span>
                        <p class="font-bold text-dark">{{ $payment->account_holder ?: config('payment.account_holder') }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-0.5">Nomor Rekening</span>
                        <p class="font-bold text-dark font-mono">{{ config('payment.account_number') }}</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT: Order Info + Ticket + E-Ticket --}}
        <div class="lg:col-span-3 space-y-5">

            {{-- Informasi Pesanan --}}
            <div class="bg-white border border-line shadow-sm">
                <div class="px-5 py-4 border-b border-line flex items-center gap-2">
                    <i data-lucide="receipt" class="w-4 h-4 text-brand"></i>
                    <h3 class="text-xs font-extrabold text-dark uppercase tracking-widest">Informasi Pesanan</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-0.5">Kode Pesanan</span>
                            <p class="font-extrabold text-dark font-mono">{{ $payment->order?->order_code }}</p>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-0.5">Status Pesanan</span>
                            <span class="inline-flex items-center px-2.5 py-1 border text-[11px] font-bold {{ $payment->order?->status_color }}">
                                {{ $payment->order?->status_label }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-0.5">Nama Pembeli</span>
                            <p class="font-bold text-dark">{{ $payment->order?->customer_name }}</p>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-0.5">No. HP</span>
                            <p class="font-bold text-dark">{{ $payment->order?->customer_phone }}</p>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-0.5">Email</span>
                            <p class="font-bold text-dark text-xs">{{ $payment->order?->user?->email }}</p>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-0.5">Tanggal Kunjungan</span>
                            <p class="font-bold text-dark">{{ \Carbon\Carbon::parse($payment->order?->visit_date)->isoFormat('D MMM Y') }}</p>
                        </div>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-0.5">Destinasi Wisata</span>
                        <p class="font-bold text-dark">{{ $payment->order?->destination?->name }}</p>
                        <p class="text-xs text-mid">{{ $payment->order?->destination?->address }}</p>
                    </div>
                </div>
            </div>

            {{-- Rincian Tiket --}}
            <div class="bg-white border border-line shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-line flex items-center gap-2">
                    <i data-lucide="ticket" class="w-4 h-4 text-brand"></i>
                    <h3 class="text-xs font-extrabold text-dark uppercase tracking-widest">Rincian Tiket</h3>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-surface border-b border-line text-[11px] font-bold uppercase tracking-widest text-mid">
                        <tr>
                            <th class="px-5 py-3 text-left">Jenis Tiket</th>
                            <th class="px-5 py-3 text-center">Jumlah</th>
                            <th class="px-5 py-3 text-right">Harga Satuan</th>
                            <th class="px-5 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($payment->order?->orderDetails ?? [] as $detail)
                            <tr>
                                <td class="px-5 py-3 font-bold text-dark capitalize">Tiket {{ $detail->ticket?->ticket_type }}</td>
                                <td class="px-5 py-3 text-center font-bold text-dark">{{ $detail->quantity }}</td>
                                <td class="px-5 py-3 text-right text-mid font-mono">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-right font-bold text-dark font-mono">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-surface border-t-2 border-line">
                        <tr>
                            <td colspan="3" class="px-5 py-3.5 text-right text-xs font-extrabold text-dark uppercase">Total Pembayaran</td>
                            <td class="px-5 py-3.5 text-right text-lg font-extrabold text-brand font-mono">
                                Rp {{ number_format($payment->order?->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- E-Tiket (jika sudah approved) --}}
            @if($payment->payment_status === 'approved')
                <div class="bg-white border border-line shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-line flex items-center gap-2">
                        <i data-lucide="qr-code" class="w-4 h-4 text-brand"></i>
                        <h3 class="text-xs font-extrabold text-dark uppercase tracking-widest">Data E-Tiket</h3>
                    </div>
                    <div class="p-5 space-y-3">
                        @forelse($payment->order?->orderDetails ?? [] as $detail)
                            @foreach($detail->eTickets as $eticket)
                                <div class="flex items-center justify-between p-3 border border-line bg-surface">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-mid mb-0.5">
                                            Tiket {{ ucfirst($detail->ticket?->ticket_type) }}
                                        </p>
                                        <p class="font-mono font-extrabold text-dark text-sm">{{ $eticket->ticket_code }}</p>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-1 border text-[11px] font-bold {{ $eticket->status_color }}">
                                        {{ $eticket->status_label }}
                                    </span>
                                </div>
                            @endforeach
                        @empty
                            <p class="text-xs text-mid text-center py-4">Belum ada e-tiket.</p>
                        @endforelse
                    </div>
                </div>
            @endif

            {{-- Back Button --}}
            <div class="flex justify-end">
                <a href="{{ route('admin.payments.index') }}" class="btn-secondary text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Daftar
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
