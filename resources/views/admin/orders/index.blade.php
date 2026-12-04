@extends('layouts.admin')

@section('title', 'Data Pesanan Tiket — Admin Jakarta Wisata')
@section('page_title', 'Data Pesanan Tiket')

@section('content')

{{-- Header & Stats --}}
<div class="space-y-6">

    {{-- Stats Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-line p-5">
            <span class="text-xs font-bold text-mid uppercase tracking-wider block mb-1">Total Pesanan</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-dark">{{ $totalOrders }}</span>
                <span class="text-xs text-mid">Semua data</span>
            </div>
        </div>

        <div class="bg-white border border-line p-5">
            <span class="text-xs font-bold text-amber-600 uppercase tracking-wider block mb-1">Menunggu Persetujuan</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-amber-600">{{ $pendingOrders }}</span>
                <span class="text-xs text-mid">Perlu verifikasi admin</span>
            </div>
        </div>

        <div class="bg-white border border-line p-5">
            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider block mb-1">Disetujui Admin</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-blue-600">{{ $approvedOrders }}</span>
                <span class="text-xs text-mid">Siap untuk checkout</span>
            </div>
        </div>

        <div class="bg-white border border-line p-5">
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider block mb-1">Pesanan Selesai / Lunas</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-emerald-600">{{ $paidOrders }}</span>
                <span class="text-xs text-mid">Pembayaran diterima</span>
            </div>
        </div>
    </div>

    {{-- Search & Filters --}}
    <div class="bg-white border border-line p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i data-lucide="search" class="w-4 h-4 text-mid absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari kode pesanan (JKT-...) atau nama pemesan..."
                       class="w-full pl-10 pr-4 py-2 border border-line text-sm text-dark placeholder-mid/60 focus:outline-none focus:border-brand transition">
            </div>

            <div class="sm:w-56">
                <select name="status"
                        class="w-full px-3 py-2 border border-line text-sm text-dark bg-white focus:outline-none focus:border-brand transition"
                        onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui (Siap Checkout)</option>
                    <option value="checked_out" {{ request('status') === 'checked_out' ? 'selected' : '' }}>Selesai Checkout</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-5 py-2 bg-dark text-white font-semibold text-xs tracking-wider uppercase hover:bg-brand transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 border border-line bg-surface text-mid hover:text-dark text-xs font-semibold tracking-wider uppercase transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Orders Table --}}
    <div class="bg-white border border-line overflow-hidden">
        @if($orders->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface text-mid font-bold uppercase text-[11px] border-b border-line">
                        <tr>
                            <th class="p-4">Kode Pesanan</th>
                            <th class="p-4">Pemesan</th>
                            <th class="p-4">Destinasi</th>
                            <th class="p-4">Tgl Kunjungan</th>
                            <th class="p-4 text-center">Jumlah Tiket</th>
                            <th class="p-4 text-right">Total</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($orders as $order)
                            <tr class="hover:bg-surface/50 transition">
                                <td class="p-4 whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="font-extrabold text-dark hover:text-brand transition">
                                        {{ $order->order_code }}
                                    </a>
                                    <span class="block text-[11px] text-mid">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="font-bold text-dark block">{{ $order->customer_name }}</span>
                                    <span class="text-xs text-mid">{{ $order->customer_phone }}</span>
                                </td>
                                <td class="p-4">
                                    <span class="font-semibold text-dark">{{ $order->destination?->name ?? 'Destinasi Terhapus' }}</span>
                                </td>
                                <td class="p-4 text-mid whitespace-nowrap text-xs">
                                    {{ \Carbon\Carbon::parse($order->visit_date)->format('d M Y') }}
                                </td>
                                <td class="p-4 text-center font-bold text-dark">
                                    {{ $order->orderDetails->sum('quantity') }}
                                </td>
                                <td class="p-4 text-right font-extrabold text-dark whitespace-nowrap">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="p-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 border text-[10px] font-bold tracking-wider uppercase {{ $order->status_color }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td class="p-4 text-center whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                       class="px-3 py-1.5 border border-line bg-surface hover:bg-dark hover:text-white text-dark text-xs font-semibold tracking-wider uppercase transition inline-flex items-center gap-1">
                                        Detail <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                    </a>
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
        @else
            <div class="p-12 text-center space-y-3">
                <div class="w-12 h-12 bg-surface border border-line flex items-center justify-center mx-auto text-mid">
                    <i data-lucide="inbox" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-dark">Tidak Ada Data Pesanan</h3>
                    <p class="text-xs text-mid mt-1">Belum ada pesanan yang sesuai dengan filter pencarian.</p>
                </div>
            </div>
        @endif
    </div>

</div>

@endsection
