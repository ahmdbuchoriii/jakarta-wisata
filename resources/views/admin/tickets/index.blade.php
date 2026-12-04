@extends('layouts.admin')

@section('title', 'Data Tiket Wisata — Admin')
@section('page_title', 'Data Tiket')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-dark">Data Tiket Wisata</h2>
            <p class="text-xs text-mid mt-0.5">Kelola tarif harga dan kuota harian pengunjung</p>
        </div>
        <a href="{{ route('admin.tickets.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 text-white text-xs font-bold hover:opacity-90 transition whitespace-nowrap" style="background:#E76F32;">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Tiket
        </a>
    </div>

    {{-- Filters --}}
    <div class="bg-white border border-line p-4">
        <form action="{{ route('admin.tickets.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <!-- Filter Tempat Wisata -->
            <div class="sm:col-span-5">
                <select name="destination_id" class="w-full px-3 py-2 bg-surface border border-line text-sm text-dark focus:border-dark transition">
                    <option value="">Semua Tempat Wisata</option>
                    @foreach($destinations as $d)
                        <option value="{{ $d->id }}" {{ $destinationId == $d->id ? 'selected' : '' }}>
                            {{ $d->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Jenis Tiket -->
            <div class="sm:col-span-3">
                <select name="ticket_type" class="w-full px-3 py-2 bg-surface border border-line text-sm text-dark focus:border-dark transition">
                    <option value="">Semua Jenis Tiket</option>
                    <option value="dewasa" {{ $ticketType === 'dewasa' ? 'selected' : '' }}>Dewasa</option>
                    <option value="anak" {{ $ticketType === 'anak' ? 'selected' : '' }}>Anak-anak</option>
                </select>
            </div>

            <!-- Filter Status -->
            <div class="sm:col-span-2">
                <select name="status" class="w-full px-3 py-2 bg-surface border border-line text-sm text-dark focus:border-dark transition">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-dark text-white text-xs font-semibold hover:bg-brand transition">
                    Filter
                </button>
                @if(!empty($destinationId) || !empty($ticketType) || !empty($status))
                    <a href="{{ route('admin.tickets.index') }}" class="p-2 border border-line text-mid hover:text-dark transition" title="Reset filter">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tickets Table --}}
    <div class="bg-white border border-line overflow-hidden">
        @if($tickets->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface text-[11px] font-bold uppercase tracking-wider text-mid">
                            <th class="px-5 py-3">Tempat Wisata</th>
                            <th class="px-5 py-3">Jenis Tiket</th>
                            <th class="px-5 py-3">Harga</th>
                            <th class="px-5 py-3">Kuota Harian</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($tickets as $ticket)
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-5 py-3.5">
                                    <span class="font-bold text-dark block leading-snug">
                                        {{ $ticket->destination?->name ?? 'Destinasi Terhapus' }}
                                    </span>
                                    <span class="text-xs text-mid">
                                        {{ $ticket->destination?->category?->name ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-dark">
                                        {{ $ticket->ticket_type }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 font-extrabold text-dark">
                                    Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-dark">
                                    {{ number_format($ticket->quota, 0, ',', '.') }} tiket/hari
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($ticket->status === 'active')
                                        <span class="text-xs font-semibold text-green-700 bg-green-50 border border-green-200 px-2.5 py-1">Aktif</span>
                                    @else
                                        <span class="text-xs font-semibold text-mid bg-surface border border-line px-2.5 py-1">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.tickets.edit', $ticket->id) }}" class="p-1.5 text-mid hover:text-dark transition" title="Edit">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>
                                        <form action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus tiket ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-mid hover:text-red-600 transition" title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($tickets->hasPages())
                <div class="p-5 border-t border-line flex justify-center">
                    {{ $tickets->links() }}
                </div>
            @endif
        @else
            <div class="py-16 text-center">
                <i data-lucide="ticket" class="w-8 h-8 text-line mx-auto mb-3"></i>
                <h4 class="text-sm font-bold text-dark">
                    @if(!empty($destinationId) || !empty($ticketType) || !empty($status))
                        Tidak ada tiket yang cocok dengan filter.
                    @else
                        Belum ada tiket terdaftar di sistem.
                    @endif
                </h4>
                @if(!empty($destinationId) || !empty($ticketType) || !empty($status))
                    <a href="{{ route('admin.tickets.index') }}" class="mt-3 inline-block text-xs font-bold text-brand hover:underline">
                        Reset Filter
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
