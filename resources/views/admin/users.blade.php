<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kelola Pengguna Sistem &amp; Staf - WarungKu</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex flex-col" style="font-family: 'Plus Jakarta Sans', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;">

    @php
        $avatarPalettes = [
            'red' => ['bg' => '#FEE2E2', 'shirt' => '#DC2626', 'skin' => '#F1C27D', 'hair' => '#1E293B'],
            'amber' => ['bg' => '#FEF3C7', 'shirt' => '#D97706', 'skin' => '#E0AC69', 'hair' => '#27272A'],
            'blue' => ['bg' => '#DBEAFE', 'shirt' => '#2563EB', 'skin' => '#F1C27D', 'hair' => '#0F172A'],
            'rose' => ['bg' => '#FFE4E6', 'shirt' => '#E11D48', 'skin' => '#C68642', 'hair' => '#1E293B'],
            'emerald' => ['bg' => '#D1FAE5', 'shirt' => '#059669', 'skin' => '#F1C27D', 'hair' => '#334155'],
            'indigo' => ['bg' => '#E0E7FF', 'shirt' => '#4F46E5', 'skin' => '#E0AC69', 'hair' => '#18181B'],
        ];
    @endphp

    <!-- 1. Top Navigation Bar (Header Utama) -->
    <header class="bg-white border-b border-slate-100 sticky top-0 z-30">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-4">
                <!-- Kiri: Logo + Menu Navigasi Utama -->
                <div class="flex items-center gap-6 lg:gap-8">
                    <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}" class="flex items-center gap-3 shrink-0 group">
                        <span class="w-9 h-9 rounded-xl bg-red-600 text-white flex items-center justify-center shadow-sm shadow-red-500/25 group-hover:bg-red-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                            </svg>
                        </span>
                        <div class="leading-tight">
                            <span class="block text-base font-extrabold tracking-tight text-slate-900">
                                Warung<span class="text-red-600">Ku</span>
                            </span>
                            <span class="block text-[11px] font-medium text-slate-400">Lumbung Nimas</span>
                        </div>
                    </a>

                    <span class="hidden md:block h-6 w-px bg-slate-200" aria-hidden="true"></span>

                    <!-- Menu Navigasi Utama -->
                    <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-6 text-sm">
                        <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"
                           class="py-5 font-medium text-slate-500 hover:text-slate-800 transition-colors">
                            Dashboard
                        </a>
                        <a href="#"
                           class="py-5 font-medium text-slate-500 hover:text-slate-800 transition-colors">
                            Produk &amp; Grosir
                        </a>
                        <a href="{{ route('admin.users.index') }}"
                           aria-current="page"
                           class="relative py-5 font-bold text-slate-900 after:content-[''] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-red-600 after:rounded-full">
                            Kelola User
                        </a>
                        <a href="#"
                           class="py-5 font-medium text-slate-500 hover:text-slate-800 transition-colors">
                            Halaman Kasir
                        </a>
                    </nav>
                </div>

                <!-- Kanan Navigasi -->
                <div class="flex items-center gap-2.5 sm:gap-3.5">
                    <!-- Badge / Dropdown Cabang -->
                    <div class="relative hidden sm:block">
                        <button type="button"
                                id="branchDropdownBtn"
                                aria-expanded="false"
                                aria-haspopup="true"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-700 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
                            </svg>
                            <span id="activeBranchLabel">{{ $currentUser['branch'] }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div id="branchDropdownMenu" class="hidden absolute right-0 mt-2 w-60 bg-white border border-slate-100 rounded-2xl shadow-lg py-1.5 z-40">
                            <div class="px-3.5 py-2 border-b border-slate-100">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pilih Cabang Aktif</p>
                            </div>
                            @foreach ($branches as $branchName)
                                <button type="button"
                                        data-nav-branch="{{ $branchName }}"
                                        class="w-full text-left px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-red-50 hover:text-red-600 flex items-center justify-between transition cursor-pointer">
                                    <span>{{ $branchName }}</span>
                                    @if ($branchName === $currentUser['branch'])
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Ikon Notifikasi (Lonceng) -->
                    <div class="relative">
                        <button type="button"
                                id="notificationBtn"
                                aria-label="Notifikasi sistem"
                                aria-expanded="false"
                                class="relative p-2 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            <span id="notificationDot" class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-600 ring-2 ring-white"></span>
                        </button>

                        <div id="notificationMenu" class="hidden absolute right-0 mt-2 w-80 bg-white border border-slate-100 rounded-2xl shadow-lg overflow-hidden z-40">
                            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-800">Aktivitas &amp; Keamanan</span>
                                <span class="text-[11px] font-semibold text-red-600 bg-red-50 px-2 py-0.5 rounded-full">{{ count($notifications) }} Baru</span>
                            </div>
                            <div class="divide-y divide-slate-100 max-h-64 overflow-y-auto">
                                @foreach ($notifications as $notif)
                                    <div class="px-4 py-3 hover:bg-slate-50 transition">
                                        <p class="text-xs font-semibold text-slate-800">{{ $notif['title'] }}</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $notif['detail'] }}</p>
                                        <p class="text-[10px] text-slate-400 mt-1">{{ $notif['time'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Profil User Ringkas -->
                    <div class="flex items-center gap-2.5 pl-1 sm:pl-2">
                        <div class="w-9 h-9 rounded-full overflow-hidden ring-2 ring-red-100 bg-red-50 shrink-0" aria-hidden="true">
                            <svg viewBox="0 0 40 40" class="w-full h-full">
                                <rect width="40" height="40" fill="#FEE2E2" />
                                <circle cx="20" cy="15" r="7" fill="#F1C27D" />
                                <path d="M13 14c0-5 3-8 7-8s7 3 7 8c-1.5-2-4-3-7-3s-5.5 1-7 3Z" fill="#1E293B" />
                                <path d="M7 39c1-7 6-11 13-11s12 4 13 11" fill="#DC2626" />
                            </svg>
                        </div>
                        <div class="hidden sm:block leading-tight">
                            <p class="text-xs font-bold text-slate-800">{{ $currentUser['name'] }}</p>
                            <p class="text-[11px] font-semibold text-red-600">{{ $currentUser['role'] }}</p>
                        </div>
                    </div>

                    <!-- Link Keluar (Logout) -->
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-semibold text-red-600 hover:text-red-700 hover:bg-red-50 transition cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>
                                <span class="hidden lg:inline">Keluar (Logout)</span>
                            </button>
                        </form>
                    @else
                        <button type="button"
                                id="logoutDemoBtn"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-semibold text-red-600 hover:text-red-700 hover:bg-red-50 transition cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span class="hidden lg:inline">Keluar (Logout)</span>
                        </button>
                    @endif

                    <!-- Mobile Menu Toggle -->
                    <button type="button"
                            id="mobileNavToggle"
                            aria-label="Menu navigasi"
                            class="md:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <nav id="mobileNavMenu" aria-label="Navigasi Mobile" class="hidden md:hidden border-t border-slate-100 py-3 space-y-1 text-sm">
                <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}" class="block px-3 py-2 rounded-xl font-medium text-slate-600 hover:bg-slate-50">Dashboard</a>
                <a href="#" class="block px-3 py-2 rounded-xl font-medium text-slate-600 hover:bg-slate-50">Produk &amp; Grosir</a>
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-xl font-bold text-red-600 bg-red-50">Kelola User</a>
                <a href="#" class="block px-3 py-2 rounded-xl font-medium text-slate-600 hover:bg-slate-50">Halaman Kasir</a>
            </nav>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 w-full max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 py-7 space-y-6">

        <!-- 2. Page Header & Tombol Aksi -->
        <section class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 tracking-wider uppercase mb-1.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                    <span>AKSES &amp; KEAMANAN KASIR POS</span>
                </div>
                <h1 class="font-bold text-2xl sm:text-3xl text-slate-800 tracking-tight">
                    Kelola Pengguna Sistem &amp; Staf
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Atur otorisasi kasir, penempatan cabang toko, dan keamanan login staf WarungKu secara terpusat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('admin.users.access-log') }}"
                   id="downloadLogBtn"
                   class="inline-flex items-center gap-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold py-2.5 px-4 rounded-xl text-sm transition shadow-2xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Unduh Log Akses</span>
                </a>

                <button type="button"
                        id="openAddStaffModal"
                        class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-md shadow-red-500/20 text-sm transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.1" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                    </svg>
                    <span>+ Tambah Staf Baru</span>
                </button>
            </div>
        </section>

        <!-- 3. Grid 3 Kartu Ringkasan Metric (Top Metrics) -->
        <section aria-label="Ringkasan Metrik Pengguna" class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Card 1: Total Staf Aktif -->
            <article class="bg-white border border-slate-100 rounded-2xl shadow-sm p-6 relative overflow-hidden">
                <div class="pointer-events-none absolute -bottom-7 -right-7 w-28 h-28 rounded-full bg-slate-50" aria-hidden="true"></div>
                <div class="relative flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">TOTAL STAF AKTIF</p>
                        <div class="mt-2.5 flex items-baseline gap-2">
                            <span id="metricActiveCount" class="text-3xl font-extrabold text-slate-900 tabular-nums">{{ $metrics['active_staff'] }}</span>
                            <span class="text-sm font-medium text-slate-500">Orang</span>
                        </div>
                    </div>
                    <div class="w-11 h-11 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="relative mt-5 flex items-center gap-1.5 text-xs text-emerald-600 font-medium">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>100% verifikasi identitas toko</span>
                </div>
            </article>

            <!-- Card 2: Akun Kasir POS -->
            <article class="bg-white border border-slate-100 rounded-2xl shadow-sm p-6 relative overflow-hidden">
                <div class="pointer-events-none absolute -bottom-7 -right-7 w-28 h-28 rounded-full bg-slate-50" aria-hidden="true"></div>
                <div class="relative flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">AKUN KASIR POS</p>
                        <div class="mt-2.5 flex items-baseline gap-2">
                            <span id="metricCashierCount" class="text-3xl font-extrabold text-slate-900 tabular-nums">{{ $metrics['cashier_accounts'] }}</span>
                            <span class="text-sm font-medium text-slate-500">Staf Bertugas</span>
                        </div>
                    </div>
                    <div class="w-11 h-11 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h14.25c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125H4.875A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h14.25c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125H4.875a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM7.5 7.125h.008v.008H7.5v-.008Zm3 0h6" />
                        </svg>
                    </div>
                </div>
                <div class="relative mt-5 flex items-center gap-2 text-xs text-slate-500">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <span>Sesi Kasir: {{ $metrics['active_terminals'] }} Terminal Aktif</span>
                </div>
            </article>

            <!-- Card 3: Administrator Cabang -->
            <article class="bg-white border border-slate-100 rounded-2xl shadow-sm p-6 relative overflow-hidden">
                <div class="pointer-events-none absolute -bottom-7 -right-7 w-28 h-28 rounded-full bg-slate-50" aria-hidden="true"></div>
                <div class="relative flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">ADMINISTRATOR CABANG</p>
                        <div class="mt-2.5 flex items-baseline gap-2">
                            <span id="metricAdminCount" class="text-3xl font-extrabold text-slate-900 tabular-nums">{{ $metrics['branch_admins'] }}</span>
                            <span class="text-sm font-medium text-slate-500">Admin Toko</span>
                        </div>
                    </div>
                    <div class="w-11 h-11 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </div>
                </div>
                <div class="relative mt-5 flex items-center gap-1.5 text-xs text-slate-500">
                    <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    <span>Akses penuh laporan &amp; gudang</span>
                </div>
            </article>
        </section>

        <!-- 4. Bar Filter & Pencarian (Filter & Search Toolbar) -->
        <section aria-label="Filter dan Pencarian Staf" class="bg-white border border-slate-100 rounded-2xl shadow-sm p-4">
            <form method="GET" action="{{ route('admin.users.index') }}" id="filterForm" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
                <!-- Input Pencarian (Kiri) -->
                <div class="relative flex-1 lg:max-w-md">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>
                    <input type="text"
                           name="search"
                           id="staffSearchInput"
                           value="{{ $filters['search'] }}"
                           placeholder="Cari nama, email, WhatsApp..."
                           class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50/70 border border-slate-200 rounded-xl text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400 transition">
                </div>

                <!-- Filter Role (Tengah) & Filter Cabang (Kanan) -->
                <div class="flex flex-wrap items-center justify-between lg:justify-end gap-3">
                    <input type="hidden" name="role" id="roleFilterInput" value="{{ $filters['role'] }}">

                    <div role="group" aria-label="Filter Peran" class="inline-flex flex-wrap items-center gap-1.5">
                        <button type="button"
                                data-role-filter="all"
                                class="role-filter-btn px-3.5 py-2 rounded-xl text-xs transition cursor-pointer {{ $filters['role'] === 'all' ? 'bg-red-50 text-red-600 font-semibold border border-red-200' : 'bg-slate-100 text-slate-600 font-medium border border-transparent hover:bg-slate-200/70' }}">
                            Semua Peran
                        </button>
                        <button type="button"
                                data-role-filter="kasir"
                                class="role-filter-btn px-3.5 py-2 rounded-xl text-xs transition cursor-pointer {{ $filters['role'] === 'kasir' ? 'bg-red-50 text-red-600 font-semibold border border-red-200' : 'bg-slate-100 text-slate-600 font-medium border border-transparent hover:bg-slate-200/70' }}">
                            Kasir POS
                        </button>
                        <button type="button"
                                data-role-filter="admin"
                                class="role-filter-btn px-3.5 py-2 rounded-xl text-xs transition cursor-pointer {{ $filters['role'] === 'admin' ? 'bg-red-50 text-red-600 font-semibold border border-red-200' : 'bg-slate-100 text-slate-600 font-medium border border-transparent hover:bg-slate-200/70' }}">
                            Admin Cabang
                        </button>
                    </div>

                    <!-- Filter Cabang (Kanan) -->
                    <div class="relative">
                        <select name="branch"
                                id="branchFilterSelect"
                                aria-label="Filter Cabang Toko"
                                class="appearance-none bg-white border border-slate-200 rounded-xl pl-3.5 pr-9 py-2 text-xs sm:text-sm font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400 transition cursor-pointer">
                            <option value="all" {{ $filters['branch'] === 'all' ? 'selected' : '' }}>Semua Cabang Toko</option>
                            @foreach ($branches as $branchName)
                                <option value="{{ $branchName }}" {{ $filters['branch'] === $branchName ? 'selected' : '' }}>{{ $branchName }}</option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </span>
                    </div>
                </div>
            </form>
        </section>

        <!-- 5. Tabel Daftar Pengguna & 6. Pagination -->
        <section aria-label="Daftar Pengguna Sistem" class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th scope="col" class="py-3.5 px-6 whitespace-nowrap">NAMA LENGKAP &amp; PROFIL</th>
                            <th scope="col" class="py-3.5 px-6 whitespace-nowrap">KONTAK LOGIN &amp; WA</th>
                            <th scope="col" class="py-3.5 px-6 whitespace-nowrap">ROLE HAK AKSES</th>
                            <th scope="col" class="py-3.5 px-6 whitespace-nowrap">CABANG PENUGASAN</th>
                            <th scope="col" class="py-3.5 px-6 whitespace-nowrap">STATUS</th>
                            <th scope="col" class="py-3.5 px-6 text-right whitespace-nowrap">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="staffTableBody" class="divide-y divide-slate-100 text-sm">
                        @foreach ($users as $user)
                            @php
                                $palette = $avatarPalettes[$user['avatar_theme']] ?? $avatarPalettes['red'];
                            @endphp
                            <tr class="staff-row hover:bg-slate-50/70 transition-colors"
                                data-id="{{ $user['id'] }}"
                                data-staff-code="{{ $user['staff_code'] }}"
                                data-name="{{ $user['name'] }}"
                                data-joined-at="{{ $user['joined_at'] }}"
                                data-email="{{ $user['email'] }}"
                                data-whatsapp="{{ $user['whatsapp'] }}"
                                data-role-key="{{ $user['role_key'] }}"
                                data-role-label="{{ $user['role_label'] }}"
                                data-branch="{{ $user['branch'] }}"
                                data-status="{{ $user['status'] }}">
                                <!-- 1. Nama & Profil -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-slate-100 shrink-0">
                                            <svg viewBox="0 0 40 40" class="w-full h-full" aria-hidden="true">
                                                <rect width="40" height="40" fill="{{ $palette['bg'] }}" />
                                                <circle cx="20" cy="15" r="7" fill="{{ $palette['skin'] }}" />
                                                <path d="M13 14c0-5 3-8 7-8s7 3 7 8c-1.5-2-4-3-7-3s-5.5 1-7 3Z" fill="{{ $palette['hair'] }}" />
                                                <path d="M7 39c1-7 6-11 13-11s12 4 13 11" fill="{{ $palette['shirt'] }}" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="staff-name font-bold text-slate-800 leading-snug">{{ $user['name'] }}</p>
                                            <p class="staff-meta text-xs text-slate-400 mt-0.5">
                                                ID: {{ $user['staff_code'] }} &bull; Bergabung {{ $user['joined_at'] }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- 2. Kontak Login & WA -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <p class="staff-email font-medium text-slate-700 text-sm">{{ $user['email'] }}</p>
                                    <p class="staff-wa inline-flex items-center gap-1.5 text-xs text-slate-500 mt-0.5">
                                        <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.391c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2Zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-.984-.328-1.703-.641-2.984-1.297-4.938-4.313-5.094-4.516-.141-.203-1.219-1.625-1.219-3.094 0-1.469.766-2.188 1.047-2.484.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.313.391-.453.516-.141.141-.297.297-.125.594.172.297.766 1.266 1.656 2.047 1.141 1.016 2.094 1.328 2.391 1.484.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.156.266.094 1.719.813 2.016.953.297.141.5.219.563.344.078.125.078.734-.172 1.438Z" />
                                        </svg>
                                        <span>{{ $user['whatsapp'] }}</span>
                                    </p>
                                </td>

                                <!-- 3. Role Hak Akses -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    @if ($user['role_key'] === 'admin')
                                        <span class="role-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-600 border border-red-100">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                            </svg>
                                            <span>Administrator Cabang</span>
                                        </span>
                                    @else
                                        <span class="role-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 border border-blue-100">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h14.25c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125H4.875A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h14.25c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125H4.875a1.125 1.125 0 0 1-1.125-1.125v-4.5Z" />
                                            </svg>
                                            <span>Kasir POS</span>
                                        </span>
                                    @endif
                                </td>

                                <!-- 4. Cabang Penugasan -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="staff-branch inline-flex items-center gap-2 text-sm font-medium text-slate-600">
                                        <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614" />
                                        </svg>
                                        <span>{{ $user['branch'] }}</span>
                                    </span>
                                </td>

                                <!-- 5. Status -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    @if ($user['status'] === 'Aktif')
                                        <span class="status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Aktif</span>
                                        </span>
                                    @else
                                        <span class="status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            <span>Nonaktif</span>
                                        </span>
                                    @endif
                                </td>

                                <!-- 6. Aksi -->
                                <td class="py-4 px-6 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button type="button"
                                                data-action="edit"
                                                title="Edit Staf"
                                                aria-label="Edit {{ $user['name'] }}"
                                                class="p-2 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                            </svg>
                                        </button>

                                        <button type="button"
                                                data-action="reset-password"
                                                title="Reset Password"
                                                aria-label="Reset Password {{ $user['name'] }}"
                                                class="p-2 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                                            </svg>
                                        </button>

                                        <button type="button"
                                                data-action="delete"
                                                title="Hapus Staf"
                                                aria-label="Hapus {{ $user['name'] }}"
                                                class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        <!-- Empty State Dinamis untuk Pencarian/Filter -->
                        <tr id="emptySearchRow" class="{{ count($users) > 0 ? 'hidden' : '' }}">
                            <td colspan="6" class="py-12 px-6 text-center">
                                <div class="max-w-sm mx-auto space-y-2">
                                    <p class="text-sm font-semibold text-slate-700">Pengguna tidak ditemukan</p>
                                    <p class="text-xs text-slate-400">Coba ubah kata kunci pencarian, peran, atau cabang toko yang dipilih.</p>
                                    <button type="button"
                                            id="resetFiltersBtn"
                                            class="mt-2 inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition cursor-pointer">
                                        Reset Filter
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- 6. Pagination -->
            <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white">
                <p id="paginationSummary" class="text-xs text-slate-500">
                    Menampilkan <span id="visibleCount" class="font-semibold text-slate-700">{{ count($users) }}</span> dari <span id="totalCount" class="font-semibold text-slate-700">{{ $totalRegistered }}</span> pengguna terdaftar
                </p>

                <nav aria-label="Navigasi halaman pengguna" class="inline-flex items-center gap-1.5">
                    <button type="button"
                            disabled
                            class="px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-xs font-medium text-slate-400 cursor-not-allowed">
                        Sebelumnya
                    </button>
                    <button type="button"
                            aria-current="page"
                            class="w-8 h-8 rounded-lg bg-red-600 text-white text-xs font-bold flex items-center justify-center shadow-xs">
                        1
                    </button>
                    <button type="button"
                            disabled
                            class="px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-xs font-medium text-slate-400 cursor-not-allowed">
                        Selanjutnya
                    </button>
                </nav>
            </div>
        </section>

    </main>

    <!-- System Footer (Luar Container) -->
    <footer class="w-full max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <p class="text-xs text-slate-400">
            WarungKu Retail &amp; POS Suite &bull; Kasir Pintar &amp; Manajemen Grosir Modern
        </p>
        <div class="inline-flex items-center gap-2 text-xs text-slate-500">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            <span>Status: <strong class="font-semibold text-emerald-600">Tersinkronisasi Online</strong></span>
        </div>
    </footer>

    <!-- Modal Tambah / Edit Staf -->
    <div id="staffModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/45 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="staffModalTitle">
        <div class="bg-white border border-slate-100 rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 id="staffModalTitle" class="text-base font-bold text-slate-800">Tambah Staf Baru</h2>
                    <p id="staffModalSubtitle" class="text-xs text-slate-400 mt-0.5">Lengkapi profil, peran akses POS, dan cabang penugasan.</p>
                </div>
                <button type="button" data-close-modal="staffModal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer" aria-label="Tutup modal">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form id="staffForm" class="p-6 space-y-4">
                <input type="hidden" id="formStaffId">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="formStaffName" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" id="formStaffName" required placeholder="Contoh: Rina Marlina"
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400">
                    </div>
                    <div>
                        <label for="formStaffCode" class="block text-xs font-semibold text-slate-700 mb-1.5">ID Staf</label>
                        <input type="text" id="formStaffCode" required placeholder="STF-012"
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="formStaffEmail" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Login</label>
                        <input type="email" id="formStaffEmail" required placeholder="nama@warungku.id"
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400">
                    </div>
                    <div>
                        <label for="formStaffWhatsapp" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor WhatsApp</label>
                        <input type="text" id="formStaffWhatsapp" required placeholder="+62 812-0000-0000"
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="formStaffRole" class="block text-xs font-semibold text-slate-700 mb-1.5">Role Hak Akses</label>
                        <select id="formStaffRole" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400">
                            <option value="kasir">Kasir POS</option>
                            <option value="admin">Administrator Cabang</option>
                        </select>
                    </div>
                    <div>
                        <label for="formStaffBranch" class="block text-xs font-semibold text-slate-700 mb-1.5">Cabang Penugasan</label>
                        <select id="formStaffBranch" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400">
                            @foreach ($branches as $branchName)
                                <option value="{{ $branchName }}">{{ $branchName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="formStaffStatus" class="block text-xs font-semibold text-slate-700 mb-1.5">Status Akun</label>
                        <select id="formStaffStatus" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div id="formPasswordWrapper">
                        <label for="formStaffPassword" class="block text-xs font-semibold text-slate-700 mb-1.5">PIN / Kata Sandi Awal</label>
                        <input type="password" id="formStaffPassword" placeholder="Minimal 6 karakter"
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal="staffModal"
                            class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold shadow-sm shadow-red-500/20 transition cursor-pointer">
                        Simpan Data Staf
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Reset Password -->
    <div id="resetPasswordModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/45 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="resetModalTitle">
        <div class="bg-white border border-slate-100 rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 id="resetModalTitle" class="text-base font-bold text-slate-800">Reset Kata Sandi Staf</h2>
                <button type="button" data-close-modal="resetPasswordModal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer" aria-label="Tutup modal">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <form id="resetPasswordForm" class="p-6 space-y-4">
                <p class="text-xs text-slate-500 leading-relaxed">
                    Buat kata sandi sementara untuk <strong id="resetTargetName" class="text-slate-800"></strong> (<span id="resetTargetEmail" class="text-slate-700"></span>). Staf wajib mengganti sandi saat login berikutnya.
                </p>
                <div>
                    <label for="tempPasswordInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Sementara</label>
                    <div class="flex gap-2">
                        <input type="text" id="tempPasswordInput" value="WarungKu#2026" required
                               class="flex-1 px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl font-mono focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-400">
                        <button type="button" id="generateTempPassBtn"
                                class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition cursor-pointer">
                            Acak
                        </button>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal="resetPasswordModal"
                            class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition cursor-pointer">
                        Terapkan Sandi Baru
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteStaffModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/45 backdrop-blur-[1px]" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
        <div class="bg-white border border-slate-100 rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="p-6 space-y-4">
                <div class="w-11 h-11 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                </div>
                <div>
                    <h2 id="deleteModalTitle" class="text-base font-bold text-slate-800">Hapus Akses Pengguna?</h2>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Akses login kasir dan riwayat sesi aktif milik <strong id="deleteTargetName" class="text-slate-800"></strong> akan dicabut dari sistem WarungKu.
                    </p>
                </div>
                <div class="pt-2 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal="deleteStaffModal"
                            class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button" id="confirmDeleteBtn"
                            class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition cursor-pointer">
                        Ya, Hapus Staf
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toastBanner" class="hidden fixed bottom-5 right-5 z-50 max-w-sm bg-slate-900 text-white px-4 py-3 rounded-xl shadow-lg flex items-center gap-3 text-xs font-medium">
        <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
        <span id="toastMessage">Perubahan berhasil disimpan.</span>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('staffSearchInput');
            const roleFilterInput = document.getElementById('roleFilterInput');
            const roleFilterBtns = document.querySelectorAll('.role-filter-btn');
            const branchFilterSelect = document.getElementById('branchFilterSelect');
            const tableBody = document.getElementById('staffTableBody');
            const emptySearchRow = document.getElementById('emptySearchRow');
            const visibleCountEl = document.getElementById('visibleCount');
            const totalCountEl = document.getElementById('totalCount');

            const metricActiveCount = document.getElementById('metricActiveCount');
            const metricCashierCount = document.getElementById('metricCashierCount');
            const metricAdminCount = document.getElementById('metricAdminCount');

            const branchDropdownBtn = document.getElementById('branchDropdownBtn');
            const branchDropdownMenu = document.getElementById('branchDropdownMenu');
            const activeBranchLabel = document.getElementById('activeBranchLabel');
            const notificationBtn = document.getElementById('notificationBtn');
            const notificationMenu = document.getElementById('notificationMenu');
            const mobileNavToggle = document.getElementById('mobileNavToggle');
            const mobileNavMenu = document.getElementById('mobileNavMenu');

            const staffModal = document.getElementById('staffModal');
            const staffForm = document.getElementById('staffForm');
            const resetPasswordModal = document.getElementById('resetPasswordModal');
            const resetPasswordForm = document.getElementById('resetPasswordForm');
            const deleteStaffModal = document.getElementById('deleteStaffModal');
            const toastBanner = document.getElementById('toastBanner');
            const toastMessage = document.getElementById('toastMessage');

            let activeRole = roleFilterInput ? roleFilterInput.value : 'all';
            let editingRow = null;
            let resetTargetRow = null;
            let deleteTargetRow = null;
            let toastTimer = null;

            const staffRowTemplate = tableBody.querySelector('tr.staff-row')?.cloneNode(true) || null;

            const showToast = (msg) => {
                toastMessage.textContent = msg;
                toastBanner.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => {
                    toastBanner.classList.add('hidden');
                }, 3200);
            };

            const getStaffRows = () => Array.from(tableBody.querySelectorAll('tr.staff-row'));

            const updateMetrics = () => {
                const rows = getStaffRows();
                const activeCount = rows.filter((r) => r.dataset.status === 'Aktif').length;
                const cashierCount = rows.filter((r) => r.dataset.roleKey === 'kasir').length;
                const adminCount = rows.filter((r) => r.dataset.roleKey === 'admin').length;

                metricActiveCount.textContent = activeCount;
                metricCashierCount.textContent = cashierCount;
                metricAdminCount.textContent = adminCount;
                totalCountEl.textContent = rows.length;
            };

            const applyFilters = () => {
                const query = (searchInput.value || '').trim().toLowerCase();
                const selectedBranch = branchFilterSelect.value;
                const rows = getStaffRows();
                let visible = 0;

                rows.forEach((row) => {
                    const roleKey = row.dataset.roleKey;
                    const branch = row.dataset.branch;
                    const haystack = [
                        row.dataset.name,
                        row.dataset.email,
                        row.dataset.whatsapp,
                        row.dataset.staffCode,
                    ].join(' ').toLowerCase();

                    const matchesRole = activeRole === 'all' || roleKey === activeRole;
                    const matchesBranch = selectedBranch === 'all' || branch === selectedBranch;
                    const matchesQuery = query === '' || haystack.includes(query);

                    const show = matchesRole && matchesBranch && matchesQuery;
                    row.classList.toggle('hidden', !show);
                    if (show) visible += 1;
                });

                visibleCountEl.textContent = visible;
                emptySearchRow.classList.toggle('hidden', visible > 0);
            };

            const setActiveRoleButton = (role) => {
                activeRole = role;
                roleFilterInput.value = role;
                roleFilterBtns.forEach((btn) => {
                    const isActive = btn.dataset.roleFilter === role;
                    btn.className = isActive
                        ? 'role-filter-btn px-3.5 py-2 rounded-xl text-xs transition cursor-pointer bg-red-50 text-red-600 font-semibold border border-red-200'
                        : 'role-filter-btn px-3.5 py-2 rounded-xl text-xs transition cursor-pointer bg-slate-100 text-slate-600 font-medium border border-transparent hover:bg-slate-200/70';
                });
                applyFilters();
            };

            searchInput.addEventListener('input', applyFilters);
            branchFilterSelect.addEventListener('change', applyFilters);

            roleFilterBtns.forEach((btn) => {
                btn.addEventListener('click', () => setActiveRoleButton(btn.dataset.roleFilter));
            });

            document.getElementById('resetFiltersBtn')?.addEventListener('click', () => {
                searchInput.value = '';
                branchFilterSelect.value = 'all';
                setActiveRoleButton('all');
            });

            // Header dropdowns
            branchDropdownBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                notificationMenu?.classList.add('hidden');
                branchDropdownMenu?.classList.toggle('hidden');
            });

            document.querySelectorAll('[data-nav-branch]').forEach((item) => {
                item.addEventListener('click', () => {
                    const chosen = item.dataset.navBranch;
                    activeBranchLabel.textContent = chosen;
                    branchFilterSelect.value = chosen;
                    branchDropdownMenu.classList.add('hidden');
                    applyFilters();
                    showToast(`Menampilkan konteks ${chosen}`);
                });
            });

            notificationBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                branchDropdownMenu?.classList.add('hidden');
                notificationMenu?.classList.toggle('hidden');
                document.getElementById('notificationDot')?.classList.add('hidden');
            });

            mobileNavToggle?.addEventListener('click', () => {
                mobileNavMenu?.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!branchDropdownMenu?.contains(e.target) && !branchDropdownBtn?.contains(e.target)) {
                    branchDropdownMenu?.classList.add('hidden');
                }
                if (!notificationMenu?.contains(e.target) && !notificationBtn?.contains(e.target)) {
                    notificationMenu?.classList.add('hidden');
                }
            });

            document.getElementById('logoutDemoBtn')?.addEventListener('click', () => {
                showToast('Sesi demo Budi Santoso ditutup dengan aman.');
            });

            // Modal helpers
            const openModal = (modalEl) => modalEl.classList.remove('hidden');
            const closeModal = (modalEl) => modalEl.classList.add('hidden');

            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const modal = document.getElementById(btn.dataset.closeModal);
                    if (modal) closeModal(modal);
                });
            });

            [staffModal, resetPasswordModal, deleteStaffModal].forEach((modal) => {
                modal?.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal(modal);
                });
            });

            // Build role & status HTML badges matching Blade structure
            const buildRoleBadgeHtml = (roleKey) => {
                if (roleKey === 'admin') {
                    return `<span class="role-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-600 border border-red-100">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        <span>Administrator Cabang</span>
                    </span>`;
                }
                return `<span class="role-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 border border-blue-100">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h14.25c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125H4.875A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h14.25c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125H4.875a1.125 1.125 0 0 1-1.125-1.125v-4.5Z" />
                    </svg>
                    <span>Kasir POS</span>
                </span>`;
            };

            const buildStatusBadgeHtml = (status) => {
                if (status === 'Aktif') {
                    return `<span class="status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>Aktif</span>
                    </span>`;
                }
                return `<span class="status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    <span>Nonaktif</span>
                </span>`;
            };

            // Open Add Staff Modal
            document.getElementById('openAddStaffModal').addEventListener('click', () => {
                editingRow = null;
                document.getElementById('staffModalTitle').textContent = 'Tambah Staf Baru';
                document.getElementById('staffModalSubtitle').textContent = 'Daftarkan akun kasir atau admin cabang baru ke sistem WarungKu.';
                document.getElementById('formStaffId').value = '';
                document.getElementById('formStaffName').value = '';
                document.getElementById('formStaffCode').value = `STF-0${getStaffRows().length + 12}`;
                document.getElementById('formStaffEmail').value = '';
                document.getElementById('formStaffWhatsapp').value = '+62 ';
                document.getElementById('formStaffRole').value = 'kasir';
                document.getElementById('formStaffBranch').value = @json($branches[0]);
                document.getElementById('formStaffStatus').value = 'Aktif';
                document.getElementById('formPasswordWrapper').classList.remove('hidden');
                document.getElementById('formStaffPassword').value = '';
                openModal(staffModal);
            });

            // Save Add / Edit Staff
            staffForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const name = document.getElementById('formStaffName').value.trim();
                const code = document.getElementById('formStaffCode').value.trim();
                const email = document.getElementById('formStaffEmail').value.trim();
                const wa = document.getElementById('formStaffWhatsapp').value.trim();
                const roleKey = document.getElementById('formStaffRole').value;
                const roleLabel = roleKey === 'admin' ? 'Administrator Cabang' : 'Kasir POS';
                const branch = document.getElementById('formStaffBranch').value;
                const status = document.getElementById('formStaffStatus').value;

                if (editingRow) {
                    editingRow.dataset.name = name;
                    editingRow.dataset.staffCode = code;
                    editingRow.dataset.email = email;
                    editingRow.dataset.whatsapp = wa;
                    editingRow.dataset.roleKey = roleKey;
                    editingRow.dataset.roleLabel = roleLabel;
                    editingRow.dataset.branch = branch;
                    editingRow.dataset.status = status;

                    editingRow.querySelector('.staff-name').textContent = name;
                    editingRow.querySelector('.staff-meta').textContent = `ID: ${code} • Bergabung ${editingRow.dataset.joinedAt}`;
                    editingRow.querySelector('.staff-email').textContent = email;
                    editingRow.querySelector('.staff-wa span').textContent = wa;
                    editingRow.querySelector('.role-badge').outerHTML = buildRoleBadgeHtml(roleKey);
                    editingRow.querySelector('.staff-branch span').textContent = branch;
                    editingRow.querySelector('.status-badge').outerHTML = buildStatusBadgeHtml(status);

                    closeModal(staffModal);
                    updateMetrics();
                    applyFilters();
                    showToast(`Profil ${name} berhasil diperbarui.`);
                    return;
                }

                if (!staffRowTemplate) return;
                const newRow = staffRowTemplate.cloneNode(true);
                const newId = Date.now();
                const joinedLabel = 'Nov 2026';

                newRow.dataset.id = String(newId);
                newRow.dataset.staffCode = code;
                newRow.dataset.name = name;
                newRow.dataset.joinedAt = joinedLabel;
                newRow.dataset.email = email;
                newRow.dataset.whatsapp = wa;
                newRow.dataset.roleKey = roleKey;
                newRow.dataset.roleLabel = roleLabel;
                newRow.dataset.branch = branch;
                newRow.dataset.status = status;

                newRow.querySelector('.staff-name').textContent = name;
                newRow.querySelector('.staff-meta').textContent = `ID: ${code} • Bergabung ${joinedLabel}`;
                newRow.querySelector('.staff-email').textContent = email;
                newRow.querySelector('.staff-wa span').textContent = wa;
                newRow.querySelector('.role-badge').outerHTML = buildRoleBadgeHtml(roleKey);
                newRow.querySelector('.staff-branch span').textContent = branch;
                newRow.querySelector('.status-badge').outerHTML = buildStatusBadgeHtml(status);
                newRow.querySelector('[data-action="edit"]')?.setAttribute('aria-label', `Edit ${name}`);
                newRow.querySelector('[data-action="reset-password"]')?.setAttribute('aria-label', `Reset Password ${name}`);
                newRow.querySelector('[data-action="delete"]')?.setAttribute('aria-label', `Hapus ${name}`);

                tableBody.insertBefore(newRow, emptySearchRow);
                closeModal(staffModal);
                updateMetrics();
                applyFilters();
                showToast(`Staf baru ${name} berhasil ditambahkan.`);
            });

            // Table Row Actions (Edit, Reset Password, Delete) via event delegation
            tableBody.addEventListener('click', (e) => {
                const actionBtn = e.target.closest('button[data-action]');
                if (!actionBtn) return;

                const row = actionBtn.closest('tr.staff-row');
                if (!row) return;

                const action = actionBtn.dataset.action;

                if (action === 'edit') {
                    editingRow = row;
                    document.getElementById('staffModalTitle').textContent = 'Edit Data Staf';
                    document.getElementById('staffModalSubtitle').textContent = `Perbarui hak akses dan penempatan cabang untuk ${row.dataset.name}.`;
                    document.getElementById('formStaffId').value = row.dataset.id;
                    document.getElementById('formStaffName').value = row.dataset.name;
                    document.getElementById('formStaffCode').value = row.dataset.staffCode;
                    document.getElementById('formStaffEmail').value = row.dataset.email;
                    document.getElementById('formStaffWhatsapp').value = row.dataset.whatsapp;
                    document.getElementById('formStaffRole').value = row.dataset.roleKey;
                    document.getElementById('formStaffBranch').value = row.dataset.branch;
                    document.getElementById('formStaffStatus').value = row.dataset.status;
                    document.getElementById('formPasswordWrapper').classList.add('hidden');
                    openModal(staffModal);
                } else if (action === 'reset-password') {
                    resetTargetRow = row;
                    document.getElementById('resetTargetName').textContent = row.dataset.name;
                    document.getElementById('resetTargetEmail').textContent = row.dataset.email;
                    openModal(resetPasswordModal);
                } else if (action === 'delete') {
                    deleteTargetRow = row;
                    document.getElementById('deleteTargetName').textContent = row.dataset.name;
                    openModal(deleteStaffModal);
                }
            });

            document.getElementById('generateTempPassBtn').addEventListener('click', () => {
                const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                let suffix = '';
                for (let i = 0; i < 4; i += 1) {
                    suffix += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                document.getElementById('tempPasswordInput').value = `WK-${suffix}`;
            });

            resetPasswordForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const name = resetTargetRow?.dataset.name || 'Staf';
                closeModal(resetPasswordModal);
                showToast(`Kata sandi sementara untuk ${name} telah disetel ulang.`);
            });

            document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
                if (!deleteTargetRow) return;
                const name = deleteTargetRow.dataset.name;
                deleteTargetRow.remove();
                deleteTargetRow = null;
                closeModal(deleteStaffModal);
                updateMetrics();
                applyFilters();
                showToast(`Akses pengguna ${name} telah dihapus.`);
            });
        });
    </script>
</body>
</html>
