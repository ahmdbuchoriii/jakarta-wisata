@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_code . ' — Admin Jakarta Wisata')
@section('page_title', 'Detail Pesanan: ' . $order->order_code)

@section('content')

<div class="space-y-6 max-w-5xl">

    {{-- Top Action Bar --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-mid hover:text-dark uppercase tracking-wider transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar Pesanan
        </a>

        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="px-4 py-2 border border-line bg-white hover:bg-surface text-dark text-xs font-semibold tracking-wider uppercase transition inline-flex items-center gap-1.5">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak
            </button>
        </div>
    </div>

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left 2 cols: Order Details & Tickets --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Summary Card --}}
            <div class="bg-white border border-line p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-line pb-5">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Kode Transaksi</span>
                        <h2 class="text-2xl font-extrabold text-dark tracking-tight">{{ $order->order_code }}</h2>
                        <span class="text-xs text-mid mt-0.5 block">Dipesan pada {{ $order->created_at->format('d M Y, H:i:s') }} WIB</span>
                    </div>
                    <span class="inline-flex items-center gap-1 px-3 py-1.5 border text-xs font-bold tracking-wider uppercase {{ $order->status_color }} self-start sm:self-center">
                        {{ $order->status_label }}
                    </span>
                </div>

                {{-- Destination Info --}}
                @if($order->destination)
                    <div class="pt-5 flex items-start gap-4">
                        <div class="w-20 h-16 bg-surface border border-line overflow-hidden shrink-0">
                            <img src="{{ $order->destination->image_url }}" alt="{{ $order->destination->name }}" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-brand uppercase tracking-wider">{{ $order->destination->category?->name ?? 'Destinasi' }}</span>
                            <h3 class="text-base font-extrabold text-dark">{{ $order->destination->name }}</h3>
                            <p class="text-xs text-mid mt-0.5 line-clamp-1">{{ $order->destination->address }}</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Ordered Items Table --}}
            <div class="bg-white border border-line p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-widest text-dark">Rincian Tiket</h3>

                <div class="border border-line overflow-hidden">
                    <table class="w-full text-left text-xs sm:text-sm">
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
                                <td colspan="3" class="p-4 text-right font-bold text-dark uppercase text-xs">Total Transaksi:</td>
                                <td class="p-4 text-right text-lg font-extrabold text-brand">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>

        {{-- Right 1 col: Customer Info & Status Update Form --}}
        <div class="space-y-6">

            {{-- Update Status Card --}}
            <div class="bg-white border border-line p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-widest text-dark border-b border-line pb-3">Kelola Status Pesanan</h3>

                {{-- Quick Actions for Pending Orders --}}
                @if($order->status === 'pending')
                    <div class="p-3 bg-amber-50 border border-amber-200 text-xs text-amber-800 space-y-2">
                        <span class="font-bold block">Persetujuan Pesanan</span>
                        <p class="text-[11px] text-amber-700">Pesanan ini baru masuk dan memerlukan persetujuan admin sebelum pembeli dapat melakukan checkout.</p>
                        <div class="flex gap-2 pt-1">
                            <form method="POST" action="{{ route('admin.orders.approve', $order->id) }}" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider transition text-center">
                                    Setujui
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.orders.reject', $order->id) }}" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-700 text-white font-bold text-xs uppercase tracking-wider transition text-center" onclick="return confirm('Yakin ingin menolak pesanan ini?')">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.orders.update-status', $order->id) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status" class="block text-xs font-bold text-mid uppercase tracking-wider mb-2">Pilih Status Baru</label>
                        <select id="status" name="status" class="w-full px-3 py-2 border border-line text-sm text-dark bg-white focus:outline-none focus:border-brand transition">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                            <option value="approved" {{ $order->status === 'approved' ? 'selected' : '' }}>Disetujui (Siap Checkout)</option>
                            <option value="checked_out" {{ $order->status === 'checked_out' ? 'selected' : '' }}>Selesai Checkout</option>
                            <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Lunas (Terkonfirmasi)</option>
                            <option value="rejected" {{ $order->status === 'rejected' ? 'selected' : '' }}>Ditolak / Batal</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-dark hover:bg-brand text-white font-semibold text-xs tracking-wider uppercase transition">
                        Simpan Perubahan
                    </button>
                </form>

                @if($order->checked_out_at)
                    <div class="pt-3 border-t border-line text-[11px] text-mid">
                        <span class="font-bold text-dark block">Waktu Checkout:</span>
                        {{ $order->checked_out_at->format('d M Y, H:i') }} WIB
                    </div>
                @endif
            </div>

            {{-- Customer Information Card --}}
            <div class="bg-white border border-line p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-widest text-dark border-b border-line pb-3">Informasi Pemesan</h3>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-mid block text-[11px] font-bold uppercase tracking-wider">Nama Lengkap</span>
                        <p class="font-bold text-dark text-sm mt-0.5">{{ $order->customer_name }}</p>
                    </div>

                    <div>
                        <span class="text-mid block text-[11px] font-bold uppercase tracking-wider">Nomor Telepon / WA</span>
                        <p class="font-bold text-dark mt-0.5">{{ $order->customer_phone }}</p>
                    </div>

                    <div>
                        <span class="text-mid block text-[11px] font-bold uppercase tracking-wider">Tanggal Kunjungan</span>
                        <p class="font-bold text-brand mt-0.5 text-sm">
                            {{ \Carbon\Carbon::parse($order->visit_date)->isoFormat('dddd, D MMMM Y') }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-line">
                        <span class="text-mid block text-[11px] font-bold uppercase tracking-wider">Akun Pengguna Terdaftar</span>
                        <p class="text-dark mt-0.5 font-medium">{{ $order->user?->name }} ({{ $order->user?->email }})</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
