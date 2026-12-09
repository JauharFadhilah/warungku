@extends('layouts.app')

@section('title', 'Manajemen Produk & Harga Grosir')

@section('content')
<div x-data="productManager({
        createUrl: @js(route('produk.store')),
        baseUrl: @js(url('/produk')),
        defaultCategoryId: @js($categories->first()?->id ?? ''),
        initialEditProduct: @js($editingProductPayload)
    })"
     class="space-y-6">

    <!-- Notifikasi Flash Message -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between gap-3">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold cursor-pointer">✕</button>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium flex items-start justify-between gap-3" role="alert">
            <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900 font-bold cursor-pointer shrink-0">✕</button>
        </div>
    @endif

    <!-- 2. PAGE HEADER & TOMBOL AKSI -->
    <section class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 tracking-wider uppercase">
                <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                </svg>
                <span>KATALOG &amp; HARGA GROSIR BERTINGKAT</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">
                Manajemen Produk &amp; Harga Grosir
            </h1>

            <p class="text-sm text-slate-500 max-w-2xl">
                Kelola katalog SKU retail, penentuan skema harga grosir (tiering), stok barang, dan kategori produk secara terpusat.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('produk.export') }}" class="inline-flex items-center gap-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm py-2.5 px-4 rounded-xl shadow-2xs transition">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12l-3-3m0 0l-3 3m3-3v6m-1.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                <span>Export Katalog CSV</span>
            </a>

            <button type="button"
                    @click="openCreateModal()"
                    class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold text-sm py-2.5 px-4 rounded-xl shadow-md shadow-red-500/20 transition cursor-pointer">
                <svg class="w-4 h-4 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Produk Baru</span>
            </button>
        </div>
    </section>

    <!-- 3. GRID 4 KARTU RINGKASAN METRIC -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <!-- Card 1 -->
        <article class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">KATALOG &amp; SKU AKTIF</p>
                    <div class="mt-2 flex items-baseline gap-1.5">
                        <span class="text-2xl sm:text-[26px] font-extrabold text-slate-800 tracking-tight tabular-nums">{{ number_format($metrics['total_sku'], 0, ',', '.') }}</span>
                        <span class="text-xs font-semibold text-slate-500">Produk Retail</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </div>
            </div>
            <div class="bg-slate-50/70 border-t border-slate-100 px-5 py-3 flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span>100% Tersinkronisasi Kasir POS</span>
            </div>
        </article>

        <!-- Card 2 -->
        <article class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">SKU HARGA GROSIR</p>
                    <div class="mt-2 flex items-baseline gap-1.5">
                        <span class="text-2xl sm:text-[26px] font-extrabold text-slate-800 tracking-tight tabular-nums">{{ number_format($metrics['total_grosir'], 0, ',', '.') }}</span>
                        <span class="text-xs font-semibold text-slate-500">Produk Tiering</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>
            </div>
            <div class="bg-slate-50/70 border-t border-slate-100 px-5 py-3 flex items-center justify-between text-xs">
                <span class="text-red-600 font-semibold">Skema Min. Pembelian Dus/Karton</span>
            </div>
        </article>

        <!-- Card 3 -->
        <article class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">PERINGATAN STOK</p>
                    <div class="mt-2 flex items-baseline gap-1.5">
                        <span class="text-2xl sm:text-[26px] font-extrabold text-red-600 tracking-tight tabular-nums">{{ $metrics['low_stock'] }}</span>
                        <span class="text-xs font-bold text-red-600/80">SKU Menipis</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-red-100/80 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
            </div>
            <div class="{{ $metrics['low_stock'] > 0 ? 'bg-red-50/50 border-red-100/70' : 'bg-slate-50/70 border-slate-100' }} border-t px-5 py-3 flex items-center justify-between text-xs">
                <span class="text-slate-500">Di bawah batas minimum</span>
                <a href="{{ route('produk.index', ['tipe_harga' => 'low_stock']) }}" class="font-semibold text-red-600 hover:text-red-700 transition">
                    Restock Sekarang -&gt;
                </a>
            </div>
        </article>

        <!-- Card 4 -->
        <article class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">NILAI INVENTARIS GUDANG</p>
                    <div class="mt-2">
                        <span class="text-2xl sm:text-[26px] font-extrabold text-slate-800 tracking-tight tabular-nums">
                            Rp {{ number_format($metrics['inventory_value'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205l3 1m1.5.5l-1.5-.5M6.75 7.364V3h-3v18m3-13.636l10.5-3.819" />
                    </svg>
                </div>
            </div>
            <div class="bg-slate-50/70 border-t border-slate-100 px-5 py-3 flex items-center justify-between text-xs">
                <span class="text-emerald-600 font-semibold">HPP Terdata &bull; Margin Rata-rata {{ $metrics['avg_margin'] }}%</span>
            </div>
        </article>
    </section>

    <!-- 4, 5 & 6. FILTER TOOLBAR, TABEL KATALOG & PAGINATION -->
    <section class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">

        <!-- Filter & Search Toolbar -->
        <form id="filterForm" method="GET" action="{{ route('produk.index') }}" class="p-5 border-b border-slate-100 flex flex-col xl:flex-row xl:items-center justify-between gap-4">
            <input type="hidden" name="kategori" id="kategoriInput" value="{{ request('kategori', 'all') }}">

            <!-- Pencarian -->
            <div class="relative w-full xl:w-80 shrink-0">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari nama produk, SKU, barcode..."
                    class="w-full pl-10 pr-4 py-2 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition"
                >
            </div>

            <!-- Filter Kategori Pill Dinamis -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 xl:pb-0">
                @php
                    $activeCat = request('kategori', 'all');
                @endphp
                <button
                    type="button"
                    onclick="selectCategory('all')"
                    class="px-3.5 py-1.5 rounded-xl text-xs whitespace-nowrap transition cursor-pointer {{ $activeCat === 'all'
                        ? 'bg-red-50 text-red-600 font-semibold border border-red-200'
                        : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70 font-medium border border-transparent' }}">
                    Semua Produk
                </button>
                @foreach($categories as $category)
                    <button
                        type="button"
                        onclick="selectCategory('{{ $category->slug }}')"
                        class="px-3.5 py-1.5 rounded-xl text-xs whitespace-nowrap transition cursor-pointer {{ $activeCat === $category->slug
                            ? 'bg-red-50 text-red-600 font-semibold border border-red-200'
                            : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70 font-medium border border-transparent' }}">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <!-- Filter Tipe Harga -->
            <div class="w-full sm:w-auto shrink-0">
                <select name="tipe_harga" onchange="this.form.submit()" class="w-full sm:w-64 px-3.5 py-2 text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:bg-white focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition cursor-pointer">
                    <option value="all" @selected(request('tipe_harga') === 'all')>Semua Tipe Harga (Ecer &amp; Grosir)</option>
                    <option value="grosir" @selected(request('tipe_harga') === 'grosir')>Khusus Memiliki Harga Grosir</option>
                    <option value="ecer" @selected(request('tipe_harga') === 'ecer')>Khusus Harga Eceran Saja</option>
                    <option value="low_stock" @selected(request('tipe_harga') === 'low_stock')>Stok Menipis (Di Bawah Batas Min.)</option>
                </select>
            </div>
        </form>

        <!-- Tabel Katalog Produk -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 px-5">PRODUK &amp; SKU</th>
                        <th class="py-3.5 px-4">KATEGORI</th>
                        <th class="py-3.5 px-4">STOK TERSEDIA</th>
                        <th class="py-3.5 px-4">HARGA ECERAN</th>
                        <th class="py-3.5 px-4">SKEMA HARGA GROSIR (TIERING)</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($products as $product)
                        @php
                            $minStock = $product->effectiveMinStock();
                            $isLow = $product->stock_qty < $minStock;
                            $productPayload = [
                                'id' => $product->id,
                                'sku' => $product->sku,
                                'barcode' => $product->barcode ?? '',
                                'name' => $product->name,
                                'category_id' => $product->category_id,
                                'unit' => strtolower((string) ($product->unit ?: 'pcs')),
                                'stock_qty' => (int) $product->stock_qty,
                                'min_stock' => $minStock,
                                'buy_price' => (float) $product->buy_price,
                                'sell_price_retail' => (float) $product->sell_price_retail,
                                'image_url' => $product->imageUrl(),
                                'wholesales' => $product->wholesales
                                    ->sortBy('min_qty')
                                    ->values()
                                    ->map(fn ($tier): array => [
                                        'min_qty' => (int) $tier->min_qty,
                                        'wholesale_price' => (float) $tier->wholesale_price,
                                    ])
                                    ->all(),
                            ];
                            $deletePayload = [
                                'id' => $product->id,
                                'name' => $product->name,
                                'sku' => $product->sku,
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <!-- 1. Produk & SKU -->
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3.5">
                                    @if($product->thumbnail_url)
                                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-extrabold text-sm shrink-0">
                                            {{ str($product->name)->substr(0, 2)->upper() }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800 group-hover:text-red-600 transition-colors truncate">
                                            {{ $product->name }}
                                        </p>
                                        <p class="text-xs text-slate-400 mt-0.5 font-medium">
                                            SKU: <span class="text-slate-500 font-semibold">{{ $product->sku }}</span>
                                            @if($product->barcode)
                                                &bull; Barcode: {{ $product->barcode }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- 2. Kategori -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100/80">
                                    {{ $product->category_name }}
                                </span>
                            </td>

                            <!-- 3. Stok Tersedia -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    <span class="font-bold text-slate-800 text-xs sm:text-sm">
                                        {{ $product->stock_qty }} {{ ucfirst((string) $product->unit) }}
                                        <span class="text-slate-400 font-normal text-xs">(Min. {{ $minStock }})</span>
                                    </span>
                                    @if($isLow)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-600 border border-red-200/70">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                                            Stok Menipis
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Stok Cukup
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- 4. Harga Eceran -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="font-extrabold text-slate-800 tabular-nums">
                                    Rp {{ number_format($product->retail_price, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-slate-400 font-medium">/ {{ $product->unit }}</span>
                            </td>

                            <!-- 5. Skema Harga Grosir (Tiering) -->
                            <td class="py-4 px-4">
                                @if($product->wholesales->isNotEmpty())
                                    <div class="bg-slate-50 border border-slate-200/70 rounded-xl px-3 py-2 space-y-1 min-w-[235px]">
                                        @foreach($product->wholesales->sortBy('min_qty')->values() as $index => $tier)
                                            <div class="flex items-center justify-between gap-3 text-xs">
                                                <span class="text-slate-500 font-medium">
                                                    <strong class="text-slate-700">T{{ $index + 1 }}:</strong> &ge; {{ $tier->min_qty }} {{ $product->unit }}
                                                </span>
                                                <span class="font-bold text-red-600 whitespace-nowrap tabular-nums">
                                                    Rp {{ number_format($tier->wholesale_price, 0, ',', '.') }} / {{ $product->unit }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs italic text-slate-400">Hanya harga eceran</span>
                                @endif
                            </td>

                            <!-- 6. Status -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    {{ $product->wholesales->isNotEmpty() ? 'Aktif Ecer & Grosir' : 'Aktif Eceran' }}
                                </span>
                            </td>

                            <!-- 7. Aksi -->
                            <td class="py-4 px-5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button"
                                            @click='openEditModal(@json($productPayload), false)'
                                            class="p-2 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 transition cursor-pointer"
                                            title="Ubah Data Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                    </button>

                                    <button type="button"
                                            @click='openEditModal(@json($productPayload), true)'
                                            class="p-2 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 transition cursor-pointer"
                                            title="Ubah Tiering Harga Grosir">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                                        </svg>
                                    </button>

                                    <button type="button"
                                            @click='openDeleteConfirm(@json($deletePayload))'
                                            class="p-2 rounded-lg text-slate-500 hover:text-red-600 hover:bg-red-50 transition cursor-pointer"
                                            title="Hapus Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 text-sm">
                                Tidak ada produk yang sesuai dengan filter atau kata kunci pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <div class="px-5 sm:px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-slate-500">
                Menampilkan <span class="font-semibold text-slate-700">{{ $products->count() }}</span> dari
                <span class="font-semibold text-slate-700">{{ $products->total() }}</span> produk terdaftar
            </p>

            @if($products->hasPages())
                <div class="flex items-center gap-1.5">
                    @if($products->onFirstPage())
                        <button type="button" disabled class="px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-xs font-medium text-slate-400 cursor-not-allowed">
                            Sebelumnya
                        </button>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                            Sebelumnya
                        </a>
                    @endif

                    @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                        @if($page == $products->currentPage())
                            <span class="w-8 h-8 rounded-lg bg-red-600 text-white text-xs font-bold shadow-xs flex items-center justify-center">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold flex items-center justify-center transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    @if($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                            Selanjutnya
                        </a>
                    @else
                        <button type="button" disabled class="px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-xs font-medium text-slate-400 cursor-not-allowed">
                            Selanjutnya
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- Komponen Modal Terpadu Tambah/Ubah Produk & Modal Konfirmasi Hapus -->
    @include('produk.partials.modal-produk')
    @include('produk.partials.modal-delete-product')
</div>
@endsection

@push('scripts')
<script>
    function selectCategory(slug) {
        document.getElementById('kategoriInput').value = slug;
        document.getElementById('filterForm').submit();
    }

    function productManager(config) {
        return {
            createActionUrl: config.createUrl,
            baseUrl: config.baseUrl,
            defaultCategoryId: config.defaultCategoryId,

            openProductModal: false,
            openDeleteModal: false,
            mode: 'create',
            isDragging: false,
            isSubmitting: false,
            photoPreviewUrl: '',
            objectPreviewUrl: null,
            photoError: '',
            updateActionUrl: '',

            form: {
                id: null,
                sku: '',
                barcode: '',
                name: '',
                category_id: config.defaultCategoryId,
                unit: 'pcs',
                stock_qty: 0,
                min_stock: 10,
                buy_price: '',
                sell_price_retail: '',
                remove_photo: false,
                tiers: [],
            },

            deleteTarget: {
                id: null,
                name: '',
                sku: '',
                actionUrl: '',
            },

            init() {
                if (config.initialEditProduct) {
                    this.openEditModal(config.initialEditProduct, false);
                }
            },

            revokePreviewObjectUrl() {
                if (this.objectPreviewUrl) {
                    URL.revokeObjectURL(this.objectPreviewUrl);
                    this.objectPreviewUrl = null;
                }
            },

            resetPhotoInput() {
                if (this.$refs.photoInput) {
                    this.$refs.photoInput.value = '';
                }
            },

            openCreateModal() {
                this.mode = 'create';
                this.isSubmitting = false;
                this.photoError = '';
                this.revokePreviewObjectUrl();
                this.resetPhotoInput();
                this.photoPreviewUrl = '';
                this.updateActionUrl = '';

                this.form = {
                    id: null,
                    sku: '',
                    barcode: '',
                    name: '',
                    category_id: this.defaultCategoryId,
                    unit: 'pcs',
                    stock_qty: 0,
                    min_stock: 10,
                    buy_price: '',
                    sell_price_retail: '',
                    remove_photo: false,
                    tiers: [],
                };

                this.openProductModal = true;
            },

            openEditModal(product, focusTiering = false) {
                this.mode = 'edit';
                this.isSubmitting = false;
                this.photoError = '';
                this.revokePreviewObjectUrl();
                this.resetPhotoInput();
                this.photoPreviewUrl = product.image_url || '';
                this.updateActionUrl = `${this.baseUrl}/${product.id}`;

                this.form = {
                    id: product.id,
                    sku: product.sku || '',
                    barcode: product.barcode || '',
                    name: product.name || '',
                    category_id: product.category_id || this.defaultCategoryId,
                    unit: product.unit || 'pcs',
                    stock_qty: Number(product.stock_qty ?? 0),
                    min_stock: Number(product.min_stock ?? 10),
                    buy_price: product.buy_price !== null && product.buy_price !== '' ? Number(product.buy_price) : '',
                    sell_price_retail: Number(product.sell_price_retail ?? 0),
                    remove_photo: false,
                    tiers: Array.isArray(product.wholesales)
                        ? product.wholesales.map((t) => ({
                            min_qty: Number(t.min_qty),
                            wholesale_price: Number(t.wholesale_price),
                        }))
                        : [],
                };

                if (focusTiering && this.form.tiers.length === 0) {
                    this.addTier();
                }

                this.openProductModal = true;

                if (focusTiering) {
                    this.$nextTick(() => {
                        this.$refs.tieringSection?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    });
                }
            },

            closeProductModal() {
                this.openProductModal = false;
                this.isDragging = false;
            },

            applyPhotoFile(file) {
                this.photoError = '';
                if (!file) return;

                const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    this.photoError = 'Format foto harus JPG, PNG, atau WEBP.';
                    this.resetPhotoInput();
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    this.photoError = 'Ukuran file foto maksimal 2 MB.';
                    this.resetPhotoInput();
                    return;
                }

                this.revokePreviewObjectUrl();
                this.objectPreviewUrl = URL.createObjectURL(file);
                this.photoPreviewUrl = this.objectPreviewUrl;
                this.form.remove_photo = false;
            },

            handlePhotoSelect(event) {
                const file = event.target.files?.[0];
                this.applyPhotoFile(file);
            },

            handlePhotoDrop(event) {
                this.isDragging = false;
                const file = event.dataTransfer?.files?.[0];
                if (!file) return;

                if (this.$refs.photoInput && typeof DataTransfer !== 'undefined') {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    this.$refs.photoInput.files = dt.files;
                }
                this.applyPhotoFile(file);
            },

            removePhoto() {
                this.revokePreviewObjectUrl();
                this.resetPhotoInput();
                this.photoPreviewUrl = '';
                this.photoError = '';
                this.form.remove_photo = true;
            },

            addTier() {
                const lastTier = this.form.tiers[this.form.tiers.length - 1];
                const suggestedQty = lastTier && Number(lastTier.min_qty) >= 2
                    ? Number(lastTier.min_qty) * 2
                    : 5;
                const retail = Number(this.form.sell_price_retail || 0);
                const suggestedPrice = retail > 0 ? Math.round(retail * 0.9) : '';

                this.form.tiers.push({
                    min_qty: suggestedQty,
                    wholesale_price: suggestedPrice,
                });
            },

            removeTier(index) {
                this.form.tiers.splice(index, 1);
            },

            tierDiscountPct(tier) {
                const retail = Number(this.form.sell_price_retail || 0);
                const wholesale = Number(tier.wholesale_price || 0);
                if (retail <= 0 || wholesale <= 0 || wholesale >= retail) {
                    return 0;
                }
                return Math.round(((retail - wholesale) / retail) * 100);
            },

            openDeleteConfirm(product) {
                this.deleteTarget = {
                    id: product.id,
                    name: product.name,
                    sku: product.sku,
                    actionUrl: `${this.baseUrl}/${product.id}`,
                };
                this.openDeleteModal = true;
            },

            closeDeleteModal() {
                this.openDeleteModal = false;
            },
        };
    }
</script>
@endpush
