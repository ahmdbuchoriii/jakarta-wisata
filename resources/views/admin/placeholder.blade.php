@extends('layouts.admin')

@section('title', $title . ' – Panel Admin')
@section('page_title', $title)

@section('content')
    <div class="space-y-6">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition">Dashboard</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-slate-900 font-semibold">{{ $title }}</span>
        </div>

        <!-- Placeholder Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-8 sm:p-12 text-center max-w-2xl mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-orange-50 text-[#FF6B00] flex items-center justify-center mx-auto mb-4">
                <i data-lucide="{{ $icon ?? 'layers' }}" class="w-8 h-8"></i>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 text-[#FF6B00] text-xs font-bold mb-2">
                Fase Selanjutnya: Phase 5 (CRUD Manajemen Data)
            </span>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                {{ $title }}
            </h2>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Halaman dan fungsi CRUD lengkap (tambah, edit, hapus, dan validasi data) untuk modul <strong>{{ $title }}</strong> telah dipersiapkan dan akan dikembangkan secara komprehensif pada <strong>PHASE 5</strong>.
            </p>

            <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-[#FF6B00] transition">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>
        </div>
    </div>
@endsection
