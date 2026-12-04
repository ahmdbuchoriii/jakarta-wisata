<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Jakarta Wisata') }}</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand': {
                            DEFAULT: '#E76F32',
                            hover: '#D05A20',
                            light: '#FDF0E8',
                        },
                        'dark': '#191919',
                        'mid': '#777777',
                        'surface': '#F7F7F4',
                        'line': '#E8E8E5',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * { -webkit-font-smoothing: antialiased; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #191919;
            background-color: #F7F7F4;
        }
    </style>
</head>
<body class="font-sans antialiased bg-surface text-dark min-h-screen flex flex-col justify-between">
    <div>
        @include('layouts.navigation')

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white border-b border-line">
                <div class="max-w-7xl mx-auto py-5 px-5 sm:px-8 lg:px-12">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>

    <!-- User Footer -->
    <footer class="border-t border-line bg-white px-5 sm:px-8 py-5 text-xs text-mid flex flex-col sm:flex-row items-center justify-between gap-2 mt-12">
        <span>&copy; {{ date('Y') }} Jakarta Wisata. Seluruh hak cipta dilindungi.</span>
        <span>Akun Pengguna Terdaftar</span>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
