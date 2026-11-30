<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Manajemen Produk & Grosir - WarungKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700&amp;display=swap" rel="stylesheet"/>
    <style>
        @layer base { html, body { margin: 0; padding: 0; } body { overscroll-behavior: none; } }
        ::-webkit-scrollbar { display: none; }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-bright":"#f8f9ff","secondary-container":"#dae2fd","surface-container-lowest":"#ffffff","on-tertiary-fixed-variant":"#005320","tertiary":"#00682b","on-secondary":"#ffffff","on-tertiary-fixed":"#002109","on-primary":"#ffffff","surface-tint":"#bf0715","on-error-container":"#93000a","on-primary-fixed":"#410002","primary-fixed-dim":"#ffb4ab","primary":"#b70011","on-secondary-fixed":"#131b2e","primary-container":"#dc2626","secondary":"#565e74","surface-container-highest":"#d3e4fe","outline":"#916f6b","surface-container":"#e5eeff","background":"#f8f9ff","inverse-surface":"#213145","on-tertiary-container":"#e7ffe4","tertiary-fixed-dim":"#62df7d","error":"#ba1a1a","surface":"#f8f9ff","inverse-primary":"#ffb4ab","primary-fixed":"#ffdad6","surface-container-low":"#eff4ff","on-secondary-fixed-variant":"#3f465c","on-tertiary":"#ffffff","surface-container-high":"#dce9ff","secondary-fixed-dim":"#bec6e0","tertiary-container":"#008438","surface-dim":"#cbdbf5","on-background":"#0b1c30","tertiary-fixed":"#7ffc97","on-surface":"#0b1c30","outline-variant":"#e6bdb8","on-error":"#ffffff","on-primary-container":"#fff6f5","error-container":"#ffdad6","on-secondary-container":"#5c647a","on-primary-fixed-variant":"#93000b","on-surface-variant":"#5c403c","secondary-fixed":"#dae2fd","surface-variant":"#d3e4fe","inverse-on-surface":"#eaf1ff"},borderRadius:{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},spacing:{"space-md":"1rem","space-xl":"2rem","gutter":"1.25rem","margin-desktop":"2rem","gutter-desktop":"1.5rem","space-xs":"0.25rem","margin":"1.5rem","space-lg":"1.5rem","space-sm":"0.5rem"},fontFamily:{"currency-display-mobile":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"body-md":["Inter"],"label-lg":["Inter"],"currency-display":["Plus Jakarta Sans"],"label-md":["Inter"],"label-sm":["Inter"],"headline-lg-mobile":["Plus Jakarta Sans"],"body-sm":["Inter"],"body-lg":["Inter"],"headline-xl":["Plus Jakarta Sans"]}}}};</script>

    <style>
        .mobile-menu-btn, .sidebar-overlay { display: none; }
        @media (max-width: 1023px) {
            .sidebar-responsive { transform: translateX(-100%); transition: transform .25s ease; }
            .sidebar-responsive.sidebar-open { transform: translateX(0); }
            .sidebar-overlay.overlay-open { display: block; position: fixed; inset: 0; background: rgba(0,0,0,.38); z-index: 45; }
            .main-responsive { padding-left: 0 !important; }
            .header-responsive { left: 0 !important; padding-left: 1rem !important; padding-right: 1rem !important; gap: .75rem; }
            .mobile-menu-btn { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 40px; height: 40px; border-radius: .65rem; background: #eff4ff; color: #0b1c30; }
            .header-responsive > div:first-of-type { min-width: 0; }
            .header-responsive > div:first-of-type { flex: 1; }
            .header-responsive .branch-label { display: none; }
            main { width: 100%; }
            .workspace-responsive { grid-template-columns: minmax(0, 1fr) !important; }
            .form-panel-responsive { position: static !important; }
        }
        @media (max-width: 640px) {
            header { gap: .5rem; }
            .header-responsive > div:first-of-type { display: none !important; }
            main .px-gutter-desktop { padding-left: 1rem !important; padding-right: 1rem !important; }
            main .grid { gap: .75rem !important; }
            main h1 { font-size: 1.35rem !important; line-height: 1.4 !important; }
            main .page-actions { display: flex; flex-direction: column; width: 100%; }
            main .page-actions > * { width: 100%; justify-content: center; }
            main .filter-controls { align-items: stretch !important; }
            main .filter-controls > * { min-width: max-content; }
            main .table-card { max-width: 100%; }
            main table { min-width: 1000px; }
            main input, main select, main button { max-width: 100%; }
            main .form-panel-responsive input, main .form-panel-responsive select { box-sizing: border-box; }
        }
    </style>
\n</head>
<body class="bg-surface font-body-md text-on-surface antialiased">
    
    <div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed left-0 top-0 h-full w-64 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between sidebar-responsive">
        <div class="flex flex-col">
            <div class="h-16 px-space-md flex items-center gap-space-sm">
                <span class="font-headline-sm text-headline-sm text-primary tracking-tight">WarungKu</span>
                <span class="font-label-sm text-label-sm text-secondary">Retail &amp; POS</span>
            </div>
            <div class="px-space-md py-space-sm">
                <nav class="flex flex-col gap-space-xs">
                    <a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-colors" href="#">
                        <div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">space_dashboard</span><span class="font-label-lg text-label-lg">Dashboard</span></div>
                    </a>
                    <a class="flex items-center justify-between px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary-container font-label-lg font-bold shadow-sm" href="{{ route('admin.products.index') }}">
                        <div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">inventory_2</span><span class="font-label-lg text-label-lg">Produk &amp; Grosir</span></div>
                        <span class="px-space-xs py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm">{{ $products->count() }}</span>
                    </a>
                    <a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-colors" href="#">
                        <div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">group</span><span class="font-label-lg text-label-lg">Kelola User</span></div>
                    </a>
                    <a class="flex items-center justify-between px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-colors" href="#">
                        <div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">point_of_sale</span><span class="font-label-lg text-label-lg">Halaman Kasir</span></div>
                    </a>
                </nav>
            </div>
        </div>
        <div class="p-space-md">
            <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-error hover:bg-error-container transition-colors" href="#">
                <span class="material-symbols-outlined text-[20px]">logout</span><span class="font-label-lg text-label-lg">Keluar (Logout)</span>
            </a>
        </div>
    </aside>

    <div class="main-responsive pl-64">
        <!-- Header -->
        <header class="fixed top-0 left-64 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-gutter-desktop header-responsive">
            <button id="menuButton" type="button" onclick="toggleSidebar()" class="mobile-menu-btn" aria-label="Buka menu"><span class="material-symbols-outlined">menu</span></button>
            <div class="flex items-center gap-space-md">
                <div class="flex items-center gap-space-xs font-body-sm text-on-surface-variant">
                    <span class="font-label-md text-label-md text-on-surface">Toko Utama</span>
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    <span class="text-secondary">Panel Manajemen</span>
                </div>
                <div class="h-4 w-[1px] bg-outline-variant"></div>
                <div class="flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-surface-container-low text-on-surface">
                    <span class="material-symbols-outlined text-[16px] text-primary">storefront</span>
                    <span class="font-label-sm text-label-sm font-semibold">Cabang Utama - Pasar Baru</span>
                </div>
            </div>
            <div class="flex items-center gap-space-md">
                <div class="hidden xl:flex items-center gap-space-xs px-space-sm py-1 rounded-lg bg-surface-container text-on-surface">
                    <span class="material-symbols-outlined text-[16px] text-secondary">schedule</span>
                    <span class="font-label-sm text-label-sm">Senin, 24 Okt • 09:41 WIB</span>
                </div>
                <div class="h-8 w-[1px] bg-outline-variant"></div>
                <div class="flex items-center gap-space-sm">
                    <div class="flex flex-col text-left">
                        <span class="font-label-md text-label-md text-on-surface leading-none">Krisna Sayyidana</span>
                        <span class="font-label-sm text-label-sm text-primary font-semibold">Admin Toko</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="w-full pt-16 bg-surface">
            <div class="flex flex-col w-full">
                
                @if(session('success'))
                <div class="px-gutter-desktop pt-space-md">
                    <div class="p-4 bg-green-100 text-green-800 rounded-lg shadow-sm font-semibold">
                        {{ session('success') }}
                    </div>
                </div>
                @endif

                <!-- Top Alert Banner -->
                <div class="px-gutter-desktop pt-space-md">
                    <div class="flex items-center justify-between px-space-md py-space-sm rounded-lg bg-surface-container-low shadow-sm">
                        <div class="flex items-center gap-space-sm">
                            <span class="material-symbols-outlined text-primary-container text-[20px]" style="font-variation-settings: 'FILL' 1;">info</span>
                            <p class="font-body-sm text-body-sm text-on-surface">
                                <strong class="font-semibold text-on-surface">Aturan Grosir Aktif:</strong> Diskon kuantitas otomatis teraplikasi di Halaman Kasir saat kasir memindai jumlah barang di atas batas minimum.
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-tertiary font-semibold px-space-xs py-0.5 rounded-full bg-surface-container-lowest">
                            <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span> Sinkronisasi POS Realtime
                        </span>
                    </div>
                </div>

                <!-- Page Header -->
<div class="px-gutter-desktop pt-space-md pb-space-sm flex flex-col md:flex-row md:items-center justify-between gap-space-md">
    <div>
        <div class="flex items-center gap-2">
            <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Manajemen Produk &amp; Harga Grosir</h1>
            <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-semibold">{{ $products->count() }} SKU</span>
        </div>
        <p class="font-body-md text-body-md text-secondary mt-0.5">Kelola data inventaris warung, multi-satuan, batas stok menipis, dan skema harga grosir bertingkat.</p>
    </div>
    <div class="flex items-center gap-space-sm">
        <button class="flex items-center gap-2 px-space-md py-2.5 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container-low transition shadow-sm font-label-md text-label-md" type="button">
            <span class="material-symbols-outlined text-[18px]">file_download</span> Export Excel
        </button>
        <a href="#productTableBody" onclick="document.querySelector('input[name=\'sku\']').focus()" class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label-md font-bold shadow-md hover:bg-primary/90 transition">
            <span class="material-symbols-outlined text-[18px]">add_circle</span> + Tambah Produk
        </a>
    </div>
</div>

                <!-- Quick Metric Strip -->
                <div class="px-gutter-desktop py-space-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-desktop">
                        <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-between">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Total Produk Aktif</span>
                                <div class="font-headline-md text-headline-md text-on-surface mt-1 font-bold">{{ $products->count() }} <span class="font-body-md text-body-md text-secondary">SKU</span></div>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary-container">
                                <span class="material-symbols-outlined text-[26px]">inventory</span>
                            </div>
                        </div>
                        <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-between">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">SKU Berlaku Grosir</span>
                                <div class="font-headline-md text-headline-md text-on-surface mt-1 font-bold">{{ $products->where('wholesale_price', '>', 0)->count() }} <span class="font-body-md text-body-md text-secondary">Produk</span></div>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[26px]">local_offer</span>
                            </div>
                        </div>
                        <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-between">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Stok Perlu Restock</span>
                                <div class="font-headline-md text-headline-md text-error mt-1 font-bold">{{ $products->filter(fn($p) => $p->stock <= $p->min_stock)->count() }} <span class="font-body-md text-body-md text-error">Kritis</span></div>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-error-container flex items-center justify-center text-error">
                                <span class="material-symbols-outlined text-[26px]">warning</span>
                            </div>
                        </div>
                        <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-between">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Estimasi Nilai Barang</span>
                                <div class="font-headline-md text-headline-md text-on-surface mt-1 font-bold">Rp {{ number_format($products->sum(fn($p) => $p->stock * $p->purchase_price), 0, ',', '.') }}</div>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-tertiary">
                                <span class="material-symbols-outlined text-[26px]">payments</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search & Filter Controls -->
                <div class="px-gutter-desktop py-space-sm">
                    <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col lg:flex-row items-center justify-between gap-space-md">
                        <div class="relative w-full lg:w-96">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-secondary text-[20px]">search</span>
                            <input class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface font-body-md text-body-md text-on-surface placeholder:text-secondary focus:outline-none focus:ring-2 focus:ring-primary-container" placeholder="Cari nama atau barcode/kode produk..." type="text"/>
                        </div>
                        <div class="flex items-center gap-space-sm w-full lg:w-auto overflow-x-auto pb-2 lg:pb-0">
                            <select class="px-3.5 py-2.5 rounded-lg bg-surface text-on-surface font-label-md text-label-md border-0 focus:ring-2 focus:ring-primary-container">
                                <option value="">Semua Kategori</option>
                                <option value="Sembako">Sembako</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Makanan Ringan">Makanan Ringan</option>
                                <option value="Bumbu Dapur">Bumbu Dapur</option>
                            </select>
                            <select class="px-3.5 py-2.5 rounded-lg bg-surface text-on-surface font-label-md text-label-md border-0 focus:ring-2 focus:ring-primary-container">
                                <option value="">Semua Stok</option>
                                <option value="aman">Stok Aman (> 10)</option>
                                <option value="kritis">Stok Kritis</option>
                            </select>
                            <button class="flex items-center gap-2 px-3.5 py-2.5 rounded-lg bg-surface text-on-surface hover:bg-surface-container transition font-label-md text-label-md" type="button">
                                <span class="material-symbols-outlined text-[18px]">local_offer</span> Hanya Grosir
                            </button>
                            <button class="p-2.5 rounded-lg bg-surface text-on-surface hover:bg-surface-container transition" type="button" title="Reset Filter">
                                <span class="material-symbols-outlined text-[18px]">refresh</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Workspace Grid -->
                <div class="px-gutter-desktop py-space-sm pb-space-xl">
                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-desktop items-start workspace-responsive">
                        
                        <!-- Main Table (8 Columns - Kiri) -->
                        <div class="xl:col-span-8 flex flex-col bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
                            <div class="px-space-md py-space-md bg-surface-container-low flex items-center justify-between">
                                <span class="font-headline-sm text-headline-sm text-on-surface">Daftar Katalog Toko</span>
                            </div>

                            <div class="w-full overflow-x-auto">
                                <table class="w-full text-left font-body-md text-body-md border-collapse">
                                    <thead>
                                        <tr class="bg-surface font-label-sm text-label-sm uppercase tracking-wider text-secondary">
                                            <th class="py-3 px-space-md w-16">Gambar</th>
                                            <th class="py-3 px-space-md min-w-[200px]">Kode &amp; Nama Produk</th>
                                            <th class="py-3 px-space-sm w-32">Kategori</th>
                                            <th class="py-3 px-space-sm w-36">Stok</th>
                                            <th class="py-3 px-space-sm text-right w-32">Harga Eceran</th>
                                            <th class="py-3 px-space-md text-right w-44">Harga Grosir</th>
                                            <th class="py-3 px-space-md text-center w-24">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-surface-container" id="productTableBody">
                                        @forelse($products as $product)
                                        <tr class="hover:bg-surface-container-low/60 transition-colors group">
                                            <td class="py-3.5 px-space-md align-middle">
                                                <div class="w-12 h-12 rounded-lg bg-surface-container overflow-hidden flex items-center justify-center">
                                                    @if($product->image)
                                                        <img class="w-full h-full object-cover" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"/>
                                                    @else
                                                        <span class="material-symbols-outlined text-secondary text-[20px]">image</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-space-md align-middle">
                                                <div class="flex flex-col">
                                                    <span class="font-label-lg text-label-lg text-on-surface font-semibold group-hover:text-primary transition-colors">{{ $product->name }}</span>
                                                    <div class="flex items-center gap-1.5 mt-0.5">
                                                        <span class="font-label-sm text-label-sm text-secondary font-mono">{{ $product->sku }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-space-sm align-middle">
                                                <span class="inline-flex px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface">{{ $product->category }}</span>
                                            </td>
                                            <td class="py-3.5 px-space-sm align-middle">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $product->stock <= $product->min_stock ? 'bg-error-container text-on-error-container font-semibold' : 'bg-surface-container text-on-surface font-medium' }}">
                                                    <span class="w-2 h-2 rounded-full {{ $product->stock <= $product->min_stock ? 'bg-error animate-pulse' : 'bg-tertiary' }}"></span> 
                                                    Tersedia: {{ $product->stock }} {{ $product->unit ?? 'Pcs' }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-space-sm align-middle text-right font-semibold text-on-surface" style="font-variant-numeric: tabular-nums;">
                                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                            </td>
                                            <td class="py-3.5 px-space-md align-middle text-right">
                                                <div class="flex flex-col items-end">
                                                    @if($product->wholesale_price)
                                                        <span class="font-bold text-on-surface" style="font-variant-numeric: tabular-nums;">Rp {{ number_format($product->wholesale_price, 0, ',', '.') }} <span class="font-body-sm text-secondary font-normal">/ {{ $product->unit ?? 'Pcs' }}</span></span>
                                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm font-bold mt-1">
                                                            Min. {{ $product->wholesale_min_qty }} unit
                                                        </span>
                                                    @else
                                                        <span class="text-secondary italic text-xs">Eceran Saja</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-space-md align-middle text-center">
                                                <div class="flex items-center justify-center gap-1">
                                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="p-1.5 rounded-md hover:bg-surface-container text-secondary hover:text-primary transition" title="Edit">
                                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                                    </a>
                                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-1.5 rounded-md hover:bg-error-container text-secondary hover:text-error transition" title="Hapus">
                                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-8 text-secondary">
                                                Belum ada data produk di database WarungKu. Silakan tambah produk lewat panel di samping.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Right Form Panel (4 Columns - Kanan) -->
                        <div class="xl:col-span-4 sticky top-20 flex flex-col gap-4 form-panel-responsive">
                            <div class="bg-surface-container-lowest rounded-xl shadow-md overflow-hidden relative">
                                <div class="h-1.5 w-full bg-primary-container"></div>
                                <div class="p-space-md pb-space-sm flex items-center justify-between">
                                    <h3 class="font-headline-sm text-headline-sm text-on-surface leading-tight">Tambah / Ubah Produk</h3>
                                </div>

                                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-space-md pt-0 flex flex-col gap-space-sm">
                                    @csrf

                                    <div class="flex flex-col gap-1">
                                        <label class="font-label-md text-on-surface font-semibold">Kode Produk (SKU)</label>
                                        <input class="w-full px-3.5 py-2 rounded-lg bg-surface text-on-surface focus:ring-2 focus:ring-primary-container" name="sku" type="text" placeholder="PRD-001" required/>
                                    </div>

                                    <div class="flex flex-col gap-1">
                                        <label class="font-label-md text-on-surface font-semibold">Nama Produk</label>
                                        <input class="w-full px-3.5 py-2 rounded-lg bg-surface text-on-surface" name="name" placeholder="Contoh: Kopi Bubuk" type="text" required/>
                                    </div>

                                    <div class="flex flex-col gap-1">
                                        <label class="font-label-md text-on-surface font-semibold">Kategori</label>
                                        <select class="w-full px-3.5 py-2 rounded-lg bg-surface text-on-surface" name="category" required>
                                            <option value="Sembako">Sembako</option>
                                            <option value="Minuman">Minuman</option>
                                            <option value="Makanan Ringan">Makanan Ringan</option>
                                            <option value="Bumbu Dapur">Bumbu Dapur</option>
                                        </select>
                                    </div>

                                    <div class="flex flex-col gap-1">
                                        <label class="font-label-md text-on-surface font-semibold">Upload Gambar Produk</label>
                                        <input class="w-full text-sm text-secondary" name="image" type="file"/>
                                    </div>

                                    <div class="grid grid-cols-2 gap-space-sm">
                                        <div class="flex flex-col gap-1">
                                            <label class="font-label-md text-on-surface font-semibold">Stok Awal</label>
                                            <input class="w-full px-3.5 py-2 rounded-lg bg-surface text-on-surface" name="stock" type="number" value="10" min="0" required/>
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="font-label-md text-on-surface font-semibold">Satuan</label>
                                            <select class="w-full px-3.5 py-2 rounded-lg bg-surface text-on-surface" name="unit" required>
                                                <option value="Pcs">Pcs / Bungkus</option>
                                                <option value="Kg">Kg</option>
                                                <option value="Dus">Dus</option>
                                                <option value="Liter">Liter</option>
                                                <option value="Renteng">Renteng</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-space-sm">
                                        <div class="flex flex-col gap-1">
                                            <label class="font-label-md text-on-surface font-semibold">Min. Stok</label>
                                            <input class="w-full px-3.5 py-2 rounded-lg bg-surface text-on-surface" name="min_stock" type="number" value="5" min="0" required/>
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label class="font-label-md text-on-surface font-semibold">Harga Beli / Modal</label>
                                            <input class="w-full px-3.5 py-2 rounded-lg bg-surface text-on-surface" name="purchase_price" type="number" value="10000" min="0" required/>
                                        </div>
                                    </div>

                                    <div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-2.5 mt-1">
                                        <div class="flex flex-col gap-1">
                                            <label class="font-label-md text-on-surface font-semibold">Harga Jual Eceran (Rp)</label>
                                            <input class="w-full px-3.5 py-2 rounded-lg bg-surface-container-lowest font-semibold" name="selling_price" type="number" value="15000" min="0" required/>
                                        </div>
                                        <div class="grid grid-cols-2 gap-space-xs">
                                            <div class="flex flex-col gap-1">
                                                <label class="font-label-md text-on-surface font-semibold">Harga Grosir (Rp)</label>
                                                <input class="w-full px-3.5 py-2 rounded-lg bg-surface-container-lowest font-semibold" name="wholesale_price" type="number" value="13500" min="0"/>
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <label class="font-label-md text-on-surface font-semibold">Min. Qty Grosir</label>
                                                <input class="w-full px-3.5 py-2 rounded-lg bg-surface-container-lowest font-semibold" name="wholesale_min_qty" type="number" value="5" min="1"/>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 pt-space-xs mt-1">
                                        <button class="px-4 py-2.5 rounded-lg bg-surface-container text-on-surface font-label-md font-semibold hover:bg-surface-container-high transition w-1/3 text-center" type="reset">
                                            Batal
                                        </button>
                                        <button class="px-space-lg py-2.5 rounded-lg bg-primary-container text-on-primary font-label-lg font-bold shadow-md hover:bg-primary transition w-2/3 text-center" type="submit">
                                            Simpan Produk
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('sidebar-open');
            overlay.classList.toggle('overlay-open');
        }
    </script>
\n</body>
</html>