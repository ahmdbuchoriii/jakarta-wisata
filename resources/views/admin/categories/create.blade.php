@extends('layouts.admin')
@section('title', 'Tambah Kategori — Admin')
@section('page_title', 'Tambah Kategori')

@section('content')
<div class="max-w-xl space-y-6">

    <nav class="flex items-center gap-2 text-xs text-mid">
        <a href="{{ route('admin.categories.index') }}" class="hover:text-dark transition">Kategori</a>
        <span>/</span>
        <span class="text-dark font-semibold">Tambah Baru</span>
    </nav>

    <div class="bg-white border border-line p-6 sm:p-8">
        <h2 class="text-base font-extrabold text-dark mb-1">Tambah Kategori Wisata</h2>
        <p class="text-xs text-mid mb-6">Buat kategori baru untuk mengelompokkan tempat wisata di Jakarta.</p>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="name" class="block text-xs font-bold text-dark mb-1.5">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       required autofocus placeholder="Contoh: Wisata Bahari, Wisata Kuliner"
                       class="w-full px-4 py-2.5 bg-surface border @error('name') border-red-400 @else border-line @enderror text-sm text-dark placeholder-mid focus:border-dark transition">
                @error('name')
                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
                <p class="text-[11px] text-mid mt-1.5">Slug URL akan dibuat otomatis dan unik berdasarkan nama kategori.</p>
            </div>

            <div class="pt-4 border-t border-line flex items-center justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}"
                   class="px-5 py-2.5 border border-line text-dark text-xs font-semibold hover:bg-surface transition">Batal</a>
                <button type="submit"
                        class="px-6 py-2.5 text-white text-xs font-bold hover:opacity-90 transition flex items-center gap-2" style="background:#E76F32;">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
