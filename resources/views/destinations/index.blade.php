@extends('layouts.public')

@section('title', 'Destinasi Wisata Jakarta — Jakarta Wisata')

@section('content')

{{-- Page Header & Filter Section --}}
<div class="bg-surface border-b border-line py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
        <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-2" style="color:#E76F32;">Katalog Lengkap</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-dark tracking-tight">
                Destinasi Wisata Jakarta
            </h1>
            <p class="text-sm sm:text-base text-mid mt-2 leading-relaxed">
                Temukan tempat wisata menarik di DKI Jakarta lengkap dengan harga tiket, alamat lengkap, dan jam operasional terkini.
            </p>
        </div>

        {{-- Search + Filter Controls --}}
        <div class="mt-8 pt-6 border-t border-line">
            <form action="{{ route('destinations.index') }}" method="GET">
                @if($categorySlug)
                    <input type="hidden" name="category" value="{{ $categorySlug }}">
                @endif
                <div class="flex flex-col sm:flex-row gap-3 max-w-3xl">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-mid pointer-events-none"></i>
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari nama wisata atau lokasi (cth: Monas, TMII, Kota Tua)..."
                               class="w-full pl-10 pr-4 py-3 bg-white border border-line text-sm text-dark placeholder-mid focus:border-dark transition">
                    </div>
                    <button type="submit" class="btn-primary whitespace-nowrap" style="background-color:#E76F32;">
                        <i data-lucide="search" class="w-4 h-4"></i>
                        <span>Cari</span>
                    </button>
                    @if(!empty($search) || !empty($categorySlug))
                        <a href="{{ route('destinations.index') }}" class="btn-secondary whitespace-nowrap">
                            <i data-lucide="x" class="w-4 h-4"></i>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>

            {{-- Category Filter Bar --}}
            <div class="mt-6 flex flex-wrap items-center gap-2">
                <a href="{{ route('destinations.index', array_filter(['search' => $search])) }}"
                   class="px-4 py-2 text-xs font-semibold border transition {{ empty($categorySlug) ? 'bg-dark text-white border-dark' : 'bg-white text-mid border-line hover:border-dark hover:text-dark' }}">
                    Semua Kategori
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('destinations.index', array_filter(['category' => $category->slug, 'search' => $search])) }}"
                       class="px-4 py-2 text-xs font-semibold border transition flex items-center gap-2 {{ $categorySlug === $category->slug ? 'bg-dark text-white border-dark' : 'bg-white text-mid border-line hover:border-dark hover:text-dark' }}">
                        <span>{{ $category->name }}</span>
                        <span class="text-[10px] {{ $categorySlug === $category->slug ? 'text-white/60' : 'text-mid' }} font-mono">
                            {{ $category->destinations_count }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Results Grid --}}
<section class="py-12 lg:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">

        {{-- Meta Count & Clear Filter --}}
        <div class="flex items-center justify-between mb-8 pb-4 border-b border-line">
            <p class="text-sm text-mid">
                Menampilkan <strong class="text-dark font-bold">{{ $destinations->total() }}</strong> destinasi wisata
                @if($selectedCategory)
                    dalam kategori <strong class="text-dark font-bold">"{{ $selectedCategory->name }}"</strong>
                @endif
                @if(!empty($search))
                    dengan kata kunci <strong class="text-dark font-bold">"{{ $search }}"</strong>
                @endif
            </p>
            @if(!empty($search) || !empty($categorySlug))
                <a href="{{ route('destinations.index') }}" class="text-xs font-semibold text-mid hover:text-red-600 flex items-center gap-1 transition">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Hapus Filter</span>
                </a>
            @endif
        </div>

        @if($destinations->isNotEmpty())

            {{-- Clean Rectangular Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($destinations as $destination)
                    <article class="group bg-white border border-line flex flex-col justify-between hover:border-brand transition-colors duration-200">

                        {{-- Destination Image (Natural Aspect Ratio) --}}
                        <div class="overflow-hidden relative bg-surface" style="aspect-ratio: 16/10;">
                            <img src="{{ $destination->image_url }}"
                                 alt="{{ $destination->name }}"
                                 class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-500">
                            <span class="absolute top-3 left-3 bg-white text-dark text-[11px] font-bold px-3 py-1 border border-line">
                                {{ $destination->category?->name ?? 'Wisata' }}
                            </span>
                        </div>

                        {{-- Destination Info --}}
                        <div class="p-6 flex flex-col flex-1 justify-between">
                            <div>
                                <h2 class="font-bold text-lg text-dark group-hover:text-brand transition-colors leading-snug line-clamp-2">
                                    <a href="{{ route('destinations.show', $destination->slug) }}">
                                        {{ $destination->name }}
                                    </a>
                                </h2>

                                <p class="text-xs text-mid mt-2.5 flex items-start gap-1.5 line-clamp-2">
                                    <i data-lucide="map-pin" class="w-4 h-4 text-mid shrink-0 mt-0.5"></i>
                                    <span>{{ $destination->address }}</span>
                                </p>

                                @if($destination->opening_hours)
                                    <p class="text-xs text-mid mt-2 flex items-center gap-1.5">
                                        <i data-lucide="clock" class="w-4 h-4 text-mid shrink-0"></i>
                                        <span>{{ $destination->opening_hours }}</span>
                                    </p>
                                @endif
                            </div>

                            <div class="mt-6 pt-4 border-t border-line flex items-center justify-between">
                                <div>
                                    <span class="text-[11px] text-mid block">Harga tiket mulai</span>
                                    <span class="text-base font-extrabold text-dark">
                                        @if($destination->min_price !== null)
                                            Rp {{ number_format($destination->min_price, 0, ',', '.') }}
                                        @else
                                            Gratis / Info
                                        @endif
                                    </span>
                                </div>
                                <a href="{{ route('destinations.show', $destination->slug) }}"
                                   class="text-xs font-bold text-dark border border-line px-4 py-2 hover:bg-dark hover:text-white hover:border-dark transition-colors">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-12 flex justify-center">
                {{ $destinations->links() }}
            </div>

        @else
            {{-- Clean Empty State --}}
            <div class="py-20 text-center border border-line max-w-lg mx-auto bg-surface p-8">
                <i data-lucide="search-x" class="w-10 h-10 text-mid mx-auto mb-4"></i>
                <h3 class="text-base font-bold text-dark">Destinasi Tidak Ditemukan</h3>
                <p class="text-xs sm:text-sm text-mid mt-2 leading-relaxed">
                    @if(!empty($search) || !empty($categorySlug))
                        Tidak ada tempat wisata yang cocok dengan pencarian Anda. Silakan coba kata kunci lain atau reset filter.
                    @else
                        Saat ini belum ada data destinasi wisata aktif yang tersimpan di sistem.
                    @endif
                </p>
                <div class="mt-6">
                    <a href="{{ route('destinations.index') }}" class="btn-primary" style="background-color:#E76F32;">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        <span>Tampilkan Seluruh Wisata</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
