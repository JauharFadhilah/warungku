<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WarungKu') - Kasir & Manajemen Grosir</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v3 CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        slate: {
                            50: '#F8FAFC',
                            100: '#F1F5F9',
                            200: '#E2E8F0',
                            300: '#CBD5E1',
                            400: '#94A3B8',
                            500: '#64748B',
                            600: '#475569',
                            700: '#334155',
                            800: '#1E293B',
                            900: '#0F172A',
                        }
                    }
                }
            }
        }
    </script>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-red-100 selection:text-red-700 min-h-screen flex flex-col">

    <!-- TOP NAVIGATION BAR -->
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- Kiri: Logo & Navigasi Utama -->
                <div class="flex items-center gap-8">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                        <div class="w-9 h-9 rounded-xl bg-red-600 flex items-center justify-center text-white font-extrabold text-lg shadow-sm shadow-red-600/20 group-hover:bg-red-700 transition">
                            W
                        </div>
                        <div class="flex flex-col">
                            <span class="text-lg font-extrabold tracking-tight leading-none text-slate-900">
                                Warung<span class="text-red-600">Ku</span>
                            </span>
                            <span class="text-[11px] font-medium text-slate-400 tracking-wide mt-0.5">
                                Lumbung Nimas
                            </span>
                        </div>
                    </a>

                    @php
                        $navItems = [
                            ['label' => 'Dashboard', 'route' => 'dashboard', 'url' => '#dashboard', 'active' => request()->routeIs('dashboard')],
                            ['label' => 'Produk & Grosir', 'route' => 'produk.index', 'url' => route('produk.index'), 'active' => request()->routeIs('produk.*')],
                            ['label' => 'Kelola User', 'route' => 'users.index', 'url' => '#users', 'active' => request()->routeIs('users.*')],
                            ['label' => 'Halaman Kasir', 'route' => 'kasir.index', 'url' => '#kasir', 'active' => request()->routeIs('kasir.*')],
                        ];
                    @endphp

                    <nav class="hidden md:flex items-center gap-1">
                        @foreach($navItems as $nav)
                            <a href="{{ $nav['url'] }}"
                               class="px-3.5 py-2 rounded-xl text-sm transition flex items-center gap-1.5 {{ $nav['active']
                                   ? 'font-bold text-red-600 bg-red-50/90 border border-red-100'
                                   : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                <span>{{ $nav['label'] }}</span>
                                @if($nav['label'] === 'Halaman Kasir')
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </div>

                <!-- Kanan: Badge Cabang, Notifikasi, Profil & Logout -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="hidden xl:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100/90 border border-slate-200/70 text-xs font-semibold text-slate-700">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
                        </svg>
                        <span>Cabang Utama - Pasar Baru</span>
                    </div>

                    <button type="button" class="relative p-2 rounded-xl text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition" title="Notifikasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-600 rounded-full ring-2 ring-white"></span>
                    </button>

                    <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                    <div class="flex items-center gap-2.5">
                        <div class="relative">
                            <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=1E293B&color=fff&bold=true" alt="Budi Santoso" class="w-9 h-9 rounded-full object-cover ring-2 ring-slate-100">
                            <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 rounded-full ring-2 ring-white"></span>
                        </div>
                        <div class="hidden sm:flex flex-col text-left">
                            <span class="text-xs font-bold text-slate-800 leading-tight">{{ auth()->user()->name ?? 'Budi Santoso' }}</span>
                            <span class="text-[11px] font-medium text-slate-400">Admin Toko</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="ml-1">
                        @csrf
                        <button type="submit" class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer" title="Keluar">
                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                            <span class="hidden lg:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- KONTEN HALAMAN -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 space-y-6">
        @yield('content')

        <!-- SYSTEM FOOTER -->
        <footer class="pt-2 pb-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
            <div>
                WarungKu Retail &amp; POS Suite • Kasir Pintar &amp; Manajemen Grosir Modern
            </div>
            <div class="flex items-center gap-2 font-medium text-slate-500">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <span>Status: Tersinkronisasi Online</span>
            </div>
        </footer>
    </main>

    @stack('scripts')
</body>
</html>