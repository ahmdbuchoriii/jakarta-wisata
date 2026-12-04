@extends('layouts.admin')

@section('title', $destination->name . ' — Detail Wisata')
@section('page_title', 'Detail Wisata')

@section('content')
<div class="space-y-6">

    <!-- Top Bar / Breadcrumb & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-2 text-xs text-mid">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-dark transition">Dashboard</a>
            <span>/</span>
            <a href="{{ route('admin.destinations.index') }}" class="hover:text-dark transition">Data Wisata</a>
            <span>/</span>
            <span class="text-dark font-semibold truncate max-w-xs">{{ $destination->name }}</span>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.destinations.edit', $destination->id) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 text-white text-xs font-bold hover:opacity-90 transition" style="background:#E76F32;">
                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                <span>Edit Destinasi</span>
            </a>
            <a href="{{ route('destinations.show', $destination->slug) }}"
               target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2 border border-line bg-white text-dark text-xs font-semibold hover:bg-surface transition">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                <span>Tinjau di Web</span>
            </a>
        </div>
    </div>

    <!-- Main Overview Card -->
    <div class="bg-white border border-line p-6 sm:p-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Image -->
            <div class="lg:col-span-5">
                <div class="overflow-hidden bg-surface border border-line" style="aspect-ratio: 4/3;">
                    <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Info -->
            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 text-xs font-semibold bg-surface border border-line text-dark">
                        {{ $destination->category?->name ?? 'Tanpa Kategori' }}
                    </span>
                    @if($destination->status === 'active')
                        <span class="px-2.5 py-1 text-xs font-semibold text-green-700 bg-green-50 border border-green-200">
                            Aktif (Tayang Publik)
                        </span>
                    @else
                        <span class="px-2.5 py-1 text-xs font-semibold text-mid bg-surface border border-line">
                            Nonaktif
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl font-extrabold text-dark leading-tight">
                    {{ $destination->name }}
                </h1>

                <div class="space-y-2 text-xs sm:text-sm text-mid">
                    <p class="flex items-start gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-brand shrink-0 mt-0.5" style="color:#E76F32;"></i>
                        <span>{{ $destination->address }}</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <i data-lucide="clock" class="w-4 h-4 text-brand shrink-0" style="color:#E76F32;"></i>
                        <span>{{ $destination->opening_hours ?? 'Belum ditentukan' }}</span>
                    </p>
                    <p class="flex items-center gap-2 font-mono text-xs text-mid">
                        <i data-lucide="link" class="w-4 h-4 shrink-0"></i>
                        <span>/wisata/{{ $destination->slug }}</span>
                    </p>
                </div>

                <div class="pt-4 border-t border-line">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-dark mb-1.5">Deskripsi:</h4>
                    <p class="text-xs sm:text-sm text-mid leading-relaxed whitespace-pre-line">{{ $destination->description }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Associated Tickets Section -->
    <div class="bg-white border border-line p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-line">
            <div>
                <h3 class="text-sm font-extrabold text-dark">Tarif Tiket Destinasi Ini</h3>
                <p class="text-xs text-mid mt-0.5">Daftar tarif tiket yang terdaftar untuk {{ $destination->name }}</p>
            </div>
            <a href="{{ route('admin.tickets.create', ['destination_id' => $destination->id]) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-dark text-white text-xs font-semibold hover:bg-brand transition">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Tambah Tiket</span>
            </a>
        </div>

        @if($destination->tickets->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface text-[11px] font-bold uppercase tracking-wider text-mid">
                            <th class="px-5 py-3">Jenis Tiket</th>
                            <th class="px-5 py-3">Harga</th>
                            <th class="px-5 py-3">Kuota Harian</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($destination->tickets as $ticket)
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-5 py-3.5 font-bold text-dark capitalize">
                                    Tiket {{ $ticket->ticket_type }}
                                </td>
                                <td class="px-5 py-3.5 font-extrabold text-dark">
                                    Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-dark">
                                    {{ number_format($ticket->quota, 0, ',', '.') }} / hari
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($ticket->status === 'active')
                                        <span class="text-xs font-semibold text-green-700 bg-green-50 border border-green-200 px-2 py-0.5">Aktif</span>
                                    @else
                                        <span class="text-xs font-semibold text-mid bg-surface border border-line px-2 py-0.5">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.tickets.edit', $ticket->id) }}" class="p-1.5 text-mid hover:text-dark transition">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>
                                        <form action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus tiket ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-mid hover:text-red-600 transition">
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
        @else
            <div class="py-8 text-center text-xs text-mid">
                Belum ada tiket yang terdaftar untuk destinasi ini.
            </div>
        @endif
    </div>
</div>
@endsection
