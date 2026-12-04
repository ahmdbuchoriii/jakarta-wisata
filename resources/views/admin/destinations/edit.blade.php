@extends('layouts.admin')

@section('title', 'Edit Tempat Wisata — Admin')
@section('page_title', 'Edit Wisata')

@section('content')
<div class="max-w-3xl space-y-6">

    <nav class="flex items-center gap-2 text-xs text-mid">
        <a href="{{ route('admin.destinations.index') }}" class="hover:text-dark transition">Data Wisata</a>
        <span>/</span>
        <span class="text-dark font-semibold">Edit: {{ $destination->name }}</span>
    </nav>

    <div class="bg-white border border-line p-6 sm:p-8">
        <div class="mb-6 pb-4 border-b border-line flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-dark mb-0.5">Edit Destinasi Wisata</h2>
                <p class="text-xs text-mid">Perbarui informasi objek wisata.</p>
            </div>
            <span class="text-[11px] font-mono text-mid bg-surface border border-line px-2 py-1">ID #{{ $destination->id }}</span>
        </div>

        <form action="{{ route('admin.destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Nama Wisata -->
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-bold text-dark mb-1.5">
                        Nama Tempat Wisata <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $destination->name) }}" required autofocus
                           class="w-full px-4 py-2.5 bg-surface border @error('name') border-red-400 @else border-line @enderror text-sm text-dark placeholder-mid focus:border-dark transition">
                    @error('name')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label for="category_id" class="block text-xs font-bold text-dark mb-1.5">
                        Kategori Wisata <span class="text-red-500">*</span>
                    </label>
                    <select id="category_id" name="category_id" required
                            class="w-full px-3 py-2.5 bg-surface border @error('category_id') border-red-400 @else border-line @enderror text-sm text-dark focus:border-dark transition">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $destination->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jam Operasional -->
                <div>
                    <label for="opening_hours" class="block text-xs font-bold text-dark mb-1.5">
                        Jam Operasional
                    </label>
                    <input type="text" id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $destination->opening_hours) }}"
                           placeholder="Contoh: 08.00 – 16.00 WIB"
                           class="w-full px-4 py-2.5 bg-surface border @error('opening_hours') border-red-400 @else border-line @enderror text-sm text-dark placeholder-mid focus:border-dark transition">
                    @error('opening_hours')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-dark mb-1.5">
                        Status Destinasi <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center gap-6 pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer text-sm">
                            <input type="radio" name="status" value="active" {{ old('status', $destination->status) === 'active' ? 'checked' : '' }}
                                   class="text-brand focus:ring-0">
                            <span class="text-dark font-medium">Aktif (Tayang di Website)</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer text-sm">
                            <input type="radio" name="status" value="inactive" {{ old('status', $destination->status) === 'inactive' ? 'checked' : '' }}
                                   class="text-mid focus:ring-0">
                            <span class="text-mid">Nonaktif (Draft / Tersembunyi)</span>
                        </label>
                    </div>
                    @error('status')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat Lengkap -->
                <div class="sm:col-span-2">
                    <label for="address" class="block text-xs font-bold text-dark mb-1.5">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea id="address" name="address" rows="2" required
                              class="w-full px-4 py-2.5 bg-surface border @error('address') border-red-400 @else border-line @enderror text-sm text-dark placeholder-mid focus:border-dark transition">{{ old('address', $destination->address) }}</textarea>
                    @error('address')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="sm:col-span-2">
                    <label for="description" class="block text-xs font-bold text-dark mb-1.5">
                        Deskripsi Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea id="description" name="description" rows="5" required
                              class="w-full px-4 py-2.5 bg-surface border @error('description') border-red-400 @else border-line @enderror text-sm text-dark placeholder-mid focus:border-dark transition">{{ old('description', $destination->description) }}</textarea>
                    @error('description')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Upload Foto Wisata -->
                <div class="sm:col-span-2">
                    <label for="image" class="block text-xs font-bold text-dark mb-1.5">
                        Foto Tempat Wisata
                    </label>
                    <div class="flex items-start gap-4 mb-3">
                        <div class="w-24 h-18 overflow-hidden bg-surface border border-line shrink-0" style="aspect-ratio: 4/3;">
                            <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="text-xs text-mid">
                            <span class="font-semibold text-dark block">Foto Saat Ini</span>
                            <span class="block mt-0.5">Biarkan kosong jika tidak ingin mengubah foto.</span>
                        </div>
                    </div>
                    <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/jpg,image/webp"
                           class="w-full text-xs text-mid file:mr-4 file:py-2 file:px-4 file:border file:border-line file:bg-surface file:text-xs file:font-semibold file:text-dark hover:file:bg-white cursor-pointer">
                    <p class="text-[11px] text-mid mt-1">Format: JPG, PNG, WEBP (maks 2MB).</p>
                    @error('image')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div class="pt-6 border-t border-line flex items-center justify-end gap-3">
                <a href="{{ route('admin.destinations.index') }}"
                   class="px-5 py-2.5 border border-line text-dark text-xs font-semibold hover:bg-surface transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 text-white text-xs font-bold hover:opacity-90 transition flex items-center gap-2" style="background:#E76F32;">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
