<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Halaman Transaksi Kasir POS - WarungKu</title>

    <!-- Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|inter:400,500,600,700" rel="stylesheet">

    <!-- Styles / Tailwind CSS -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, sans-serif;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        /* Custom scrollbar halus untuk katalog & keranjang */
        .pos-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .pos-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .pos-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        .pos-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        @media print {
            body * {
                visibility: hidden !important;
            }
            #printableReceipt, #printableReceipt * {
                visibility: visible !important;
            }
            #printableReceipt {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 80mm !important;
                margin: 0 !important;
                padding: 12px !important;
                box-shadow: none !important;
                border: none !important;
                background: #ffffff !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100/70 text-slate-800 antialiased flex flex-col">

    <!-- 1. TOP NAVIGATION BAR (HEADER UTAMA APLIKASI) -->
    <header class="bg-white border-b border-slate-100 sticky top-0 z-30">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-4">

                <!-- Kiri: Logo + Menu Navigasi Utama -->
                <div class="flex items-center gap-6 lg:gap-8">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 shrink-0 group">
                        <span class="w-9 h-9 rounded-xl bg-red-600 text-white flex items-center justify-center shadow-sm shadow-red-500/25 group-hover:bg-red-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                            </svg>
                        </span>
                        <div class="leading-tight">
                            <span class="block text-base font-extrabold tracking-tight text-slate-900">
                                Warung<span class="text-red-600">Ku</span>
                            </span>
                            <span class="block text-[11px] font-medium text-slate-400">Retail &amp; POS</span>
                        </div>
                    </a>

                    <span class="hidden md:block h-6 w-px bg-slate-200" aria-hidden="true"></span>

                    <!-- Menu Navigasi Utama -->
                    <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-6 text-sm">
                        <a href="{{ route('admin.dashboard') }}"
                           class="py-5 font-medium text-slate-500 hover:text-slate-900 transition-colors">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.products.index') }}"
                           class="py-5 font-medium text-slate-500 hover:text-slate-900 transition-colors">
                            Produk &amp; Grosir
                        </a>
                        <a href="{{ route('admin.users.index') }}"
                           class="py-5 font-medium text-slate-500 hover:text-slate-900 transition-colors">
                            Kelola User
                        </a>
                        <a href="{{ route('admin.pos.index') }}"
                           aria-current="page"
                           class="relative py-5 font-bold text-red-600 after:content-[''] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-red-600 after:rounded-full">
                            Halaman Kasir
                        </a>
                    </nav>
                </div>

                <!-- Kanan Navigasi -->
                <div class="flex items-center gap-2.5 sm:gap-3.5">
                    <!-- Badge Cabang -->
                    <div class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">
                        <svg class="w-3.5 h-3.5 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
                        </svg>
                        <span>{{ $currentUser['branch'] }}</span>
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
                                <span class="text-xs font-bold text-slate-800">Notifikasi POS &amp; Stok</span>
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
                            <p id="headerOperatorName" class="text-xs font-bold text-slate-800">{{ $currentUser['name'] }}</p>
                            <p id="headerOperatorRole" class="text-[11px] font-semibold text-red-600">{{ $currentUser['role'] }}</p>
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
                                id="logoutBtn"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-semibold text-red-600 hover:text-red-700 hover:bg-red-50 transition cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span class="hidden lg:inline">Keluar (Logout)</span>
                        </button>
                    @endif

                    <!-- Mobile Nav Toggle -->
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
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl font-medium text-slate-600 hover:bg-slate-50">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-xl font-medium text-slate-600 hover:bg-slate-50">Produk &amp; Grosir</a>
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-xl font-medium text-slate-600 hover:bg-slate-50">Kelola User</a>
                <a href="{{ route('admin.pos.index') }}" class="block px-3 py-2 rounded-xl font-bold text-red-600 bg-red-50">Halaman Kasir</a>
            </nav>
        </div>
    </header>

    <!-- 2. POS STATUS BAR & OPERATOR BAR (SUB-HEADER POS) -->
    <div class="bg-slate-50/90 border-b border-slate-200/80">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-3">
            <!-- Kiri -->
            <div class="flex flex-wrap items-center gap-3 sm:gap-4 text-xs">
                <!-- Badge Sistem -->
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 border border-red-200 text-red-600 font-bold">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                    </svg>
                    WarungKu POS v2.4
                </span>

                <!-- Info Kasir Bertugas -->
                <div class="flex items-center gap-2 text-slate-700">
                    <span id="subHeaderInitials" class="w-7 h-7 rounded-full bg-slate-200 text-slate-700 font-bold text-[11px] flex items-center justify-center">
                        {{ $currentUser['initials'] }}
                    </span>
                    <div class="leading-tight">
                        <span id="subHeaderOperatorName" class="font-bold text-slate-800 block">{{ $currentUser['name'] }}</span>
                        <span id="subHeaderShift" class="text-[11px] text-slate-500">{{ $currentUser['shift'] }}</span>
                    </div>
                </div>

                <span class="hidden sm:block h-4 w-px bg-slate-200" aria-hidden="true"></span>

                <!-- Nomor Nota Aktif -->
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-600">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span>Nota:</span>
                    <strong id="activeReceiptNumber" class="font-bold text-slate-900 tabular-nums">{{ $receiptNumber }}</strong>
                </div>

                <!-- Status Terminal -->
                <div class="inline-flex items-center gap-1.5 font-semibold text-emerald-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>{{ $currentUser['terminal'] }}</span>
                </div>
            </div>

            <!-- Kanan -->
            <div class="flex items-center gap-2.5">
                <button type="button"
                        id="syncDataBtn"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition cursor-pointer">
                    <svg id="syncIcon" class="w-3.5 h-3.5 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Sinkron Data</span>
                </button>

                <button type="button"
                        id="switchCashierBtn"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-red-200 bg-red-50/70 hover:bg-red-100/70 text-red-600 text-xs font-semibold transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                    <span>Ganti Kasir / Keluar</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 3. LAYOUT UTAMA (SPLIT 2 KOLOM: KIRI 2/3, KANAN 1/3) -->
    <main class="flex-1 w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-5">
        @if ($isDemoCatalog)
            <div class="mb-4 px-4 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                    <span>Menampilkan katalog pratinjau POS (tabel <code class="font-mono font-semibold">products</code> masih kosong). Tambahkan data di menu <strong>Produk &amp; Grosir</strong> untuk sinkronisasi stok nyata.</span>
                </div>
                <a href="{{ route('admin.products.create') }}" class="font-bold text-amber-900 underline shrink-0">+ Tambah Produk</a>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            <!-- KOLOM KIRI: KATALOG PRODUK POS & PENCARIAN (2/3) -->
            <section class="lg:col-span-8 space-y-4">

                <!-- Panel Pencarian & Filter Kategori -->
                <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-4 space-y-3.5">
                    <!-- a. Barcode & Search Bar -->
                    <form id="searchForm" class="flex flex-col sm:flex-row gap-2.5">
                        <div class="relative flex-1 flex items-center">
                            <span class="absolute left-3.5 text-slate-400 pointer-events-none" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5v15m3-15v15m3.75-15v15m2.25-15v15m3.75-15v15m3.75-15v15" />
                                </svg>
                            </span>
                            <input type="text"
                                   id="barcodeSearchInput"
                                   autocomplete="off"
                                   placeholder="Pindai barcode atau ketik nama barang... [F2]"
                                   class="w-full pl-11 pr-14 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
                            <kbd class="absolute right-3 px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[11px] font-bold text-slate-500 shadow-2xs">
                                F2
                            </kbd>
                        </div>

                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-xl inline-flex items-center justify-center gap-2 text-sm shadow-sm shadow-red-500/20 transition cursor-pointer shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <span>Cari</span>
                        </button>
                    </form>

                    <!-- b. Filter Kategori Produk (Pill Buttons) -->
                    <div id="categoryFilterBar" class="flex items-center gap-2 overflow-x-auto pb-1 pos-scroll">
                        @foreach ($categories as $cat)
                            <button type="button"
                                    data-category="{{ $cat['key'] }}"
                                    class="category-pill inline-flex items-center gap-1.5 px-3.5 py-2 text-xs rounded-xl whitespace-nowrap transition cursor-pointer {{ $cat['key'] === 'all' ? 'bg-red-600 text-white font-semibold shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium' }}">
                                @if ($cat['icon'] === 'grid')
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                @elseif ($cat['icon'] === 'bag')
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                                    </svg>
                                @elseif ($cat['icon'] === 'cup')
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.693L5 14.5" />
                                    </svg>
                                @elseif ($cat['icon'] === 'cookie')
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21" />
                                    </svg>
                                @else
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0 0 12 4.5c-2.291 0-4.545.16-6.75.47" />
                                    </svg>
                                @endif
                                <span>{{ $cat['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- c. Grid Kartu Produk (3 Kolom Card) -->
                <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    <!-- Dirender oleh JavaScript agar filter, search, dan update stok real-time mulus -->
                </div>

                <!-- Empty State Pencarian -->
                <div id="emptyCatalogState" class="hidden bg-white border border-slate-100 rounded-2xl shadow-sm p-12 text-center">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-800">Produk tidak ditemukan</p>
                    <p class="text-xs text-slate-500 mt-1">Coba kata kunci lain, pindai barcode ulang, atau pilih kategori Semua Produk.</p>
                    <button type="button" id="resetCatalogFilterBtn" class="mt-4 px-4 py-2 rounded-xl bg-red-50 text-red-600 text-xs font-bold hover:bg-red-100 transition cursor-pointer">
                        Reset Pencarian &amp; Kategori
                    </button>
                </div>
            </section>

            <!-- KOLOM KANAN: KERANJANG BELANJA & KASIR PANEL (1/3) -->
            <aside class="lg:col-span-4">
                <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-4 sm:p-5 space-y-4 lg:sticky lg:top-20">

                    <!-- a. Header Keranjang -->
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="text-red-600 shrink-0" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                            </span>
                            <h2 class="font-bold text-slate-900 text-base truncate">Keranjang Belanja</h2>
                            <span id="cartCountBadge" class="px-2.5 py-0.5 rounded-full bg-red-50 text-red-600 text-[11px] font-bold whitespace-nowrap tabular-nums">
                                0 Produk (0 pcs)
                            </span>
                        </div>

                        <button type="button"
                                id="clearCartBtn"
                                class="text-red-600 text-xs font-semibold flex items-center gap-1 hover:underline shrink-0 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                            <span>Hapus Semua</span>
                        </button>
                    </div>

                    <!-- b. List Item Keranjang Belanja -->
                    <div id="cartItemsContainer" class="max-h-[300px] overflow-y-auto pr-1 space-y-2.5 pos-scroll">
                        <!-- Dirender oleh JavaScript -->
                    </div>

                    <!-- c. Ringkasan Total Pembayaran (Box Latar Light Blue) -->
                    <div class="bg-blue-50/60 border border-blue-100/80 rounded-2xl p-4 space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-600">
                            <span>Subtotal Eceran (<span id="summaryTotalPcs" class="tabular-nums">0</span> pcs)</span>
                            <span id="summaryRetailSubtotal" class="font-semibold text-slate-800 tabular-nums">Rp 0</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="inline-flex items-center gap-1 text-emerald-700 font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                </svg>
                                Potongan Grosir Terhitung
                            </span>
                            <span id="summaryWholesaleDiscount" class="text-emerald-600 font-semibold tabular-nums">- Rp 0</span>
                        </div>
                        <div class="pt-2 border-t border-blue-200/70 flex items-end justify-between gap-2">
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-wider text-slate-700">TOTAL PEMBAYARAN</p>
                                <p id="summarySavingsNote" class="text-[11px] font-semibold text-emerald-600 mt-0.5">Hemat Grosir Rp 0</p>
                            </div>
                            <p id="summaryGrandTotal" class="text-2xl sm:text-[26px] font-extrabold text-red-600 leading-none tabular-nums">
                                Rp 0
                            </p>
                        </div>
                    </div>

                    <!-- d. Metode Pembayaran (Group Button Grid 3 Kolom) -->
                    <div class="space-y-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Metode Pembayaran</p>
                        <div class="grid grid-cols-3 gap-2" id="paymentMethodGroup">
                            <button type="button"
                                    data-method="Tunai"
                                    class="payment-method-btn bg-red-600 text-white font-bold py-3 px-2 rounded-xl shadow-md shadow-red-500/20 text-xs flex items-center justify-center gap-1.5 transition cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75" />
                                </svg>
                                <span>Tunai</span>
                            </button>

                            <button type="button"
                                    data-method="QRIS"
                                    class="payment-method-btn bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-3 px-2 rounded-xl text-xs flex items-center justify-center gap-1.5 transition cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                </svg>
                                <span>QRIS</span>
                            </button>

                            <button type="button"
                                    data-method="Debit Bank"
                                    class="payment-method-btn bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-3 px-2 rounded-xl text-xs flex items-center justify-center gap-1.5 transition cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                                </svg>
                                <span>Debit Bank</span>
                            </button>
                        </div>
                    </div>

                    <!-- e. Input Uang Diterima & Quick Nominal Pills (Untuk Tunai) -->
                    <div id="cashPaymentSection" class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label for="cashReceivedInput" class="text-[11px] font-bold uppercase tracking-wider text-slate-500">UANG DITERIMA</label>
                            <span class="text-red-600 text-xs font-semibold">Tekan Cepat / Input Manual</span>
                        </div>

                        <div class="relative flex items-center bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 focus-within:ring-2 focus-within:ring-red-500/20 focus-within:border-red-500 transition">
                            <span class="text-base font-bold text-slate-400 mr-2">Rp</span>
                            <input type="text"
                                   id="cashReceivedInput"
                                   inputmode="numeric"
                                   value="300.000"
                                   class="w-full text-xl sm:text-2xl font-bold text-slate-900 bg-transparent focus:outline-none tabular-nums">
                        </div>

                        <!-- Quick Nominal Pills -->
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-1.5" id="quickNominalGroup">
                            <button type="button" data-nominal-type="exact" class="nominal-pill px-2 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition cursor-pointer">Uang Pas</button>
                            <button type="button" data-nominal-type="add" data-amount="50000" class="nominal-pill px-2 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition cursor-pointer">+50rb</button>
                            <button type="button" data-nominal-type="add" data-amount="100000" class="nominal-pill px-2 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition cursor-pointer">+100rb</button>
                            <button type="button" data-nominal-type="add" data-amount="200000" class="nominal-pill px-2 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition cursor-pointer">+200rb</button>
                            <button type="button" data-nominal-type="set" data-amount="300000" class="nominal-pill px-2 py-1.5 rounded-lg bg-red-50 border border-red-200 text-red-600 text-[11px] font-bold transition cursor-pointer tabular-nums">300.000</button>
                            <button type="button" data-nominal-type="set" data-amount="500000" class="nominal-pill px-2 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition cursor-pointer tabular-nums">500.000</button>
                        </div>
                    </div>

                    <!-- Info Non-Tunai (QRIS / Debit Bank) -->
                    <div id="nonCashSection" class="hidden rounded-2xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600 space-y-2">
                        <div class="flex items-center justify-between">
                            <span id="nonCashTitle" class="font-bold text-slate-800">Pembayaran QRIS Dinamis</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-semibold text-[11px]">Verifikasi Otomatis</span>
                        </div>
                        <p id="nonCashHint" class="text-slate-500">Tampilkan kode QRIS kepada pelanggan atau konfirmasi nominal tepat sesuai total tagihan.</p>
                    </div>

                    <!-- f. Container Kembalian Konsumen (Solid Green Card) -->
                    <div id="changeCard" class="bg-emerald-600 text-white rounded-2xl p-4 flex justify-between items-center gap-3 transition-colors">
                        <div>
                            <p id="changeCardLabel" class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">KEMBALIAN KONSUMEN</p>
                            <p id="changeAmountDisplay" class="text-2xl font-extrabold text-white leading-tight mt-0.5 tabular-nums">Rp 0</p>
                        </div>
                        <span id="changeStatusBadge" class="bg-emerald-700/80 text-white text-xs font-semibold px-3 py-1 rounded-full whitespace-nowrap">
                            Uang Pas Tersedia
                        </span>
                    </div>

                    <!-- g. Tombol Finalisasi Transaksi -->
                    <button type="button"
                            id="checkoutBtn"
                            class="bg-red-600 hover:bg-red-700 disabled:bg-slate-300 disabled:shadow-none disabled:cursor-not-allowed text-white font-bold py-4 px-5 text-base rounded-2xl w-full shadow-lg shadow-red-500/30 flex items-center justify-center gap-2 transition cursor-pointer">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                        </svg>
                        <span id="checkoutBtnLabel">Selesaikan Transaksi &amp; Cetak Struk (F9)</span>
                    </button>
                </div>
            </aside>
        </div>
    </main>

    <!-- 4. FOOTER BOTTOM BAR (HOTKEYS & SYSTEM STATUS) -->
    <footer class="mt-auto bg-white border-t border-slate-200/80">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-3 text-xs">
            <!-- Left Bar: Pintasan Keyboard -->
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-bold text-slate-700 mr-1">Pintasan Keyboard (Hotkeys):</span>
                <button type="button" data-hotkey="F2" class="hotkey-trigger inline-flex items-center gap-1.5 px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition cursor-pointer">
                    <kbd class="font-extrabold text-slate-800">F2</kbd>
                    <span>Cari Barang</span>
                </button>
                <button type="button" data-hotkey="F4" class="hotkey-trigger inline-flex items-center gap-1.5 px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition cursor-pointer">
                    <kbd class="font-extrabold text-slate-800">F4</kbd>
                    <span>Input Grosir</span>
                </button>
                <button type="button" data-hotkey="F9" class="hotkey-trigger inline-flex items-center gap-1.5 px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition cursor-pointer">
                    <kbd class="font-extrabold text-slate-800">F9</kbd>
                    <span>Bayar &amp; Cetak</span>
                </button>
                <button type="button" data-hotkey="Escape" class="hotkey-trigger inline-flex items-center gap-1.5 px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition cursor-pointer">
                    <kbd class="font-extrabold text-slate-800">ESC</kbd>
                    <span>Batal Transaksi</span>
                </button>
            </div>

            <!-- Right Bar: System Status -->
            <div class="flex items-center gap-2 text-slate-600">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span id="systemStatusText" class="font-semibold text-emerald-700">Status Sistem: Online (Tersinkronisasi)</span>
                <span class="text-slate-300">•</span>
                <span id="serverLatencyText" class="text-slate-500 tabular-nums">Latensi Server: 24ms</span>
            </div>
        </div>

        <div class="bg-slate-50 border-t border-slate-100">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                <span>WarungKu Retail &amp; POS Suite • Kasir Pintar &amp; Manajemen Grosir Modern</span>
                <span>Status: <strong class="text-emerald-600">Tersinkronisasi Online</strong></span>
            </div>
        </div>
    </footer>

    <!-- MODAL STRUK TRANSAKSI -->
    <div id="receiptModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full overflow-hidden border border-slate-100">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-emerald-50/70">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Transaksi Selesai!</h3>
                        <p class="text-[11px] text-emerald-700 font-medium">Struk siap dicetak untuk pelanggan.</p>
                    </div>
                </div>
                <button type="button" id="closeReceiptModalBtn" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-white transition cursor-pointer" aria-label="Tutup">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div id="printableReceipt" class="p-5 font-mono text-xs text-slate-700 space-y-3 bg-white">
                <div class="text-center border-b border-dashed border-slate-300 pb-3">
                    <p class="font-extrabold text-sm text-slate-900 font-sans">WarungKu Retail &amp; POS</p>
                    <p class="text-[11px] text-slate-500">Cabang Utama - Pasar Baru</p>
                    <p id="receiptMetaLine" class="text-[11px] text-slate-500 mt-1"></p>
                </div>

                <div id="receiptItemsList" class="space-y-1.5 border-b border-dashed border-slate-300 pb-3"></div>

                <div class="space-y-1 text-[11px]">
                    <div class="flex justify-between">
                        <span>Subtotal Eceran</span>
                        <span id="receiptSubtotal" class="tabular-nums"></span>
                    </div>
                    <div class="flex justify-between text-emerald-700 font-semibold">
                        <span>Potongan Grosir</span>
                        <span id="receiptDiscount" class="tabular-nums"></span>
                    </div>
                    <div class="flex justify-between text-sm font-extrabold text-slate-900 pt-1 border-t border-slate-200">
                        <span>TOTAL</span>
                        <span id="receiptTotal" class="tabular-nums"></span>
                    </div>
                    <div class="flex justify-between pt-1">
                        <span id="receiptMethodLabel">Tunai</span>
                        <span id="receiptPaid" class="tabular-nums"></span>
                    </div>
                    <div class="flex justify-between font-bold text-slate-900">
                        <span>Kembalian</span>
                        <span id="receiptChange" class="tabular-nums"></span>
                    </div>
                </div>

                <p class="text-center text-[10px] text-slate-400 pt-2 border-t border-dashed border-slate-300">
                    Terima kasih telah berbelanja di WarungKu!
                </p>
            </div>

            <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center gap-2.5">
                <button type="button" id="printReceiptBtn" class="flex-1 py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                    </svg>
                    Cetak Struk
                </button>
                <button type="button" id="newTransactionBtn" class="flex-1 py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition cursor-pointer">
                    Transaksi Baru
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL GANTI KASIR -->
    <div id="switchCashierModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-sm w-full p-5 space-y-4 border border-slate-100">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900">Ganti Kasir / Shift Aktif</h3>
                <button type="button" id="closeSwitchCashierBtn" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 cursor-pointer" aria-label="Tutup">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="space-y-2" id="cashierOperatorOptions">
                <button type="button" data-cashier-name="Budi Santoso" data-cashier-role="Admin Toko" data-cashier-initials="BS" data-cashier-shift="Shift 1 (08:00 - 16:00 WIB)" class="cashier-option w-full p-3 rounded-xl border border-red-200 bg-red-50 text-left flex items-center justify-between cursor-pointer">
                    <div>
                        <p class="text-xs font-bold text-slate-900">Budi Santoso</p>
                        <p class="text-[11px] text-slate-500">Admin Toko • Shift 1 (08:00 - 16:00 WIB)</p>
                    </div>
                    <span class="text-[10px] font-bold text-red-600 bg-white px-2 py-0.5 rounded-full border border-red-200">Aktif</span>
                </button>
                <button type="button" data-cashier-name="Siti Rahmawati" data-cashier-role="Kasir POS" data-cashier-initials="SR" data-cashier-shift="Shift 2 (14:00 - 22:00 WIB)" class="cashier-option w-full p-3 rounded-xl border border-slate-200 hover:border-red-200 hover:bg-slate-50 text-left flex items-center justify-between cursor-pointer">
                    <div>
                        <p class="text-xs font-bold text-slate-900">Siti Rahmawati</p>
                        <p class="text-[11px] text-slate-500">Kasir POS • Shift 2 (14:00 - 22:00 WIB)</p>
                    </div>
                    <span class="text-[10px] font-semibold text-slate-500">Pilih</span>
                </button>
                <button type="button" data-cashier-name="Agus Kurniawan" data-cashier-role="Kasir POS" data-cashier-initials="AK" data-cashier-shift="Shift 1 (08:00 - 16:00 WIB)" class="cashier-option w-full p-3 rounded-xl border border-slate-200 hover:border-red-200 hover:bg-slate-50 text-left flex items-center justify-between cursor-pointer">
                    <div>
                        <p class="text-xs font-bold text-slate-900">Agus Kurniawan</p>
                        <p class="text-[11px] text-slate-500">Kasir POS • Shift 1 (08:00 - 16:00 WIB)</p>
                    </div>
                    <span class="text-[10px] font-semibold text-slate-500">Pilih</span>
                </button>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFIKASI -->
    <div id="posToast" class="hidden fixed bottom-16 right-5 z-50 px-4 py-3 rounded-xl bg-slate-900 text-white text-xs font-semibold shadow-xl flex items-center gap-2.5 max-w-sm">
        <span id="posToastDot" class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
        <span id="posToastMsg"></span>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const productsData = @json($products);
            const isDemoCatalog = @json($isDemoCatalog);
            const checkoutUrl = @json(route('admin.pos.checkout'));
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            const state = {
                products: productsData.map(p => ({ ...p })),
                cart: [],
                activeCategory: 'all',
                searchQuery: '',
                paymentMethod: 'Tunai',
                cashReceived: 300000,
                receiptNumber: @json($receiptNumber),
                receiptSequence: 89,
                isSubmitting: false,
            };

            // Pre-populate keranjang awal jika produk contoh/awal tersedia sehingga kalkulasi grosir langsung terlihat
            const seedInitialCart = () => {
                const defaultSeed = [
                    { match: 'Minyak Goreng', qty: 6 },
                    { match: 'Indomie', qty: 12 },
                    { match: 'Kopi Kapal Api', qty: 2 },
                ];
                defaultSeed.forEach(entry => {
                    const found = state.products.find(p =>
                        p.name.toLowerCase().includes(entry.match.toLowerCase()) && p.stock >= entry.qty
                    );
                    if (found) {
                        state.cart.push({
                            id: found.id,
                            sku: found.sku,
                            name: found.name,
                            unit: found.unit || 'pcs',
                            stock: found.stock,
                            selling_price: Number(found.selling_price),
                            wholesale_price: found.wholesale_price ? Number(found.wholesale_price) : null,
                            wholesale_min_qty: found.wholesale_min_qty ? Number(found.wholesale_min_qty) : null,
                            qty: entry.qty,
                        });
                    }
                });
            };
            seedInitialCart();

            // DOM Elements
            const productGrid = document.getElementById('productGrid');
            const emptyCatalogState = document.getElementById('emptyCatalogState');
            const barcodeSearchInput = document.getElementById('barcodeSearchInput');
            const searchForm = document.getElementById('searchForm');
            const categoryPills = document.querySelectorAll('.category-pill');
            const cartItemsContainer = document.getElementById('cartItemsContainer');
            const cartCountBadge = document.getElementById('cartCountBadge');
            const clearCartBtn = document.getElementById('clearCartBtn');
            const summaryTotalPcs = document.getElementById('summaryTotalPcs');
            const summaryRetailSubtotal = document.getElementById('summaryRetailSubtotal');
            const summaryWholesaleDiscount = document.getElementById('summaryWholesaleDiscount');
            const summaryGrandTotal = document.getElementById('summaryGrandTotal');
            const summarySavingsNote = document.getElementById('summarySavingsNote');
            const paymentMethodBtns = document.querySelectorAll('.payment-method-btn');
            const cashPaymentSection = document.getElementById('cashPaymentSection');
            const nonCashSection = document.getElementById('nonCashSection');
            const nonCashTitle = document.getElementById('nonCashTitle');
            const nonCashHint = document.getElementById('nonCashHint');
            const cashReceivedInput = document.getElementById('cashReceivedInput');
            const nominalPills = document.querySelectorAll('.nominal-pill');
            const changeCard = document.getElementById('changeCard');
            const changeCardLabel = document.getElementById('changeCardLabel');
            const changeAmountDisplay = document.getElementById('changeAmountDisplay');
            const changeStatusBadge = document.getElementById('changeStatusBadge');
            const checkoutBtn = document.getElementById('checkoutBtn');
            const checkoutBtnLabel = document.getElementById('checkoutBtnLabel');
            const activeReceiptNumberEl = document.getElementById('activeReceiptNumber');

            const formatRupiah = (amount) => {
                return 'Rp ' + Math.round(Number(amount || 0)).toLocaleString('id-ID');
            };

            const formatNumberOnly = (amount) => {
                return Math.round(Number(amount || 0)).toLocaleString('id-ID');
            };

            const escapeHtml = (str) => {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            };

            let toastTimer = null;
            const showToast = (message, tone = 'success') => {
                const toast = document.getElementById('posToast');
                const dot = document.getElementById('posToastDot');
                const msg = document.getElementById('posToastMsg');
                msg.textContent = message;
                dot.className = 'w-2 h-2 rounded-full shrink-0 ' + (tone === 'error' ? 'bg-red-400' : tone === 'warn' ? 'bg-amber-400' : 'bg-emerald-400');
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3000);
            };

            const badgeStyles = {
                red: 'bg-red-600 text-white',
                emerald: 'bg-emerald-600 text-white',
                blue: 'bg-blue-600 text-white',
                slate: 'bg-slate-800/85 text-white',
            };

            const categoryVisuals = (category) => {
                const c = (category || '').toLowerCase();
                if (c.includes('minum') || c.includes('kopi')) {
                    return { bg: 'from-sky-50 to-blue-100/70', accent: 'text-sky-600', label: 'Minuman' };
                }
                if (c.includes('snack') || c.includes('biskuit')) {
                    return { bg: 'from-amber-50 to-orange-100/70', accent: 'text-amber-600', label: 'Snack' };
                }
                if (c.includes('bumbu')) {
                    return { bg: 'from-emerald-50 to-teal-100/70', accent: 'text-emerald-600', label: 'Bumbu' };
                }
                return { bg: 'from-rose-50 to-amber-50', accent: 'text-red-600', label: 'Sembako' };
            };

            const getItemPricing = (item) => {
                const retailPrice = Number(item.selling_price || 0);
                const qty = Number(item.qty || 0);
                const hasWholesale = item.wholesale_price && item.wholesale_min_qty && qty >= Number(item.wholesale_min_qty);
                const appliedPrice = hasWholesale ? Number(item.wholesale_price) : retailPrice;
                const retailSubtotal = retailPrice * qty;
                const finalSubtotal = appliedPrice * qty;
                const savings = Math.max(0, retailSubtotal - finalSubtotal);
                return { retailPrice, appliedPrice, hasWholesale, retailSubtotal, finalSubtotal, savings };
            };

            const computeCartTotals = () => {
                let totalPcs = 0;
                let retailSubtotal = 0;
                let grandTotal = 0;

                state.cart.forEach(item => {
                    const p = getItemPricing(item);
                    totalPcs += item.qty;
                    retailSubtotal += p.retailSubtotal;
                    grandTotal += p.finalSubtotal;
                });

                const totalDiscount = Math.max(0, retailSubtotal - grandTotal);
                return {
                    productCount: state.cart.length,
                    totalPcs,
                    retailSubtotal,
                    totalDiscount,
                    grandTotal,
                };
            };

            const getFilteredProducts = () => {
                const q = state.searchQuery.trim().toLowerCase();
                return state.products.filter(product => {
                    const matchesCategory = state.activeCategory === 'all' ||
                        (product.category || '').toLowerCase() === state.activeCategory.toLowerCase();

                    const matchesQuery = !q ||
                        product.name.toLowerCase().includes(q) ||
                        (product.sku || '').toLowerCase().includes(q) ||
                        (product.category || '').toLowerCase().includes(q);

                    return matchesCategory && matchesQuery;
                });
            };

            const renderProducts = () => {
                const list = getFilteredProducts();
                if (list.length === 0) {
                    productGrid.innerHTML = '';
                    emptyCatalogState.classList.remove('hidden');
                    return;
                }

                emptyCatalogState.classList.add('hidden');
                productGrid.innerHTML = list.map(product => {
                    const visual = categoryVisuals(product.category);
                    const badgeClass = badgeStyles[product.badge_color] || badgeStyles.slate;
                    const outOfStock = product.stock <= 0;
                    const rightBadge = product.badge_text || (product.unit ? product.unit.toUpperCase() : 'PCS');

                    const mediaHtml = product.image_url
                        ? `<img src="${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">`
                        : `<div class="w-full h-full bg-gradient-to-br ${visual.bg} flex flex-col items-center justify-center gap-1.5">
                               <div class="w-12 h-12 rounded-2xl bg-white/90 shadow-xs flex items-center justify-center ${visual.accent}">
                                   <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                       <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                   </svg>
                               </div>
                               <span class="text-[10px] font-mono font-semibold text-slate-500/80">${escapeHtml(product.sku)}</span>
                           </div>`;

                    const wholesaleBox = product.wholesale_price && product.wholesale_min_qty
                        ? `<div class="bg-red-50 text-red-600 rounded-lg px-2.5 py-1.5 text-xs font-semibold flex items-center justify-between gap-1">
                               <span class="tabular-nums">Grosir: ${formatRupiah(product.wholesale_price)}</span>
                               <span class="text-[11px] text-red-500 font-bold">(Min. ${product.wholesale_min_qty})</span>
                           </div>`
                        : `<div class="bg-slate-50 text-slate-500 rounded-lg px-2.5 py-1.5 text-xs font-medium flex items-center justify-between">
                               <span>Harga Eceran Tetap</span>
                               <span class="text-[11px]">/ ${escapeHtml(product.unit || 'pcs')}</span>
                           </div>`;

                    return `
                        <article class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden hover:border-red-300 hover:shadow-md transition flex flex-col group">
                            <div class="relative h-36 bg-slate-100 overflow-hidden">
                                ${mediaHtml}
                                <span class="absolute top-2.5 left-2.5 bg-black/70 backdrop-blur-xs text-white text-xs font-semibold px-2.5 py-1 rounded-lg tabular-nums">
                                    Stok: ${product.stock}
                                </span>
                                <span class="absolute top-2.5 right-2.5 ${badgeClass} text-[11px] font-bold px-2.5 py-1 rounded-lg shadow-xs">
                                    ${escapeHtml(rightBadge)}
                                </span>
                            </div>

                            <div class="p-3.5 flex-1 flex flex-col justify-between gap-3">
                                <div class="space-y-1.5">
                                    <p class="text-slate-400 text-xs font-medium">${escapeHtml(product.category || 'Umum')}</p>
                                    <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-1" title="${escapeHtml(product.name)}">
                                        ${escapeHtml(product.name)}
                                    </h3>
                                    <div>
                                        <span class="text-slate-500 text-[11px] block">Eceran:</span>
                                        <span class="text-red-600 font-extrabold text-base tabular-nums">${formatRupiah(product.selling_price)}</span>
                                    </div>
                                    ${wholesaleBox}
                                </div>

                                <button type="button"
                                        data-add-id="${product.id}"
                                        ${outOfStock ? 'disabled' : ''}
                                        class="${outOfStock ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-red-600 hover:bg-red-700 text-white cursor-pointer shadow-xs shadow-red-500/20'} font-bold w-full py-2.5 rounded-xl flex items-center justify-center gap-2 text-xs transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                    </svg>
                                    <span>${outOfStock ? 'Stok Habis' : '+ Tambah'}</span>
                                </button>
                            </div>
                        </article>
                    `;
                }).join('');
            };

            const renderCart = () => {
                const totals = computeCartTotals();
                cartCountBadge.textContent = `${totals.productCount} Produk (${totals.totalPcs} pcs)`;

                if (state.cart.length === 0) {
                    cartItemsContainer.innerHTML = `
                        <div class="py-10 px-4 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                            <p class="text-xs font-bold text-slate-600">Keranjang belanja masih kosong</p>
                            <p class="text-[11px] text-slate-400 mt-1">Klik <strong>+ Tambah</strong> pada kartu produk atau pindai barcode.</p>
                        </div>
                    `;
                } else {
                    cartItemsContainer.innerHTML = state.cart.map((item, index) => {
                        const pricing = getItemPricing(item);
                        const wholesaleBadge = pricing.hasWholesale
                            ? `<div class="bg-emerald-50 text-emerald-700 text-[11px] font-semibold rounded-md px-2 py-1 inline-flex items-center gap-1 mt-1.5">
                                   <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                       <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                   </svg>
                                   <span>Grosir Aktif: ${formatRupiah(pricing.appliedPrice)} (Hemat ${formatRupiah(pricing.savings)})</span>
                               </div>`
                            : (item.wholesale_price && item.wholesale_min_qty
                                ? `<button type="button" data-apply-wholesale-idx="${index}" class="mt-1.5 bg-slate-100 hover:bg-red-50 text-slate-600 hover:text-red-600 text-[11px] font-semibold rounded-md px-2 py-1 inline-flex items-center gap-1 transition cursor-pointer">
                                       <span>Beli ${item.wholesale_min_qty}+ untuk Grosir ${formatRupiah(item.wholesale_price)} (F4)</span>
                                   </button>`
                                : '');

                        const subtotalHtml = pricing.hasWholesale
                            ? `<span class="block text-[11px] text-slate-400 line-through tabular-nums">${formatRupiah(pricing.retailSubtotal)}</span>
                               <span class="block text-sm font-extrabold text-slate-900 tabular-nums">${formatRupiah(pricing.finalSubtotal)}</span>`
                            : `<span class="block text-sm font-extrabold text-slate-900 tabular-nums">${formatRupiah(pricing.finalSubtotal)}</span>`;

                        return `
                            <div class="p-3 rounded-xl bg-slate-50/80 border border-slate-100 space-y-2">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 leading-snug truncate">${escapeHtml(item.name)}</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5 tabular-nums">Eceran: ${formatRupiah(pricing.retailPrice)} / ${escapeHtml(item.unit)}</p>
                                        ${wholesaleBadge}
                                    </div>
                                    <button type="button" data-remove-idx="${index}" aria-label="Hapus item" class="p-1 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-1">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" data-qty-delta="-1" data-idx="${index}" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 font-bold text-sm flex items-center justify-center transition cursor-pointer">-</button>
                                        <input type="number" min="1" max="${item.stock}" value="${item.qty}" data-qty-input-idx="${index}" class="w-12 h-7 text-center text-xs font-bold text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-red-500 tabular-nums">
                                        <button type="button" data-qty-delta="1" data-idx="${index}" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 font-bold text-sm flex items-center justify-center transition cursor-pointer">+</button>
                                    </div>
                                    <div class="text-right">
                                        ${subtotalHtml}
                                    </div>
                                </div>
                            </div>
                        `;
                    }).join('');
                }

                // Update Summary
                summaryTotalPcs.textContent = totals.totalPcs;
                summaryRetailSubtotal.textContent = formatRupiah(totals.retailSubtotal);
                summaryWholesaleDiscount.textContent = '- ' + formatRupiah(totals.totalDiscount);
                summaryGrandTotal.textContent = formatRupiah(totals.grandTotal);
                summarySavingsNote.textContent = `Hemat Grosir ${formatRupiah(totals.totalDiscount)}`;

                updatePaymentSummary(totals);
            };

            const updatePaymentSummary = (totals = computeCartTotals()) => {
                const isTunai = state.paymentMethod === 'Tunai';
                cashPaymentSection.classList.toggle('hidden', !isTunai);
                nonCashSection.classList.toggle('hidden', isTunai);

                if (!isTunai) {
                    nonCashTitle.textContent = state.paymentMethod === 'QRIS'
                        ? 'Pembayaran QRIS Dinamis'
                        : 'Pembayaran Kartu Debit Bank (EDC)';
                    nonCashHint.textContent = `Tagihan otomatis sebesar ${formatRupiah(totals.grandTotal)}. Pastikan status pembayaran sukses sebelum cetak struk.`;
                }

                const cashPaid = isTunai ? state.cashReceived : totals.grandTotal;
                const diff = cashPaid - totals.grandTotal;

                if (totals.grandTotal === 0) {
                    changeCard.className = 'bg-emerald-600 text-white rounded-2xl p-4 flex justify-between items-center gap-3 transition-colors';
                    changeCardLabel.className = 'text-[11px] font-bold uppercase tracking-wider text-emerald-100';
                    changeCardLabel.textContent = 'KEMBALIAN KONSUMEN';
                    changeAmountDisplay.textContent = 'Rp 0';
                    changeStatusBadge.className = 'bg-emerald-700/80 text-white text-xs font-semibold px-3 py-1 rounded-full whitespace-nowrap';
                    changeStatusBadge.textContent = 'Siap Transaksi';
                    checkoutBtn.disabled = true;
                    return;
                }

                if (isTunai && diff < 0) {
                    changeCard.className = 'bg-amber-600 text-white rounded-2xl p-4 flex justify-between items-center gap-3 transition-colors';
                    changeCardLabel.className = 'text-[11px] font-bold uppercase tracking-wider text-amber-100';
                    changeCardLabel.textContent = 'UANG KURANG';
                    changeAmountDisplay.textContent = formatRupiah(Math.abs(diff));
                    changeStatusBadge.className = 'bg-amber-700/80 text-white text-xs font-semibold px-3 py-1 rounded-full whitespace-nowrap';
                    changeStatusBadge.textContent = 'Nominal Belum Cukup';
                    checkoutBtn.disabled = true;
                } else {
                    changeCard.className = 'bg-emerald-600 text-white rounded-2xl p-4 flex justify-between items-center gap-3 transition-colors';
                    changeCardLabel.className = 'text-[11px] font-bold uppercase tracking-wider text-emerald-100';
                    changeCardLabel.textContent = 'KEMBALIAN KONSUMEN';
                    changeAmountDisplay.textContent = formatRupiah(diff);
                    changeStatusBadge.className = 'bg-emerald-700/80 text-white text-xs font-semibold px-3 py-1 rounded-full whitespace-nowrap';
                    changeStatusBadge.textContent = diff === 0 ? 'Uang Pas' : 'Uang Pas Tersedia';
                    checkoutBtn.disabled = state.isSubmitting;
                }
            };

            const addToCart = (productId, qtyToAdd = 1) => {
                const product = state.products.find(p => Number(p.id) === Number(productId));
                if (!product) return;

                if (product.stock <= 0) {
                    showToast(`Stok ${product.name} sedang habis.`, 'error');
                    return;
                }

                const existing = state.cart.find(c => Number(c.id) === Number(productId));
                if (existing) {
                    if (existing.qty + qtyToAdd > product.stock) {
                        showToast(`Stok maksimal ${product.name} hanya ${product.stock} ${product.unit}.`, 'warn');
                        return;
                    }
                    existing.qty += qtyToAdd;
                } else {
                    state.cart.push({
                        id: product.id,
                        sku: product.sku,
                        name: product.name,
                        unit: product.unit || 'pcs',
                        stock: product.stock,
                        selling_price: Number(product.selling_price),
                        wholesale_price: product.wholesale_price ? Number(product.wholesale_price) : null,
                        wholesale_min_qty: product.wholesale_min_qty ? Number(product.wholesale_min_qty) : null,
                        qty: Math.min(qtyToAdd, product.stock),
                    });
                }

                renderCart();
                showToast(`${product.name} ditambahkan ke keranjang.`);
            };

            const applyWholesaleToCartItem = (index = null) => {
                if (state.cart.length === 0) {
                    showToast('Tambahkan produk ke keranjang terlebih dahulu.', 'warn');
                    return;
                }

                const targetIdx = index !== null ? index : state.cart.length - 1;
                const item = state.cart[targetIdx];
                if (!item || !item.wholesale_price || !item.wholesale_min_qty) {
                    showToast('Produk ini tidak memiliki skema harga grosir.', 'warn');
                    return;
                }

                if (item.stock < item.wholesale_min_qty) {
                    showToast(`Stok ${item.name} kurang dari minimal grosir (${item.wholesale_min_qty}).`, 'error');
                    return;
                }

                item.qty = Math.max(item.qty, item.wholesale_min_qty);
                renderCart();
                showToast(`Grosir aktif untuk ${item.name} (Min. ${item.wholesale_min_qty} ${item.unit}).`);
            };

            const setCashInputValue = (amount) => {
                state.cashReceived = Math.max(0, Math.round(Number(amount || 0)));
                cashReceivedInput.value = formatNumberOnly(state.cashReceived);
                highlightActiveNominalPill();
                updatePaymentSummary();
            };

            const highlightActiveNominalPill = () => {
                nominalPills.forEach(btn => {
                    const isSetMatch = btn.dataset.nominalType === 'set' && Number(btn.dataset.amount) === state.cashReceived;
                    const isExactMatch = btn.dataset.nominalType === 'exact' && state.cashReceived === computeCartTotals().grandTotal && state.cashReceived > 0;
                    if (isSetMatch || isExactMatch) {
                        btn.className = 'nominal-pill px-2 py-1.5 rounded-lg bg-red-50 border border-red-200 text-red-600 text-[11px] font-bold transition cursor-pointer tabular-nums';
                    } else {
                        btn.className = 'nominal-pill px-2 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition cursor-pointer tabular-nums';
                    }
                });
            };

            const showReceiptModal = (receipt) => {
                const modal = document.getElementById('receiptModal');
                document.getElementById('receiptMetaLine').textContent = `${receipt.number} • ${receipt.timestamp} • Kasir: ${receipt.cashier}`;

                document.getElementById('receiptItemsList').innerHTML = receipt.items.map(it => `
                    <div class="flex justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 truncate">${escapeHtml(it.name)}</p>
                            <p class="text-[10px] text-slate-500">${it.qty} ${escapeHtml(it.unit)} x ${formatRupiah(it.applied_price)} ${it.is_wholesale ? '(Grosir)' : ''}</p>
                        </div>
                        <span class="font-bold text-slate-900 shrink-0 tabular-nums">${formatRupiah(it.line_total)}</span>
                    </div>
                `).join('');

                document.getElementById('receiptSubtotal').textContent = formatRupiah(receipt.subtotal_retail);
                document.getElementById('receiptDiscount').textContent = '- ' + formatRupiah(receipt.wholesale_discount);
                document.getElementById('receiptTotal').textContent = formatRupiah(receipt.total_amount);
                document.getElementById('receiptMethodLabel').textContent = `Bayar (${receipt.payment_method})`;
                document.getElementById('receiptPaid').textContent = formatRupiah(receipt.cash_received);
                document.getElementById('receiptChange').textContent = formatRupiah(receipt.change_amount);

                modal.classList.remove('hidden');
            };

            const submitCheckout = async () => {
                if (state.cart.length === 0 || state.isSubmitting) return;
                const totals = computeCartTotals();
                if (state.paymentMethod === 'Tunai' && state.cashReceived < totals.grandTotal) {
                    showToast('Uang diterima masih kurang dari total pembayaran.', 'error');
                    return;
                }

                state.isSubmitting = true;
                checkoutBtn.disabled = true;
                checkoutBtnLabel.textContent = 'Memproses Transaksi...';

                try {
                    const response = await fetch(checkoutUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            demo_mode: isDemoCatalog,
                            receipt_number: state.receiptNumber,
                            payment_method: state.paymentMethod,
                            cash_received: state.paymentMethod === 'Tunai' ? state.cashReceived : totals.grandTotal,
                            items: state.cart,
                        }),
                    });

                    const data = await response.json();
                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Gagal memproses transaksi.');
                    }

                    // Kurangi stok lokal agar langsung sinkron di UI
                    state.cart.forEach(cItem => {
                        const prod = state.products.find(p => Number(p.id) === Number(cItem.id));
                        if (prod) {
                            prod.stock = Math.max(0, prod.stock - cItem.qty);
                        }
                    });

                    state.cart = [];
                    state.receiptSequence += 1;
                    state.receiptNumber = `#TRX-${new Date().toISOString().slice(0, 10).replace(/-/g, '')}-${String(state.receiptSequence).padStart(4, '0')}`;
                    activeReceiptNumberEl.textContent = state.receiptNumber;

                    renderProducts();
                    renderCart();

                    if (data.receipt) {
                        showReceiptModal(data.receipt);
                    } else {
                        showToast(data.message || 'Transaksi berhasil!');
                    }
                } catch (err) {
                    showToast(err.message || 'Terjadi kesalahan saat checkout.', 'error');
                } finally {
                    state.isSubmitting = false;
                    checkoutBtnLabel.textContent = 'Selesaikan Transaksi & Cetak Struk (F9)';
                    updatePaymentSummary();
                }
            };

            // Event Listeners
            productGrid.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-add-id]');
                if (!btn) return;
                addToCart(btn.dataset.addId, 1);
            });

            cartItemsContainer.addEventListener('click', (e) => {
                const removeBtn = e.target.closest('[data-remove-idx]');
                if (removeBtn) {
                    const idx = Number(removeBtn.dataset.removeIdx);
                    state.cart.splice(idx, 1);
                    renderCart();
                    return;
                }

                const deltaBtn = e.target.closest('[data-qty-delta]');
                if (deltaBtn) {
                    const idx = Number(deltaBtn.dataset.idx);
                    const delta = Number(deltaBtn.dataset.qtyDelta);
                    const item = state.cart[idx];
                    if (!item) return;

                    const nextQty = item.qty + delta;
                    if (nextQty <= 0) {
                        state.cart.splice(idx, 1);
                    } else if (nextQty > item.stock) {
                        showToast(`Stok maksimal ${item.name} hanya ${item.stock}.`, 'warn');
                    } else {
                        item.qty = nextQty;
                    }
                    renderCart();
                    return;
                }

                const wholesaleBtn = e.target.closest('[data-apply-wholesale-idx]');
                if (wholesaleBtn) {
                    applyWholesaleToCartItem(Number(wholesaleBtn.dataset.applyWholesaleIdx));
                }
            });

            cartItemsContainer.addEventListener('change', (e) => {
                const input = e.target.closest('[data-qty-input-idx]');
                if (!input) return;
                const idx = Number(input.dataset.qtyInputIdx);
                const item = state.cart[idx];
                if (!item) return;

                let val = parseInt(input.value, 10);
                if (isNaN(val) || val < 1) {
                    val = 1;
                } else if (val > item.stock) {
                    val = item.stock;
                    showToast(`Stok tersedia hanya ${item.stock} ${item.unit}.`, 'warn');
                }
                item.qty = val;
                renderCart();
            });

            clearCartBtn.addEventListener('click', () => {
                if (state.cart.length === 0) return;
                state.cart = [];
                renderCart();
                showToast('Keranjang belanja dikosongkan.', 'warn');
            });

            categoryPills.forEach(pill => {
                pill.addEventListener('click', () => {
                    state.activeCategory = pill.dataset.category;
                    categoryPills.forEach(p => {
                        const isActive = p === pill;
                        p.className = 'category-pill inline-flex items-center gap-1.5 px-3.5 py-2 text-xs rounded-xl whitespace-nowrap transition cursor-pointer ' +
                            (isActive ? 'bg-red-600 text-white font-semibold shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium');
                    });
                    renderProducts();
                });
            });

            barcodeSearchInput.addEventListener('input', () => {
                state.searchQuery = barcodeSearchInput.value;
                renderProducts();
            });

            searchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const q = barcodeSearchInput.value.trim().toLowerCase();
                if (!q) {
                    renderProducts();
                    return;
                }
                const exactBarcode = state.products.find(p => (p.sku || '').toLowerCase() === q);
                if (exactBarcode) {
                    addToCart(exactBarcode.id, 1);
                    barcodeSearchInput.value = '';
                    state.searchQuery = '';
                    renderProducts();
                    return;
                }
                state.searchQuery = q;
                renderProducts();
            });

            document.getElementById('resetCatalogFilterBtn').addEventListener('click', () => {
                state.activeCategory = 'all';
                state.searchQuery = '';
                barcodeSearchInput.value = '';
                categoryPills.forEach(p => {
                    const isActive = p.dataset.category === 'all';
                    p.className = 'category-pill inline-flex items-center gap-1.5 px-3.5 py-2 text-xs rounded-xl whitespace-nowrap transition cursor-pointer ' +
                        (isActive ? 'bg-red-600 text-white font-semibold shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium');
                });
                renderProducts();
            });

            paymentMethodBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    state.paymentMethod = btn.dataset.method;
                    paymentMethodBtns.forEach(b => {
                        const active = b === btn;
                        b.className = active
                            ? 'payment-method-btn bg-red-600 text-white font-bold py-3 px-2 rounded-xl shadow-md shadow-red-500/20 text-xs flex items-center justify-center gap-1.5 transition cursor-pointer'
                            : 'payment-method-btn bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-3 px-2 rounded-xl text-xs flex items-center justify-center gap-1.5 transition cursor-pointer';
                    });
                    updatePaymentSummary();
                });
            });

            cashReceivedInput.addEventListener('input', () => {
                const digits = cashReceivedInput.value.replace(/\D/g, '');
                const numeric = digits ? parseInt(digits, 10) : 0;
                state.cashReceived = numeric;
                cashReceivedInput.value = numeric ? formatNumberOnly(numeric) : '';
                highlightActiveNominalPill();
                updatePaymentSummary();
            });

            nominalPills.forEach(btn => {
                btn.addEventListener('click', () => {
                    const type = btn.dataset.nominalType;
                    if (type === 'exact') {
                        setCashInputValue(computeCartTotals().grandTotal);
                    } else if (type === 'add') {
                        setCashInputValue(state.cashReceived + Number(btn.dataset.amount));
                    } else {
                        setCashInputValue(Number(btn.dataset.amount));
                    }
                });
            });

            checkoutBtn.addEventListener('click', submitCheckout);

            // Header & Sub-header actions
            const notificationBtn = document.getElementById('notificationBtn');
            const notificationMenu = document.getElementById('notificationMenu');
            notificationBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                notificationMenu.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (notificationMenu && !notificationMenu.contains(e.target) && e.target !== notificationBtn) {
                    notificationMenu.classList.add('hidden');
                }
            });

            document.getElementById('mobileNavToggle')?.addEventListener('click', () => {
                document.getElementById('mobileNavMenu')?.classList.toggle('hidden');
            });

            document.getElementById('syncDataBtn').addEventListener('click', () => {
                const icon = document.getElementById('syncIcon');
                icon.classList.add('rotate-180');
                const latency = 18 + Math.floor(Math.random() * 14);
                document.getElementById('serverLatencyText').textContent = `Latensi Server: ${latency}ms`;
                setTimeout(() => {
                    icon.classList.remove('rotate-180');
                    showToast('Data stok & harga grosir berhasil disinkronkan.');
                }, 450);
            });

            // Switch Cashier Modal
            const switchCashierModal = document.getElementById('switchCashierModal');
            document.getElementById('switchCashierBtn').addEventListener('click', () => {
                switchCashierModal.classList.remove('hidden');
            });
            document.getElementById('closeSwitchCashierBtn').addEventListener('click', () => {
                switchCashierModal.classList.add('hidden');
            });
            document.querySelectorAll('.cashier-option').forEach(opt => {
                opt.addEventListener('click', () => {
                    document.getElementById('headerOperatorName').textContent = opt.dataset.cashierName;
                    document.getElementById('headerOperatorRole').textContent = opt.dataset.cashierRole;
                    document.getElementById('subHeaderOperatorName').textContent = opt.dataset.cashierName;
                    document.getElementById('subHeaderInitials').textContent = opt.dataset.cashierInitials;
                    document.getElementById('subHeaderShift').textContent = opt.dataset.cashierShift;
                    switchCashierModal.classList.add('hidden');
                    showToast(`Kasir aktif diganti ke ${opt.dataset.cashierName}.`);
                });
            });

            document.getElementById('logoutBtn')?.addEventListener('click', () => {
                showToast('Sesi kasir ditutup. Mengalihkan ke halaman keluar...', 'warn');
            });

            // Receipt Modal actions
            const receiptModal = document.getElementById('receiptModal');
            document.getElementById('closeReceiptModalBtn').addEventListener('click', () => receiptModal.classList.add('hidden'));
            document.getElementById('newTransactionBtn').addEventListener('click', () => {
                receiptModal.classList.add('hidden');
                barcodeSearchInput.focus();
            });
            document.getElementById('printReceiptBtn').addEventListener('click', () => window.print());

            // Keyboard Hotkeys (F2, F4, F9, ESC) & Footer triggers
            const triggerHotkey = (key) => {
                if (key === 'F2') {
                    barcodeSearchInput.focus();
                    barcodeSearchInput.select();
                } else if (key === 'F4') {
                    applyWholesaleToCartItem();
                } else if (key === 'F9') {
                    submitCheckout();
                } else if (key === 'Escape') {
                    if (!receiptModal.classList.contains('hidden')) {
                        receiptModal.classList.add('hidden');
                        return;
                    }
                    if (!switchCashierModal.classList.contains('hidden')) {
                        switchCashierModal.classList.add('hidden');
                        return;
                    }
                    if (barcodeSearchInput.value) {
                        barcodeSearchInput.value = '';
                        state.searchQuery = '';
                        renderProducts();
                        return;
                    }
                    if (state.cart.length > 0) {
                        state.cart = [];
                        renderCart();
                        showToast('Transaksi dibatalkan.', 'warn');
                    }
                }
            };

            document.addEventListener('keydown', (e) => {
                if (['F2', 'F4', 'F9', 'Escape'].includes(e.key)) {
                    e.preventDefault();
                    triggerHotkey(e.key);
                }
            });

            document.querySelectorAll('.hotkey-trigger').forEach(btn => {
                btn.addEventListener('click', () => triggerHotkey(btn.dataset.hotkey));
            });

            // Initial render
            renderProducts();
            renderCart();
        });
    </script>
</body>
</html>
