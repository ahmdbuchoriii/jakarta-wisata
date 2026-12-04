@extends('layouts.admin')

@section('title', 'Kategori Wisata — Admin')
@section('page_title', 'Kategori Wisata')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-dark">Kategori Wisata</h2>
            <p class="text-xs text-mid mt-0.5">Kelola pembagian jenis destinasi wisata di Jakarta</p>
        </div>
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand text-white text-xs font-bold hover:bg-brand-hover transition whitespace-nowrap" style="background:#E76F32;">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Kategori
        </a>
    </div>

    {{-- Search --}}
    <div class="bg-white border border-line p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="relative w-full sm:w-72">
            <i data-lucide="search" class="w-4 h-4 text-mid absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari kategori..."
                   class="w-full pl-9 pr-4 py-2 bg-surface border border-line text-sm text-dark placeholder-mid focus:border-dark transition">
        </form>
        <span class="text-xs text-mid self-start sm:self-center">Total: <strong class="text-dark">{{ $categories->total() }}</strong> kategori</span>
    </div>

    {{-- Table --}}
    <div class="bg-white border border-line overflow-hidden">
        @if($categories->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface text-[11px] font-bold uppercase tracking-wider text-mid">
                            <th class="px-5 py-3 w-10">#</th>
                            <th class="px-5 py-3">Nama Kategori</th>
                            <th class="px-5 py-3">Slug</th>
                            <th class="px-5 py-3 text-center">Jumlah Wisata</th>
                            <th class="px-5 py-3">Dibuat</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($categories as $i => $category)
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-5 py-3.5 text-xs text-mid">{{ $categories->firstItem() + $i }}</td>
                                <td class="px-5 py-3.5 font-bold text-dark">{{ $category->name }}</td>
                                <td class="px-5 py-3.5 text-xs text-mid font-mono">{{ $category->slug }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="text-xs font-semibold {{ $category->destinations_count > 0 ? 'text-brand' : 'text-mid' }}">
                                        {{ $category->destinations_count }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-mid whitespace-nowrap">{{ $category->created_at->format('d M Y') }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                           class="p-1.5 text-mid hover:text-dark transition" title="Edit">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus kategori \'{{ $category->name }}\'?')">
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
            @if($categories->hasPages())
                <div class="p-5 border-t border-line flex justify-center">{{ $categories->links() }}</div>
            @endif
        @else
            <div class="py-16 text-center">
                <i data-lucide="layers" class="w-8 h-8 text-line mx-auto mb-3"></i>
                <h4 class="text-sm font-bold text-dark">
                    @if(!empty($search)) Tidak ada kategori untuk "{{ $search }}" @else Belum ada kategori @endif
                </h4>
                @if(!empty($search))
                    <a href="{{ route('admin.categories.index') }}" class="mt-3 inline-block text-xs font-bold text-brand hover:underline">Reset</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
