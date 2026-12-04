@extends('layouts.admin')
@section('title', 'Edit Kategori — Admin')
@section('page_title', 'Edit Kategori')

@section('content')
<div class="max-w-xl space-y-6">

    <nav class="flex items-center gap-2 text-xs text-mid">
        <a href="{{ route('admin.categories.index') }}" class="hover:text-dark transition">Kategori</a>
        <span>/</span>
        <span class="text-dark font-semibold">Edit: {{ $category->name }}</span>
    </nav>

    <div class="bg-white border border-line p-6 sm:p-8">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h2 class="text-base font-extrabold text-dark mb-0.5">Edit Kategori Wisata</h2>
                <p class="text-xs text-mid">Perbarui nama kategori tempat wisata.</p>
            </div>
            <span class="text-[11px] font-mono text-mid bg-surface border border-line px-2 py-1">ID #{{ $category->id }}</span>
        </div>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-bold text-dark mb-1.5">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                       required autofocus
                       class="w-full px-4 py-2.5 bg-surface border @error('name') border-red-400 @else border-line @enderror text-sm text-dark focus:border-dark transition">
                @error('name')
                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-dark mb-1.5">Slug URL Saat Ini</label>
                <div class="px-4 py-2.5 bg-surface border border-line text-xs font-mono text-mid">{{ $category->slug }}</div>
                <p class="text-[11px] text-mid mt-1">Jika nama diubah, slug akan otomatis disesuaikan dan dijamin unik.</p>
            </div>

            <div class="flex items-center gap-2 p-3 bg-brand-light border border-orange-200 text-xs text-dark" style="background:#FDF0E8; border-color:#fcd6b8;">
                <i data-lucide="info" class="w-4 h-4 text-brand shrink-0" style="color:#E76F32;"></i>
                <span>Kategori ini digunakan oleh <strong>{{ $category->destinations()->count() }}</strong> tempat wisata.</span>
            </div>

            <div class="pt-4 border-t border-line flex items-center justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}"
                   class="px-5 py-2.5 border border-line text-dark text-xs font-semibold hover:bg-surface transition">Batal</a>
                <button type="submit"
                        class="px-6 py-2.5 text-white text-xs font-bold hover:opacity-90 transition flex items-center gap-2" style="background:#E76F32;">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
