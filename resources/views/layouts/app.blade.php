<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'WarungKu') - Kasir &amp; Manajemen Grosir</title>

    <!-- Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        [x-cloak] {
            display: none !important;
        }
        body {
            font-family: 'Plus Jakarta Sans', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased selection:bg-red-100 selection:text-red-700 flex flex-col">

    <!-- TOP NAVIGATION BAR -->
    <div class="no-print">
        @include('partials.navbar')
    </div>

    <!-- KONTEN HALAMAN -->
    <main class="flex-1 w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 @yield('main_spacing', 'py-6 space-y-6')">
        @yield('content')
    </main>

    <!-- SYSTEM FOOTER -->
    <footer class="no-print w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-4 border-t border-slate-200/70 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
        <div>
            WarungKu Retail &amp; POS Suite &bull; Kasir Pintar &amp; Manajemen Grosir Modern
        </div>
        <div class="flex flex-wrap items-center justify-center gap-3">
            @hasSection('footer_extra')
                <div class="text-slate-400">
                    @yield('footer_extra')
                </div>
                <span class="hidden sm:inline text-slate-300">&bull;</span>
            @endif
            <div class="flex items-center gap-2 font-medium text-slate-500">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <span>Status: <strong class="font-semibold text-emerald-600">Tersinkronisasi Online</strong></span>
            </div>
        </div>
    </footer>

    @yield('modals')
    @stack('scripts')
</body>
</html>
