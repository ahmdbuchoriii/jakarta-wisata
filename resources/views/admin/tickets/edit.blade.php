@extends('layouts.admin')

@section('title', 'Edit Tiket Wisata — Admin')
@section('page_title', 'Edit Tiket')

@section('content')
<div class="max-w-xl space-y-6">

    <nav class="flex items-center gap-2 text-xs text-mid">
        <a href="{{ route('admin.tickets.index') }}" class="hover:text-dark transition">Data Tiket</a>
        <span>/</span>
        <span class="text-dark font-semibold">Edit Tiket: {{ ucfirst($ticket->ticket_type) }}</span>
    </nav>

    <div class="bg-white border border-line p-6 sm:p-8">
        <div class="mb-6 pb-4 border-b border-line flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-dark mb-0.5">Edit Data Tiket</h2>
                <p class="text-xs text-mid">Perbarui harga, kuota harian, atau status tiket.</p>
            </div>
            <span class="text-[11px] font-mono text-mid bg-surface border border-line px-2 py-1">ID #{{ $ticket->id }}</span>
        </div>

        <form action="{{ route('admin.tickets.update', $ticket->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Tempat Wisata -->
            <div>
                <label for="destination_id" class="block text-xs font-bold text-dark mb-1.5">
                    Tempat Wisata <span class="text-red-500">*</span>
                </label>
                <select id="destination_id" name="destination_id" required 
                        class="w-full px-3 py-2.5 bg-surface border @error('destination_id') border-red-400 @else border-line @enderror text-sm text-dark focus:border-dark transition">
                    @foreach($destinations as $d)
                        <option value="{{ $d->id }}" {{ old('destination_id', $ticket->destination_id) == $d->id ? 'selected' : '' }}>
                            {{ $d->name }} ({{ $d->category?->name ?? 'Wisata' }})
                        </option>
                    @endforeach
                </select>
                @error('destination_id')
                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jenis Tiket -->
            <div>
                <label class="block text-xs font-bold text-dark mb-1.5">
                    Jenis Tiket <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-3 p-3 border border-line cursor-pointer bg-surface hover:border-dark transition has-[:checked]:border-brand has-[:checked]:bg-brand-light">
                        <input type="radio" name="ticket_type" value="dewasa" {{ old('ticket_type', $ticket->ticket_type) === 'dewasa' ? 'checked' : '' }}
                               class="text-brand focus:ring-0">
                        <div>
                            <span class="text-sm font-bold text-dark block leading-tight">Dewasa</span>
                            <span class="text-[11px] text-mid">Usia dewasa</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 border border-line cursor-pointer bg-surface hover:border-dark transition has-[:checked]:border-brand has-[:checked]:bg-brand-light">
                        <input type="radio" name="ticket_type" value="anak" {{ old('ticket_type', $ticket->ticket_type) === 'anak' ? 'checked' : '' }}
                               class="text-brand focus:ring-0">
                        <div>
                            <span class="text-sm font-bold text-dark block leading-tight">Anak-anak</span>
                            <span class="text-[11px] text-mid">Usia anak-anak</span>
                        </div>
                    </label>
                </div>
                @error('ticket_type')
                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga & Kuota Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Harga Tiket -->
                <div>
                    <label for="price" class="block text-xs font-bold text-dark mb-1.5">
                        Harga Tiket (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="price" name="price" value="{{ old('price', (int)$ticket->price) }}" required min="0" step="500"
                           class="w-full px-4 py-2.5 bg-surface border @error('price') border-red-400 @else border-line @enderror text-sm text-dark placeholder-mid focus:border-dark transition">
                    @error('price')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kuota Harian -->
                <div>
                    <label for="quota" class="block text-xs font-bold text-dark mb-1.5">
                        Kuota Harian <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="quota" name="quota" value="{{ old('quota', $ticket->quota) }}" required min="1" step="1"
                           class="w-full px-4 py-2.5 bg-surface border @error('quota') border-red-400 @else border-line @enderror text-sm text-dark placeholder-mid focus:border-dark transition">
                    @error('quota')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-xs font-bold text-dark mb-1.5">
                    Status Ketersediaan <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-6 pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-sm">
                        <input type="radio" name="status" value="active" {{ old('status', $ticket->status) === 'active' ? 'checked' : '' }}
                               class="text-brand focus:ring-0">
                        <span class="text-dark font-medium">Aktif (Tersedia)</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer text-sm">
                        <input type="radio" name="status" value="inactive" {{ old('status', $ticket->status) === 'inactive' ? 'checked' : '' }}
                               class="text-mid focus:ring-0">
                        <span class="text-mid">Nonaktif</span>
                    </label>
                </div>
                @error('status')
                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="pt-6 border-t border-line flex items-center justify-end gap-3">
                <a href="{{ route('admin.tickets.index') }}"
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
