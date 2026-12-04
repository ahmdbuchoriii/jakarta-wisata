@extends('layouts.admin')

@section('title', 'Data Pembayaran — Admin Jakarta Wisata')
@section('page_title', 'Data Pembayaran')

@section('content')
<div class="p-6 sm:p-8 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-extrabold text-dark tracking-tight">Data Pembayaran</h2>
            <p class="text-xs text-mid mt-0.5">Daftar seluruh pembayaran dari pembeli yang telah mengupload bukti transfer.</p>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white border border-line p-5 flex items-center gap-4">
            <div class="w-10 h-10 bg-surface border border-line flex items-center justify-center shrink-0">
                <i data-lucide="credit-card" class="w-5 h-5 text-brand"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-mid">Total Pembayaran</p>
                <p class="text-2xl font-extrabold text-dark">{{ $totalPayments }}</p>
            </div>
        </div>
        <div class="bg-white border border-line p-5 flex items-center gap-4">
            <div class="w-10 h-10 bg-amber-50 border border-amber-200 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-5 h-5 text-amber-600"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-mid">Menunggu Verifikasi</p>
                <p class="text-2xl font-extrabold text-dark">{{ $pendingCount }}</p>
            </div>
        </div>
        <div class="bg-white border border-line p-5 flex items-center gap-4">
            <div class="w-10 h-10 bg-emerald-50 border border-emerald-200 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-mid">Disetujui</p>
                <p class="text-2xl font-extrabold text-dark">{{ $approvedCount }}</p>
            </div>
        </div>
        <div class="bg-white border border-line p-5 flex items-center gap-4">
            <div class="w-10 h-10 bg-red-50 border border-red-200 flex items-center justify-center shrink-0">
                <i data-lucide="x-circle" class="w-5 h-5 text-red-500"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-mid">Ditolak</p>
                <p class="text-2xl font-extrabold text-dark">{{ $rejectedCount }}</p>
            </div>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="bg-white border border-line p-5">
        <form method="GET" action="{{ route('admin.payments.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i data-lucide="search" class="w-4 h-4 text-mid absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari kode pesanan atau nama pembeli..."
                       class="w-full pl-9 pr-4 py-2 border border-line bg-surface text-sm text-dark placeholder-mid focus:outline-none focus:border-brand">
            </div>
            <select name="status"
                    class="border border-line bg-surface text-sm text-dark px-3 py-2 focus:outline-none focus:border-brand">
                <option value="">Semua Status</option>
                <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="btn-primary px-5 py-2 text-xs justify-center">
                <i data-lucide="filter" class="w-4 h-4"></i> Filter
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.payments.index') }}" class="btn-secondary px-5 py-2 text-xs justify-center">
                    <i data-lucide="x" class="w-4 h-4"></i> Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white border border-line shadow-sm overflow-x-auto">
        @if($payments->isEmpty())
            <div class="py-20 text-center space-y-3">
                <i data-lucide="inbox" class="w-10 h-10 text-mid mx-auto"></i>
                <p class="text-sm font-semibold text-mid">Belum ada data pembayaran.</p>
            </div>
        @else
            <table class="w-full text-left text-sm">
                <thead class="bg-surface border-b border-line text-[11px] font-bold uppercase tracking-widest text-mid">
                    <tr>
                        <th class="px-5 py-3.5">Kode Pesanan</th>
                        <th class="px-5 py-3.5">Nama Pembeli</th>
                        <th class="px-5 py-3.5">Destinasi</th>
                        <th class="px-5 py-3.5 text-right">Total Bayar</th>
                        <th class="px-5 py-3.5">Waktu Upload</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($payments as $payment)
                        <tr class="hover:bg-surface/60 transition">
                            <td class="px-5 py-3.5">
                                <span class="font-extrabold text-dark font-mono text-xs">{{ $payment->order?->order_code }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-dark text-xs">{{ $payment->order?->customer_name }}</div>
                                <div class="text-[11px] text-mid">{{ $payment->order?->user?->email }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-dark max-w-[160px] truncate">
                                {{ $payment->order?->destination?->name }}
                            </td>
                            <td class="px-5 py-3.5 text-right font-extrabold text-dark text-xs font-mono">
                                Rp {{ number_format($payment->order?->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-xs text-mid">
                                {{ $payment->uploaded_at?->format('d M Y') }}<br>
                                <span class="text-[11px]">{{ $payment->uploaded_at?->format('H:i') }} WIB</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 border text-[11px] font-bold {{ $payment->status_color }}">
                                    {{ $payment->status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <a href="{{ route('admin.payments.show', $payment->id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 border border-line bg-surface text-xs font-semibold text-dark hover:bg-brand hover:text-white hover:border-brand transition">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Pagination --}}
            @if($payments->hasPages())
                <div class="px-5 py-4 border-t border-line">
                    {{ $payments->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
