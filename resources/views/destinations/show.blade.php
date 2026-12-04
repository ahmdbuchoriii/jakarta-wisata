@extends('layouts.public')

@section('title', $destination->name . ' — Jakarta Wisata')

@section('content')

{{-- Breadcrumb --}}
<div class="border-b border-line py-3.5 bg-surface">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between text-xs text-mid">
        <nav class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-dark transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('destinations.index') }}" class="hover:text-dark transition">Destinasi</a>
            <span>/</span>
            <span class="text-dark font-semibold truncate max-w-[200px]">{{ $destination->name }}</span>
        </nav>
        <a href="{{ route('destinations.index') }}" class="hidden sm:flex items-center gap-1.5 font-semibold hover:text-dark transition">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali
        </a>
    </div>
</div>

{{-- Main Content --}}
<section class="py-12 lg:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">

        {{-- Hero Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">

            {{-- Main Image --}}
            <div class="lg:col-span-7 overflow-hidden" style="aspect-ratio: 4/3;">
                <img src="{{ $destination->image_url }}"
                     alt="{{ $destination->name }}"
                     class="w-full h-full object-cover">
            </div>

            {{-- Overview Sidebar --}}
            <div class="lg:col-span-5 flex flex-col justify-between gap-8">
                <div class="space-y-5">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-2">
                            {{ $destination->category?->name ?? 'Destinasi Wisata' }}
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-dark tracking-tight leading-tight">
                            {{ $destination->name }}
                        </h1>
                    </div>

                    {{-- Key Details --}}
                    <div class="border border-line divide-y divide-line">
                        <div class="flex items-start gap-4 p-4">
                            <i data-lucide="map-pin" class="w-4 h-4 text-brand shrink-0 mt-0.5"></i>
                            <div>
                                <span class="text-[11px] font-bold text-mid uppercase tracking-wider block mb-0.5">Alamat</span>
                                <p class="text-sm text-dark font-medium">{{ $destination->address }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-4">
                            <i data-lucide="clock" class="w-4 h-4 text-brand shrink-0 mt-0.5"></i>
                            <div>
                                <span class="text-[11px] font-bold text-mid uppercase tracking-wider block mb-0.5">Jam Operasional</span>
                                <p class="text-sm text-dark font-medium">{{ $destination->opening_hours ?? 'Hubungi pengelola' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-4">
                            <i data-lucide="tag" class="w-4 h-4 text-brand shrink-0 mt-0.5"></i>
                            <div>
                                <span class="text-[11px] font-bold text-mid uppercase tracking-wider block mb-0.5">Kategori</span>
                                <p class="text-sm text-dark font-medium">{{ $destination->category?->name ?? 'Umum' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Back Button --}}
                <a href="{{ route('destinations.index') }}" class="btn-secondary w-full justify-center">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali ke Daftar Wisata
                </a>
            </div>
        </div>

        {{-- Content + Ticket Section --}}
        <div class="mt-16 grid grid-cols-1 lg:grid-cols-12 gap-10">

            {{-- Description --}}
            <div class="lg:col-span-7 space-y-6">
                <h2 class="text-xl font-bold text-dark border-b border-line pb-4">Tentang {{ $destination->name }}</h2>
                <div class="text-sm text-mid leading-relaxed whitespace-pre-line">{{ $destination->description }}</div>

                {{-- Notice --}}
                <div class="border-l-2 border-brand pl-4 py-1">
                    <p class="text-xs text-mid leading-relaxed">
                        <strong class="text-dark font-bold">Tips Pengunjung:</strong> Periksa jam operasional dan hari buka sebelum berkunjung. Harga tiket dapat berubah sesuai kebijakan pengelola wisata resmi.
                    </p>
                </div>
            </div>

            {{-- Ticket Box --}}
            <div class="lg:col-span-5">
                <div class="border border-line p-6 sticky top-24 space-y-5">
                    <div class="border-b border-line pb-4">
                        <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Tarif Masuk</span>
                        <h3 class="text-lg font-extrabold text-dark">Informasi Harga Tiket</h3>
                    </div>

                    @if($destination->activeTickets->isNotEmpty())
                        <div class="space-y-2">
                            @foreach($destination->activeTickets as $ticket)
                                <div class="flex items-center justify-between py-3 border-b border-line last:border-0">
                                    <div>
                                        <span class="text-sm font-bold text-dark capitalize">Tiket {{ $ticket->ticket_type }}</span>
                                        <span class="block text-xs text-mid">Sisa Kuota: {{ number_format($ticket->quota, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-base font-extrabold text-dark">Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
                                        <span class="block text-[11px] text-mid">/ orang</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-3">
                            @auth
                                <a href="{{ route('orders.create', $destination->slug) }}" class="btn-primary w-full justify-center">
                                    <i data-lucide="ticket" class="w-4 h-4"></i>
                                    Pesan Tiket Sekarang
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-primary w-full justify-center">
                                    <i data-lucide="log-in" class="w-4 h-4"></i>
                                    Login untuk Memesan Tiket
                                </a>
                            @endauth
                        </div>
                    @else
                        <div class="py-6 text-center border border-line">
                            <p class="text-sm text-mid">Informasi tiket belum tersedia untuk destinasi ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Related Destinations --}}
        @if($relatedDestinations->isNotEmpty())
            <div class="mt-20 pt-12 border-t border-line">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-brand mb-1">Kategori Serupa</p>
                        <h3 class="text-xl font-extrabold text-dark">Destinasi Terkait</h3>
                    </div>
                    <a href="{{ route('destinations.index', ['category' => $destination->category?->slug]) }}"
                       class="text-sm font-semibold text-mid hover:text-dark transition flex items-center gap-1.5">
                        Lihat Kategori <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($relatedDestinations as $related)
                        <a href="{{ route('destinations.show', $related->slug) }}"
                           class="group bg-white border border-line hover:border-brand transition-colors">
                            <div class="overflow-hidden" style="aspect-ratio: 4/3;">
                                <img src="{{ $related->image_url }}" alt="{{ $related->name }}"
                                     class="w-full h-full object-cover group-hover:scale-103 transition duration-500">
                            </div>
                            <div class="p-4">
                                <span class="text-[11px] font-bold text-brand uppercase">{{ $related->category?->name }}</span>
                                <h4 class="font-bold text-dark text-sm mt-1 line-clamp-1 group-hover:text-brand transition-colors">{{ $related->name }}</h4>
                                <p class="text-xs text-mid mt-1">
                                    @if($related->min_price !== null)
                                        Rp {{ number_format($related->min_price, 0, ',', '.') }}
                                    @else
                                        Info Tiket
                                    @endif
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
