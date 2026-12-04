@extends('layouts.public')

@section('title', 'Jakarta Wisata — Discover Jakarta. A City Full of Stories')

@section('content')

{{-- ============================================================
     1. HERO — Clean, Photography-led, Bold Typography
     ============================================================ --}}
<section class="relative bg-dark overflow-hidden" style="min-height: 88vh;">

    {{-- Background Image: Sharp, Authentic Jakarta Photo --}}
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1555899434-94d1368aa7af?auto=format&fit=crop&w=1800&q=85"
             alt="Monumen Nasional Jakarta"
             class="w-full h-full object-cover opacity-60">
        {{-- Subtle dark overlay --}}
        <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba(25,25,25,0.2) 0%, rgba(25,25,25,0.4) 50%, rgba(25,25,25,0.85) 100%);"></div>
    </div>

    {{-- Content --}}
    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex flex-col justify-end" style="min-height: 88vh; padding-bottom: 4.5rem;">

        <div class="max-w-2xl space-y-4">
            <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-brand">
                <span class="w-2 h-2 bg-brand" style="background-color:#E76F32;"></span>
                <span>Discover Jakarta — A City Full of Stories</span>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight">
                Temukan Cerita di Setiap Sudut Jakarta.
            </h1>

            <p class="text-sm sm:text-base text-white/75 leading-relaxed max-w-xl">
                Panduan komprehensif destinasi sejarah, ruang budaya, kawasan terbuka hijau, dan rekreasi keluarga di Daerah Khusus Ibukota Jakarta.
            </p>

            <div class="flex flex-wrap gap-3 pt-3">
                <a href="{{ route('destinations.index') }}" class="btn-primary" style="background-color:#E76F32;">
                    <span>Jelajahi Wisata</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="#kategori" class="btn-secondary bg-transparent text-white border-white/30 hover:bg-white/10 hover:border-white/60">
                    Kategori Pilihan
                </a>
            </div>
        </div>

        {{-- Fact Metrics --}}
        <div class="mt-12 flex items-center gap-8 sm:gap-12 border-t border-white/20 pt-6">
            <div>
                <span class="block text-2xl sm:text-3xl font-extrabold text-white">{{ $totalDestinations }}+</span>
                <span class="text-xs text-white/50 font-medium">Destinasi Terdaftar</span>
            </div>
            <div>
                <span class="block text-2xl sm:text-3xl font-extrabold text-white">{{ $categories->count() }}</span>
                <span class="text-xs text-white/50 font-medium">Kategori Pilihan</span>
            </div>
            <div>
                <span class="block text-2xl sm:text-3xl font-extrabold text-white">100%</span>
                <span class="text-xs text-white/50 font-medium">Informasi Resmi</span>
            </div>
        </div>
    </div>
</section>


{{-- ============================================================
     2. CATEGORIES — Horizontal Minimalist List (No AI Pills)
     ============================================================ --}}
<section id="kategori" class="py-16 lg:py-20 bg-surface border-b border-line">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-brand mb-1.5" style="color:#E76F32;">Koleksi Tematik</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-dark tracking-tight">
                    Jelajahi Berdasarkan Kategori
                </h2>
            </div>
            <a href="{{ route('destinations.index') }}" class="text-xs sm:text-sm font-semibold text-mid hover:text-dark transition flex items-center gap-1.5">
                Lihat Semua Kategori <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        @if($categories->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($categories as $cat)
                    <a href="{{ route('destinations.index', ['category' => $cat->slug]) }}"
                       class="group bg-white border border-line p-5 hover:border-brand transition-colors duration-200 flex flex-col justify-between">
                        <div>
                            <span class="block text-[11px] text-mid font-medium mb-2">{{ $cat->destinations_count }} Destinasi</span>
                            <h3 class="font-bold text-dark text-sm sm:text-base group-hover:text-brand transition-colors leading-snug">
                                {{ $cat->name }}
                            </h3>
                        </div>
                        <div class="pt-4 mt-2 border-t border-line flex items-center justify-between text-xs text-mid group-hover:text-dark">
                            <span>Eksplorasi</span>
                            <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-mid group-hover:text-brand transition-colors"></i>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-mid text-sm">Kategori wisata belum tersedia.</p>
        @endif
    </div>
</section>


{{-- ============================================================
     3. FEATURED DESTINATIONS — Asymmetric Curated Showcase
     ============================================================ --}}
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-brand mb-1.5" style="color:#E76F32;">Pilihan Kurasi</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-dark tracking-tight">
                    Temukan Destinasi Pilihan
                </h2>
            </div>
            <a href="{{ route('destinations.index') }}" class="text-xs sm:text-sm font-semibold text-mid hover:text-dark transition flex items-center gap-1.5">
                Semua Destinasi <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        @if($featuredDestinations->count() >= 3)
            @php 
                $main = $featuredDestinations->first(); 
                $rest = $featuredDestinations->slice(1, 2); 
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

                {{-- Left: 1 Dominant Large Card (7 cols) --}}
                <div class="lg:col-span-7">
                    <article class="group bg-white border border-line flex flex-col justify-between h-full hover:border-brand transition-colors duration-200">
                        <div class="overflow-hidden relative bg-surface" style="aspect-ratio: 16/10;">
                            <img src="{{ $main->image_url }}"
                                 alt="{{ $main->name }}"
                                 class="w-full h-full object-cover group-hover:scale-102 transition duration-500">
                            <span class="absolute top-4 left-4 bg-white text-dark text-xs font-bold px-3 py-1 border border-line">
                                {{ $main->category?->name ?? 'Wisata' }}
                            </span>
                        </div>

                        <div class="p-6 flex flex-col justify-between flex-1">
                            <div>
                                <h3 class="text-xl sm:text-2xl font-extrabold text-dark group-hover:text-brand transition-colors leading-tight">
                                    <a href="{{ route('destinations.show', $main->slug) }}">
                                        {{ $main->name }}
                                    </a>
                                </h3>
                                <p class="text-xs sm:text-sm text-mid mt-2 flex items-center gap-1.5 line-clamp-1">
                                    <i data-lucide="map-pin" class="w-4 h-4 shrink-0 text-mid"></i>
                                    <span>{{ $main->address }}</span>
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-line flex items-center justify-between">
                                <div>
                                    <span class="text-[11px] text-mid block">Harga tiket mulai</span>
                                    <span class="text-base font-extrabold text-dark">
                                        @if($main->min_price !== null)
                                            Rp {{ number_format($main->min_price, 0, ',', '.') }}
                                        @else
                                            Gratis / Hubungi Pengelola
                                        @endif
                                    </span>
                                </div>
                                <a href="{{ route('destinations.show', $main->slug) }}"
                                   class="text-xs font-bold text-dark border border-line px-4 py-2 hover:bg-dark hover:text-white hover:border-dark transition-colors">
                                    Detail Destinasi
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                {{-- Right: 2 Stacked Smaller Cards (5 cols) --}}
                <div class="lg:col-span-5 flex flex-col gap-6">
                    @foreach($rest as $dest)
                        <article class="group bg-white border border-line flex-1 flex flex-col sm:flex-row hover:border-brand transition-colors duration-200">
                            <div class="sm:w-44 overflow-hidden bg-surface shrink-0" style="aspect-ratio: 4/3;">
                                <img src="{{ $dest->image_url }}"
                                     alt="{{ $dest->name }}"
                                     class="w-full h-full object-cover group-hover:scale-102 transition duration-500">
                            </div>

                            <div class="p-5 flex flex-col justify-between flex-1">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-brand" style="color:#E76F32;">
                                        {{ $dest->category?->name ?? 'Wisata' }}
                                    </span>
                                    <h3 class="font-bold text-dark text-base mt-1 line-clamp-1 group-hover:text-brand transition-colors">
                                        <a href="{{ route('destinations.show', $dest->slug) }}">{{ $dest->name }}</a>
                                    </h3>
                                    <p class="text-xs text-mid mt-1 line-clamp-1 flex items-center gap-1">
                                        <i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0 text-mid"></i>
                                        <span>{{ $dest->address }}</span>
                                    </p>
                                </div>

                                <div class="mt-4 pt-3 border-t border-line flex items-center justify-between">
                                    <div>
                                        <span class="text-xs font-bold text-dark">
                                            @if($dest->min_price !== null)
                                                Rp {{ number_format($dest->min_price, 0, ',', '.') }}
                                            @else
                                                Gratis / Info
                                            @endif
                                        </span>
                                    </div>
                                    <a href="{{ route('destinations.show', $dest->slug) }}" class="text-xs font-semibold text-mid hover:text-dark">
                                        Lihat &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

        @elseif($featuredDestinations->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredDestinations as $dest)
                    <article class="group bg-white border border-line overflow-hidden hover:border-brand transition-colors">
                        <div class="overflow-hidden" style="aspect-ratio: 16/10;">
                            <img src="{{ $dest->image_url }}" alt="{{ $dest->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-5">
                            <span class="text-[11px] font-bold uppercase text-brand">{{ $dest->category?->name ?? 'Wisata' }}</span>
                            <h3 class="font-bold text-dark mt-1 group-hover:text-brand transition-colors">{{ $dest->name }}</h3>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="py-12 text-center border border-line text-sm text-mid">
                Belum ada data destinasi aktif yang terdaftar.
            </div>
        @endif
    </div>
</section>


{{-- ============================================================
     4. EDITORIAL ESSAY — More Than Just a City
     ============================================================ --}}
<section class="py-16 lg:py-24 bg-surface border-t border-line">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

            {{-- Photo --}}
            <div class="lg:col-span-6 overflow-hidden border border-line bg-white" style="aspect-ratio: 4/3;">
                <img src="https://images.unsplash.com/photo-1596422846543-75c6fc197f07?auto=format&fit=crop&w=1200&q=80"
                     alt="Kawasan Bersejarah Kota Tua Jakarta"
                     class="w-full h-full object-cover">
            </div>

            {{-- Editorial Text --}}
            <div class="lg:col-span-6 space-y-6">
                <span class="text-xs font-bold uppercase tracking-widest text-brand" style="color:#E76F32;">
                    Tentang Jakarta — More Than Just a City
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-dark tracking-tight leading-tight">
                    Lebih dari Sekadar Ibu Kota Metropolitan.
                </h2>

                <div class="space-y-4 text-sm sm:text-base text-mid leading-relaxed">
                    <p>
                        Jakarta menyimpan ribuan memori di setiap sudutnya. Dari deretan fasad kolonial yang kokoh di Kota Tua, monumen kebangsaan yang menjulang gagah, hingga taman kota dan ruang terbuka publik yang hangat menyambut keluarga.
                    </p>
                    <p class="text-mid/80">
                        Sebagai simpul peradaban dan titik temu keberagaman nusantara, Jakarta senantiasa menghadirkan pengalaman baru bagi mereka yang ingin menjelajahi dinamika budaya, seni, dan sejarahnya secara lebih dekat.
                    </p>
                </div>

                <div class="pt-2">
                    <a href="{{ route('destinations.index') }}" class="btn-primary" style="background-color:#E76F32;">
                        <span>Jelajahi Seluruh Destinasi</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ============================================================
     5. EDITORIAL CTA — Your Next Jakarta Story Starts Here
     ============================================================ --}}
<section class="py-20 lg:py-24 bg-dark">
    <div class="max-w-3xl mx-auto px-5 sm:px-8 text-center space-y-5">
        <span class="text-xs font-bold uppercase tracking-widest text-brand" style="color:#E76F32;">
            Rencana Perjalanan
        </span>

        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
            Your Next Jakarta Story Starts Here.
        </h2>

        <p class="text-sm sm:text-base text-white/60 leading-relaxed max-w-xl mx-auto">
            Temukan informasi lengkap tempat wisata, jam buka resmi, rute transportasi, dan panduan tiket untuk hari libur Anda.
        </p>

        <div class="pt-4">
            <a href="{{ route('destinations.index') }}" class="btn-primary inline-flex mx-auto" style="background-color:#E76F32;">
                <span>Mulai Eksplorasi Sekarang</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</section>

@endsection
