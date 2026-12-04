@extends('layouts.admin')

@section('title', 'Data Wisata — Admin')
@section('page_title', 'Data Wisata')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-dark">Data Tempat Wisata</h2>
            <p class="text-xs text-mid mt-0.5">Kelola seluruh destinasi wisata di DKI Jakarta</p>
        </div>
        <a href="{{ route('admin.destinations.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 text-white text-xs font-bold hover:opacity-90 transition whitespace-nowrap" style="background:#E76F32;">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Wisata
        </a>
    </div>

    {{-- Filters --}}
    <div class="bg-white border border-line p-4">
        <form action="{{ route('admin.destinations.index') }}" method="GET"
              class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-5 relative">
                <i data-lucide="search" class="w-4 h-4 text-mid absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama wisata atau alamat..."
                       class="w-full pl-9 pr-4 py-2 bg-surface border border-line text-sm text-dark placeholder-mid focus:border-dark transition">
            </div>
            <div class="sm:col-span-3">
                <select name="category_id" class="w-full px-3 py-2 bg-surface border border-line text-sm text-dark focus:border-dark transition">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <select name="status" class="w-full px-3 py-2 bg-surface border border-line text-sm text-dark focus:border-dark transition">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-dark text-white text-xs font-semibold hover:bg-brand transition">
                    Filter
                </button>
                @if(!empty($search) || !empty($categoryId) || !empty($status))
                    <a href="{{ route('admin.destinations.index') }}" class="p-2 border border-line text-mid hover:text-dark transition" title="Reset">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white border border-line overflow-hidden">
        @if($destinations->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface text-[11px] font-bold uppercase tracking-wider text-mid">
                            <th class="px-5 py-3">Wisata</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3">Jam Buka</th>
                            <th class="px-5 py-3">Tiket</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($destinations as $dest)
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $dest->image_url }}" alt="{{ $dest->name }}"
                                             class="w-10 h-10 object-cover shrink-0 bg-surface">
                                        <div>
                                            <a href="{{ route('admin.destinations.show', $dest->id) }}"
                                               class="font-semibold text-dark hover:text-brand transition block leading-snug">{{ $dest->name }}</a>
                                            <span class="text-xs text-mid truncate block max-w-[200px]">{{ $dest->address }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="text-xs font-semibold text-mid bg-surface border border-line px-2.5 py-1">
                                        {{ $dest->category?->name ?? '—' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-mid">{{ $dest->opening_hours ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-xs">
                                    <span class="font-semibold text-dark block">{{ $dest->tickets->count() }} jenis</span>
                                    <span class="text-mid">
                                        @if($dest->min_price !== null)
                                            Rp {{ number_format($dest->min_price, 0, ',', '.') }}
                                        @else
                                            —
                                        @endif
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($dest->status === 'active')
                                        <span class="text-xs font-semibold text-green-700 bg-green-50 border border-green-200 px-2.5 py-1">Aktif</span>
                                    @else
                                        <span class="text-xs font-semibold text-mid bg-surface border border-line px-2.5 py-1">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.destinations.show', $dest->id) }}"
                                           class="p-1.5 text-mid hover:text-dark transition" title="Detail">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                        <a href="{{ route('admin.destinations.edit', $dest->id) }}"
                                           class="p-1.5 text-mid hover:text-dark transition" title="Edit">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>
                                        <form action="{{ route('admin.destinations.destroy', $dest->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus destinasi \'{{ $dest->name }}\' dan tiket terkait?')">
                                            @csrf @method('DELETE')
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
            @if($destinations->hasPages())
                <div class="p-5 border-t border-line flex justify-center">{{ $destinations->links() }}</div>
            @endif
        @else
            <div class="py-16 text-center">
                <i data-lucide="map-pin-off" class="w-8 h-8 text-line mx-auto mb-3"></i>
                <h4 class="text-sm font-bold text-dark">
                    @if(!empty($search) || !empty($categoryId) || !empty($status)) Tidak ada destinasi ditemukan @else Belum ada destinasi @endif
                </h4>
                @if(!empty($search) || !empty($categoryId) || !empty($status))
                    <a href="{{ route('admin.destinations.index') }}" class="mt-3 inline-block text-xs font-bold text-brand hover:underline">Reset Filter</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
