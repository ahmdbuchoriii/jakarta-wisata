<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Jakarta Wisata') }} — Autentikasi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand': '#E76F32',
                        'dark': '#191919',
                        'mid': '#777777',
                        'surface': '#F7F7F4',
                        'line': '#E8E8E5',
                    },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * { -webkit-font-smoothing: antialiased; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-surface flex flex-col">

    {{-- Top Nav Strip --}}
    <div class="border-b border-line bg-white px-5 py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-1.5 text-sm font-semibold text-mid hover:text-dark transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Beranda
        </a>
        <a href="{{ route('home') }}">
            <span class="font-extrabold text-dark tracking-tight">Jakarta<span class="text-brand">Wisata</span></span>
        </a>
        <a href="{{ route('destinations.index') }}" class="text-sm font-semibold text-mid hover:text-dark transition">Destinasi</a>
    </div>

    {{-- Auth Card --}}
    <div class="flex-1 flex items-center justify-center px-5 py-12">
        <div class="w-full max-w-sm">

            {{-- Brand --}}
            <div class="mb-8 text-center">
                <span class="font-extrabold text-2xl text-dark tracking-tight">Jakarta<span class="text-brand">Wisata</span></span>
                <p class="text-xs text-mid mt-1">Sistem Informasi Wisata DKI Jakarta</p>
            </div>

            {{-- Form Card --}}
            <div class="bg-white border border-line p-8">
                {{ $slot }}
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="text-center text-xs text-mid pb-8">
        &copy; {{ date('Y') }} Jakarta Wisata. Seluruh hak cipta dilindungi.
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>
</body>
</html>
