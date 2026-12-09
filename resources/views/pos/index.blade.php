@extends('layouts.app')

@section('title', 'Halaman Transaksi Kasir POS')
@section('main_spacing', 'py-4 sm:py-5 pb-24 lg:pb-5 space-y-4 sm:space-y-5')

@push('styles')
    <style>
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
            #receiptPrintArea,
            #receiptPrintArea * {
                visibility: visible !important;
            }
            #receiptPrintArea {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 80mm !important;
                padding: 8mm 5mm !important;
                background: #ffffff !important;
                box-shadow: none !important;
                border: none !important;
                color: #0f172a !important;
            }
        }
    </style>
@endpush

@section('footer_extra')
    <span>Cabang Aktif: {{ $activeBranch }}</span>
@endsection

@section('content')
    @php
        $authUser = auth()->user();
        $cashierName = $authUser?->name ?? 'Kasir WarungKu';
        $cashierInitials = $authUser?->initials() ?? 'WK';
    @endphp

    <!-- SUB-HEADER BAR POS -->
    <section class="bg-white border border-slate-100 rounded-2xl p-3.5 sm:px-4 sm:py-3 shadow-sm flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-4 min-w-0">
                <!-- Badge WarungKu POS v2.4 -->
                <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl bg-red-50 text-red-600 border border-red-100 text-xs font-extrabold tracking-tight shrink-0">
                    <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625h1.5m3 0h1.5m-4.5 3h1.5m3 0h1.5m-4.5 3h4.5" />
                    </svg>
                    WarungKu POS v1.0
                </span>

                <span class="hidden sm:block h-5 w-px bg-slate-200"></span>

                <!-- Nama Kasir Shift Aktif -->
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $cashierInitials }}
                    </span>
                    <div class="leading-tight min-w-0">
                        <p class="text-xs font-bold text-slate-800 truncate">{{ $cashierName }}</p>
                        <p class="text-[11px] font-medium text-slate-400 truncate">{{ $shiftLabel }}</p>
                    </div>
                </div>

                <span class="hidden sm:block h-5 w-px bg-slate-200"></span>

                <!-- Nomor Invoice Otomatis -->
                <div class="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs max-w-full">
                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span class="text-slate-400 font-medium">Nota:</span>
                    <span id="posInvoiceNumber" class="font-extrabold text-slate-800 tracking-tight truncate">{{ $invoiceNumber }}</span>
                </div>

                <!-- Status Terminal -->
                <div class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-700">
                    <span class="relative flex h-2.5 w-2.5 shrink-0">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    <span>{{ $terminalCode }}</span>
                </div>
            </div>

            <!-- Kanan Sub-Header: Sinkron Data & Ganti Kasir -->
            <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 sm:gap-2.5 w-full xl:w-auto shrink-0">
                <button type="button"
                        id="btnSyncCatalog"
                        class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 transition cursor-pointer">
                    <svg id="syncIcon" class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Sinkron Data</span>
                </button>

                <form method="POST" action="{{ route('logout') }}" class="contents sm:inline">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200/70 text-xs font-bold text-red-600 transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        <span>Ganti Kasir</span>
                    </button>
                </form>
            </div>
        </section>

        <!-- TOAST FEEDBACK -->
        <div id="posToast" class="hidden fixed bottom-20 lg:bottom-16 left-4 right-4 sm:left-auto sm:right-6 z-50 sm:max-w-sm rounded-2xl px-4 py-3 shadow-xl border text-xs font-semibold flex items-center gap-2.5 transition-all"></div>

        <!-- 2. LAYOUT UTAMA SPLIT SCREEN 2 KOLOM -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            <!-- KOLOM KIRI (2/3 Width) - KATALOG & PENCARIAN -->
            <section class="lg:col-span-8 space-y-4">

                <!-- a. Barcode & Search Bar + b. Filter Kategori Produk -->
                <div class="bg-white border border-slate-100 rounded-2xl p-3.5 sm:p-4 shadow-sm space-y-3">
                    <!-- Search Bar -->
                    <div class="flex items-center gap-2 sm:gap-2.5">
                        <div class="relative flex-1 min-w-0">
                            <span class="pointer-events-none absolute inset-y-0 left-0 pl-3 sm:pl-3.5 flex items-center text-slate-400">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625h1.5m3 0h1.5m-4.5 3h1.5m3 0h1.5m-4.5 3h4.5" />
                                </svg>
                            </span>
                            <input
                                id="posSearchInput"
                                type="text"
                                autocomplete="off"
                                placeholder="Pindai barcode atau ketik nama barang... [F2]"
                                class="w-full pl-9 sm:pl-11 pr-3 sm:pr-14 py-2.5 sm:py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition"
                            >
                            <kbd class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[11px] font-bold text-slate-400 absolute right-3 top-1/2 -translate-y-1/2">
                                F2
                            </kbd>
                        </div>

                        <button
                            id="btnSearchPos"
                            type="button"
                            class="bg-red-600 hover:bg-red-700 text-white font-bold px-3.5 sm:px-6 py-2.5 sm:py-3 rounded-xl text-xs sm:text-sm shadow-sm shadow-red-600/20 inline-flex items-center justify-center gap-1.5 sm:gap-2 transition cursor-pointer shrink-0">
                            <svg class="w-4 h-4 stroke-[2.4]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <span>Cari</span>
                        </button>
                    </div>

                    <!-- Filter Kategori Produk -->
                    @php
                        $defaultCategoryPills = [
                            ['slug' => 'all', 'name' => 'Semua Produk'],
                            ['slug' => 'sembako', 'name' => 'Sembako'],
                            ['slug' => 'minuman-dingin', 'name' => 'Minuman Dingin'],
                            ['slug' => 'snack-biskuit', 'name' => 'Snack & Biskuit'],
                            ['slug' => 'bumbu-dapur', 'name' => 'Bumbu Dapur'],
                        ];
                        $renderedSlugs = array_column($defaultCategoryPills, 'slug');
                        foreach ($categories as $category) {
                            if (! in_array($category->slug, $renderedSlugs, true)) {
                                $defaultCategoryPills[] = ['slug' => $category->slug, 'name' => $category->name];
                                $renderedSlugs[] = $category->slug;
                            }
                        }
                    @endphp
                    <div id="categoryFilterBar" class="flex items-center gap-2 overflow-x-auto pb-0.5">
                        @foreach ($defaultCategoryPills as $pill)
                            <button
                                type="button"
                                data-category-pill="{{ $pill['slug'] }}"
                                class="category-pill px-4 py-2 rounded-xl text-xs whitespace-nowrap transition cursor-pointer {{ $pill['slug'] === 'all'
                                    ? 'bg-red-600 text-white font-bold shadow-sm shadow-red-600/20 border border-red-600'
                                    : 'bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold border border-slate-200/80' }}">
                                {{ $pill['name'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- c. Grid Kartu Produk (2 Kolom di HP, 3 Kolom di Desktop) -->
                <div id="productCatalogGrid" class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-2.5 sm:gap-4">
                    @forelse ($productsPayload as $item)
                        @php
                            $firstTier = $item['wholesales'][0] ?? null;
                            $badgeToneClass = match ($item['variant_badge_tone']) {
                                'emerald' => 'bg-emerald-600 text-white',
                                'red' => 'bg-red-600 text-white',
                                default => 'bg-slate-800/85 text-white',
                            };
                        @endphp
                        <article
                            data-product-card="{{ $item['id'] }}"
                            class="bg-white border border-slate-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-md hover:border-red-200 transition flex flex-col">
                            <!-- Gambar Thumbnail + Overlay Stok + Varian Badge -->
                            <div class="relative h-28 sm:h-36 bg-slate-100 overflow-hidden">
                                @if ($item['image_url'])
                                    <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 font-extrabold text-lg sm:text-xl">
                                        {{ str($item['name'])->substr(0, 2)->upper() }}
                                    </div>
                                @endif

                                <span data-stock-badge="{{ $item['id'] }}"
                                      class="absolute top-2 left-2 sm:top-2.5 sm:left-2.5 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-lg text-[10px] sm:text-[11px] font-bold backdrop-blur-xs max-w-[46%] truncate {{ $item['stock_qty'] > 0 ? 'bg-slate-900/75 text-white' : 'bg-red-600 text-white' }}">
                                    {{ $item['stock_qty'] > 0 ? 'Stok: '.$item['stock_qty'] : 'Stok Habis' }}
                                </span>

                                <span class="absolute top-2 right-2 sm:top-2.5 sm:right-2.5 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-lg text-[10px] sm:text-[11px] font-bold max-w-[46%] truncate {{ $badgeToneClass }}">
                                    {{ $item['variant_badge'] }}
                                </span>
                            </div>

                            <!-- Info Produk & Tombol Tambah -->
                            <div class="p-3 sm:p-4 flex-1 flex flex-col justify-between gap-2.5 sm:gap-3">
                                <div class="space-y-1 sm:space-y-1.5">
                                    <p class="text-[10px] sm:text-[11px] font-semibold text-slate-400 truncate">{{ $item['category_name'] }}</p>
                                    <h3 class="font-bold text-slate-800 text-xs sm:text-sm leading-snug line-clamp-2 min-h-[2.1rem] sm:min-h-[2.5rem]">
                                        {{ $item['name'] }}
                                    </h3>

                                    <div class="pt-0.5 sm:pt-1">
                                        <p class="text-[10px] sm:text-[11px] text-slate-400 font-medium">Eceran:</p>
                                        <p class="text-sm sm:text-base font-extrabold text-slate-900 tabular-nums">
                                            Rp {{ number_format($item['sell_price_retail'], 0, ',', '.') }}
                                        </p>
                                    </div>

                                    @if ($firstTier)
                                        <div class="bg-red-50 text-red-600 border border-red-100 rounded-xl px-2 sm:px-2.5 py-1 sm:py-1.5 text-[10px] sm:text-[11px] font-bold flex flex-wrap items-center justify-between gap-x-1 gap-y-0.5">
                                            <span class="truncate">Grosir: Rp {{ number_format($firstTier['wholesale_price'], 0, ',', '.') }}</span>
                                            <span class="text-red-500 shrink-0">(Min. {{ $firstTier['min_qty'] }})</span>
                                        </div>
                                    @else
                                        <div class="bg-slate-50 text-slate-500 border border-slate-100 rounded-xl px-2 sm:px-2.5 py-1 sm:py-1.5 text-[10px] sm:text-[11px] font-semibold truncate">
                                            Harga Eceran Tetap
                                        </div>
                                    @endif
                                </div>

                                <button
                                    type="button"
                                    data-add-product="{{ $item['id'] }}"
                                    @disabled($item['stock_qty'] <= 0)
                                    class="w-full py-2 sm:py-2.5 px-2.5 sm:px-4 rounded-xl bg-red-600 hover:bg-red-700 disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed text-white font-bold text-xs flex items-center justify-center gap-1.5 shadow-sm shadow-red-600/20 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                    </svg>
                                    <span>+ Tambah</span>
                                </button>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full bg-white border border-slate-100 rounded-2xl shadow-sm p-10 text-center text-sm text-slate-400">
                            Belum ada produk aktif di katalog. Tambahkan produk melalui menu Produk &amp; Grosir.
                        </div>
                    @endforelse
                </div>

                <!-- Empty Search Result Placeholder -->
                <div id="emptyCatalogNotice" class="hidden bg-white border border-slate-100 rounded-2xl shadow-sm p-10 text-center space-y-2">
                    <p class="text-sm font-bold text-slate-700">Produk tidak ditemukan</p>
                    <p class="text-xs text-slate-400">Coba ubah kata kunci pencarian atau pilih kategori "Semua Produk".</p>
                </div>
            </section>

            <!-- KOLOM KANAN (1/3 Width) - KERANJANG BELANJA & PAYMENT PANEL -->
            <aside id="posCartPanel" class="scroll-mt-20 lg:col-span-4 lg:sticky lg:top-20 bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden flex flex-col">

                <!-- a. Header Keranjang -->
                <div class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                        <h2 class="text-sm font-extrabold text-slate-900">Keranjang Belanja</h2>
                        <span id="cartItemSummaryBadge" class="px-2.5 py-0.5 rounded-full bg-red-50 text-red-600 text-[11px] font-bold whitespace-nowrap">
                            0 Produk (0 pcs)
                        </span>
                    </div>

                    <button type="button"
                            id="btnClearCart"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-red-600 hover:text-red-700 transition cursor-pointer shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        <span>Hapus Semua</span>
                    </button>
                </div>

                <!-- b. Daftar Item Keranjang -->
                <div id="cartItemsContainer" class="pos-scroll max-h-[300px] overflow-y-auto divide-y divide-slate-100 px-4 sm:px-5">
                    <div id="emptyCartState" class="py-10 text-center space-y-2">
                        <div class="mx-auto w-11 h-11 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-slate-600">Keranjang belanja masih kosong</p>
                        <p class="text-[11px] text-slate-400">Klik <span class="font-semibold text-red-600">+ Tambah</span> pada produk atau pindai barcode [F2].</p>
                    </div>
                </div>

                <!-- c. Panel Ringkasan Pembayaran (Latar Biru Soft bg-blue-50/60) -->
                <div class="bg-blue-50/60 border-y border-blue-100/80 px-5 py-4 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span id="summarySubtotalLabel" class="font-medium text-slate-500">Subtotal Eceran (0 pcs)</span>
                        <span id="summarySubtotalAmount" class="font-bold text-slate-700 tabular-nums">Rp 0</span>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium text-emerald-700 inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            </svg>
                            Potongan Diskon Grosir Terhitung
                        </span>
                        <span id="summaryDiscountAmount" class="font-bold text-emerald-600 tabular-nums">- Rp 0</span>
                    </div>

                    <div class="pt-2 border-t border-blue-200/70 flex items-end justify-between gap-2">
                        <div>
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-700">TOTAL PEMBAYARAN</p>
                            <p id="summarySavingsHint" class="text-[11px] font-semibold text-emerald-600">Belum ada diskon grosir</p>
                        </div>
                        <p id="summaryGrandTotal" class="text-2xl sm:text-3xl font-extrabold text-red-600 tracking-tight tabular-nums">
                            Rp 0
                        </p>
                    </div>
                </div>

                <!-- d. Metode Pembayaran & Input Uang + e. Tombol Eksekusi Transaksi -->
                <div class="p-4 sm:p-5 space-y-4">
                    <!-- Grid 3 Tombol Metode Pembayaran -->
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            METODE PEMBAYARAN
                        </label>
                        <div class="grid grid-cols-3 gap-2" role="radiogroup" aria-label="Metode Pembayaran">
                            <button type="button"
                                    data-payment-method="cash"
                                    class="payment-method-btn px-2 sm:px-3 py-2.5 rounded-xl border text-[11px] sm:text-xs font-bold flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 text-center transition cursor-pointer bg-red-600 text-white border-red-600 shadow-sm shadow-red-600/20">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75" />
                                </svg>
                                <span>Tunai</span>
                            </button>

                            <button type="button"
                                    data-payment-method="qris"
                                    class="payment-method-btn px-2 sm:px-3 py-2.5 rounded-xl border text-[11px] sm:text-xs font-bold flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 text-center transition cursor-pointer bg-white text-slate-600 border-slate-200 hover:bg-slate-50">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5Z" />
                                </svg>
                                <span>QRIS</span>
                            </button>

                            <button type="button"
                                    data-payment-method="debit"
                                    class="payment-method-btn px-2 sm:px-3 py-2.5 rounded-xl border text-[11px] sm:text-xs font-bold flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 text-center transition cursor-pointer bg-white text-slate-600 border-slate-200 hover:bg-slate-50">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                                </svg>
                                <span>Debit Bank</span>
                            </button>
                        </div>
                    </div>

                    <!-- Input Uang Diterima + Quick Nominal Pills -->
                    <div id="cashPaymentSection" class="space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <label for="cashAmountInput" class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                UANG DITERIMA
                            </label>
                            <span class="text-[11px] font-semibold text-red-600">Tekan Cepat / Manual</span>
                        </div>

                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">
                                Rp
                            </span>
                            <input
                                id="cashAmountInput"
                                type="text"
                                inputmode="numeric"
                                value="0"
                                placeholder="0"
                                class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-100/80 border border-slate-200 text-lg font-extrabold text-slate-900 tabular-nums focus:bg-white focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition"
                            >
                        </div>

                        <!-- Quick Nominal Pills -->
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-1.5">
                            <button type="button" data-nominal-exact class="px-2 py-2 sm:py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-[11px] font-bold text-slate-700 transition cursor-pointer whitespace-nowrap">
                                Uang Pas
                            </button>
                            <button type="button" data-nominal-add="50000" class="px-2 py-2 sm:py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-[11px] font-bold text-slate-700 transition cursor-pointer whitespace-nowrap">
                                +50rb
                            </button>
                            <button type="button" data-nominal-add="100000" class="px-2 py-2 sm:py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-[11px] font-bold text-slate-700 transition cursor-pointer whitespace-nowrap">
                                +100rb
                            </button>
                            <button type="button" data-nominal-add="200000" class="px-2 py-2 sm:py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-[11px] font-bold text-slate-700 transition cursor-pointer whitespace-nowrap">
                                +200rb
                            </button>
                            <button type="button" data-nominal-set="300000" class="px-2 py-2 sm:py-1.5 rounded-lg bg-red-50 hover:bg-red-100 border border-red-200/80 text-[11px] font-bold text-red-600 transition cursor-pointer whitespace-nowrap">
                                300.000
                            </button>
                            <button type="button" data-nominal-set="500000" class="px-2 py-2 sm:py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-[11px] font-bold text-slate-700 transition cursor-pointer whitespace-nowrap">
                                500.000
                            </button>
                        </div>
                    </div>

                    <!-- Info Non-Tunai (tampil saat QRIS / Debit Bank) -->
                    <div id="nonCashNotice" class="hidden rounded-xl bg-blue-50 border border-blue-200/80 px-4 py-3 text-xs text-blue-800 font-medium">
                        Pembayaran non-tunai (<span id="nonCashMethodLabel" class="font-bold">QRIS</span>) otomatis menagih nominal pas sebesar <span id="nonCashExactTotal" class="font-extrabold">Rp 0</span>.
                    </div>

                    <!-- Card Kembalian Konsumen Warna Hijau Solid -->
                    <div id="changeCard" class="bg-emerald-600 text-white rounded-2xl p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 shadow-sm shadow-emerald-600/20 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p id="changeCardLabel" class="text-[10px] font-bold uppercase tracking-wider text-emerald-100">
                                    KEMBALIAN KONSUMEN
                                </p>
                                <p id="changeAmountDisplay" class="text-xl sm:text-2xl font-extrabold tracking-tight tabular-nums leading-tight truncate">
                                    Rp 0
                                </p>
                            </div>
                        </div>

                        <span id="changeStatusBadge" class="self-start sm:self-center px-2.5 py-1 rounded-lg bg-white/20 text-[11px] font-bold whitespace-nowrap shrink-0">
                            Uang Pas Tersedia
                        </span>
                    </div>

                    <!-- e. Tombol Eksekusi Transaksi -->
                    <button
                        type="button"
                        id="btnSubmitTransaction"
                        class="bg-red-600 hover:bg-red-700 active:scale-[0.99] disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold px-4 py-3.5 sm:py-4 text-sm sm:text-base xl:text-lg rounded-2xl w-full shadow-lg shadow-red-600/25 flex items-center justify-center gap-2 transition cursor-pointer">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.1" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                        </svg>
                        <span class="leading-snug text-center">Selesaikan Transaksi &amp; Cetak Struk (F9)</span>
                    </button>
                </div>
            </aside>
        </div>

        <!-- 3. SYSTEM FOOTER & HOTKEYS -->
        <section class="bg-white border border-slate-100 rounded-2xl px-4 py-3 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-3 text-xs">
            <div class="hidden sm:flex flex-wrap items-center gap-3 sm:gap-4 text-slate-600">
                <span class="font-bold text-slate-700">Pintasan Keyboard (Hotkeys):</span>
                <span class="inline-flex items-center gap-1.5">
                    <kbd class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 font-bold text-slate-700">F2</kbd>
                    <span>Cari Barang</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <kbd class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 font-bold text-slate-700">F4</kbd>
                    <span>Input Grosir</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <kbd class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 font-bold text-slate-700">F9</kbd>
                    <span>Bayar &amp; Cetak</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <kbd class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 font-bold text-slate-700">ESC</kbd>
                    <span>Batal</span>
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-semibold text-emerald-700">
                <span class="inline-flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span>Status Sistem: Online (Tersinkronisasi)</span>
                </span>
                <span class="hidden sm:inline text-slate-300">•</span>
                <span id="syncLatencyLabel" class="text-slate-400 font-medium">Siap Menerima Transaksi</span>
            </div>
        </section>

        <!-- MOBILE STICKY CART SHORTCUT BAR -->
        <div id="mobileCartShortcut" class="hidden lg:hidden fixed bottom-3 left-3 right-3 z-40">
            <button type="button"
                    onclick="document.getElementById('posCartPanel')?.scrollIntoView({ behavior: 'smooth', block: 'start' })"
                    class="w-full bg-slate-900 hover:bg-slate-800 text-white rounded-2xl px-4 py-3 shadow-xl shadow-slate-900/25 flex items-center justify-between gap-3 cursor-pointer">
                <div class="flex items-center gap-2.5 min-w-0 text-left">
                    <span class="w-9 h-9 rounded-xl bg-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p id="mobileCartCountText" class="text-[11px] font-semibold text-slate-300 truncate">0 Produk (0 pcs)</p>
                        <p id="mobileCartTotalText" class="text-sm font-extrabold text-white tabular-nums">Rp 0</p>
                    </div>
                </div>
                <span class="px-3 py-1.5 rounded-xl bg-red-600 text-xs font-bold whitespace-nowrap shrink-0">
                    Lihat Keranjang &darr;
                </span>
            </button>
        </div>
@endsection

@section('modals')
    <!-- MODAL STRUK PEMBAYARAN (RECEIPT) -->
    <div id="receiptModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden">
            <div class="px-5 sm:px-6 py-4 bg-emerald-600 text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold truncate">Transaksi Berhasil Disimpan!</h3>
                        <p class="text-[11px] text-emerald-100 truncate">Stok dan laporan penjualan telah diperbarui.</p>
                    </div>
                </div>
                <button type="button" id="btnCloseReceiptTop" class="p-1.5 rounded-lg hover:bg-white/15 transition cursor-pointer shrink-0" aria-label="Tutup">✕</button>
            </div>

            <!-- Area Struk Thermal -->
            <div id="receiptPrintArea" class="flex-1 overflow-y-auto p-5 sm:p-6 text-xs text-slate-700 space-y-4 font-mono bg-white">
                <div class="text-center border-b border-dashed border-slate-300 pb-3 space-y-0.5">
                    <p class="text-base font-extrabold text-slate-900 tracking-tight font-sans">WarungKu Retail &amp; POS</p>
                    <p class="text-[11px] text-slate-500">{{ $activeBranch }}</p>
                    <p id="receiptMetaLine" class="text-[11px] text-slate-500"></p>
                </div>

                <div id="receiptItemsList" class="space-y-2 border-b border-dashed border-slate-300 pb-3"></div>

                <div class="space-y-1.5">
                    <div class="flex justify-between">
                        <span>Subtotal Eceran</span>
                        <span id="receiptSubtotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-emerald-700 font-bold">
                        <span>Hemat Diskon Grosir</span>
                        <span id="receiptDiscount">- Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm font-extrabold text-slate-900 pt-1 border-t border-slate-200">
                        <span>GRAND TOTAL</span>
                        <span id="receiptGrandTotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between pt-1">
                        <span id="receiptMethodLabel">Bayar (Tunai)</span>
                        <span id="receiptCashAmount">Rp 0</span>
                    </div>
                    <div class="flex justify-between font-bold text-slate-900">
                        <span>Kembalian</span>
                        <span id="receiptChangeAmount">Rp 0</span>
                    </div>
                </div>

                <p class="text-center text-[11px] text-slate-400 pt-2 border-t border-dashed border-slate-300">
                    Terima kasih telah berbelanja di WarungKu!
                </p>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center gap-3">
                <button type="button"
                        onclick="window.print()"
                        class="flex-1 py-2.5 px-4 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-xs font-bold text-slate-700 transition cursor-pointer">
                    Cetak Struk
                </button>
                <button type="button"
                        id="btnNewTransaction"
                        class="flex-1 py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-xs font-bold text-white shadow-sm shadow-red-600/20 transition cursor-pointer">
                    Transaksi Baru (ESC)
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- INTERACTIVE POS SCRIPT -->
    <script>
        (() => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const storeUrl = @json(route('pos.store'));
            const syncUrl = @json(route('pos.sync'));

            let products = @json($productsPayload);
            let activeCategory = 'all';
            let searchQuery = '';
            let paymentMethod = 'cash';
            let cashAmount = 0;
            let lastAddedProductId = null;
            let isSubmitting = false;

            // Map<productId, { productId, qty }>
            const cart = new Map();

            const els = {
                searchInput: document.getElementById('posSearchInput'),
                btnSearch: document.getElementById('btnSearchPos'),
                catalogGrid: document.getElementById('productCatalogGrid'),
                emptyCatalog: document.getElementById('emptyCatalogNotice'),
                categoryPills: document.querySelectorAll('[data-category-pill]'),
                cartContainer: document.getElementById('cartItemsContainer'),
                emptyCartState: document.getElementById('emptyCartState'),
                cartBadge: document.getElementById('cartItemSummaryBadge'),
                btnClearCart: document.getElementById('btnClearCart'),
                summarySubtotalLabel: document.getElementById('summarySubtotalLabel'),
                summarySubtotalAmount: document.getElementById('summarySubtotalAmount'),
                summaryDiscountAmount: document.getElementById('summaryDiscountAmount'),
                summarySavingsHint: document.getElementById('summarySavingsHint'),
                summaryGrandTotal: document.getElementById('summaryGrandTotal'),
                paymentButtons: document.querySelectorAll('[data-payment-method]'),
                cashSection: document.getElementById('cashPaymentSection'),
                nonCashNotice: document.getElementById('nonCashNotice'),
                nonCashMethodLabel: document.getElementById('nonCashMethodLabel'),
                nonCashExactTotal: document.getElementById('nonCashExactTotal'),
                cashInput: document.getElementById('cashAmountInput'),
                changeCard: document.getElementById('changeCard'),
                changeCardLabel: document.getElementById('changeCardLabel'),
                changeDisplay: document.getElementById('changeAmountDisplay'),
                changeBadge: document.getElementById('changeStatusBadge'),
                btnSubmit: document.getElementById('btnSubmitTransaction'),
                invoiceNumber: document.getElementById('posInvoiceNumber'),
                btnSync: document.getElementById('btnSyncCatalog'),
                syncIcon: document.getElementById('syncIcon'),
                syncLatency: document.getElementById('syncLatencyLabel'),
                toast: document.getElementById('posToast'),
                receiptModal: document.getElementById('receiptModal'),
                receiptMetaLine: document.getElementById('receiptMetaLine'),
                receiptItemsList: document.getElementById('receiptItemsList'),
                receiptSubtotal: document.getElementById('receiptSubtotal'),
                receiptDiscount: document.getElementById('receiptDiscount'),
                receiptGrandTotal: document.getElementById('receiptGrandTotal'),
                receiptMethodLabel: document.getElementById('receiptMethodLabel'),
                receiptCashAmount: document.getElementById('receiptCashAmount'),
                receiptChangeAmount: document.getElementById('receiptChangeAmount'),
                btnNewTransaction: document.getElementById('btnNewTransaction'),
                btnCloseReceiptTop: document.getElementById('btnCloseReceiptTop'),
                mobileCartShortcut: document.getElementById('mobileCartShortcut'),
                mobileCartCountText: document.getElementById('mobileCartCountText'),
                mobileCartTotalText: document.getElementById('mobileCartTotalText'),
            };

            const formatRupiah = (value) => {
                const rounded = Math.round(Number(value) || 0);
                return 'Rp ' + rounded.toLocaleString('id-ID');
            };

            const formatNumber = (value) => {
                const rounded = Math.round(Number(value) || 0);
                return rounded.toLocaleString('id-ID');
            };

            const parseDigits = (text) => {
                const digits = String(text || '').replace(/\D/g, '');
                return digits ? parseInt(digits, 10) : 0;
            };

            const escapeHtml = (str) => String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');

            let toastTimer = null;
            const showToast = (message, tone = 'success') => {
                clearTimeout(toastTimer);
                const styles = {
                    success: 'bg-emerald-600 text-white border-emerald-500',
                    error: 'bg-red-600 text-white border-red-500',
                    info: 'bg-slate-900 text-white border-slate-700',
                };
                els.toast.className = `fixed bottom-20 lg:bottom-16 left-4 right-4 sm:left-auto sm:right-6 z-50 sm:max-w-sm rounded-2xl px-4 py-3 shadow-xl border text-xs font-semibold flex items-center gap-2.5 transition-all ${styles[tone] || styles.info}`;
                els.toast.textContent = message;
                els.toast.classList.remove('hidden');
                toastTimer = setTimeout(() => {
                    els.toast.classList.add('hidden');
                }, 3200);
            };

            const getProduct = (productId) => products.find((p) => Number(p.id) === Number(productId));

            const resolvePricing = (product, qty) => {
                const retailPrice = Number(product.sell_price_retail);
                const sortedTiers = [...(product.wholesales || [])].sort((a, b) => b.min_qty - a.min_qty);
                const activeTier = sortedTiers.find((t) => qty >= Number(t.min_qty)) || null;
                const nextTier = [...(product.wholesales || [])]
                    .sort((a, b) => a.min_qty - b.min_qty)
                    .find((t) => qty < Number(t.min_qty)) || null;

                const unitPrice = activeTier ? Number(activeTier.wholesale_price) : retailPrice;
                const retailSubtotal = retailPrice * qty;
                const subtotal = unitPrice * qty;
                const discountAmount = Math.max(0, retailSubtotal - subtotal);

                return {
                    retailPrice,
                    unitPrice,
                    retailSubtotal,
                    subtotal,
                    discountAmount,
                    isWholesale: Boolean(activeTier && unitPrice < retailPrice),
                    activeTier,
                    nextTier,
                };
            };

            const renderCatalog = () => {
                const needle = searchQuery.trim().toLowerCase();
                const filtered = products.filter((product) => {
                    const matchesCategory = activeCategory === 'all' || product.category_slug === activeCategory;
                    if (!matchesCategory) return false;
                    if (!needle) return true;

                    return (
                        product.name.toLowerCase().includes(needle) ||
                        (product.sku || '').toLowerCase().includes(needle) ||
                        (product.barcode || '').toLowerCase().includes(needle)
                    );
                });

                els.emptyCatalog.classList.toggle('hidden', filtered.length > 0);
                els.catalogGrid.classList.toggle('hidden', filtered.length === 0);

                if (filtered.length === 0) {
                    els.catalogGrid.innerHTML = '';
                    return;
                }

                els.catalogGrid.innerHTML = filtered.map((item) => {
                    const firstTier = (item.wholesales && item.wholesales.length > 0) ? item.wholesales[0] : null;
                    const badgeClass = item.variant_badge_tone === 'emerald'
                        ? 'bg-emerald-600 text-white'
                        : (item.variant_badge_tone === 'red' ? 'bg-red-600 text-white' : 'bg-slate-800/85 text-white');
                    const stockClass = item.stock_qty > 0 ? 'bg-slate-900/75 text-white' : 'bg-red-600 text-white';
                    const stockText = item.stock_qty > 0 ? `Stok: ${item.stock_qty}` : 'Stok Habis';

                    const thumbHtml = item.image_url
                        ? `<img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.name)}" class="w-full h-full object-cover">`
                        : `<div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 font-extrabold text-xl">${escapeHtml(item.name.slice(0, 2).toUpperCase())}</div>`;

                    const tierHtml = firstTier
                        ? `<div class="bg-red-50 text-red-600 border border-red-100 rounded-xl px-2 sm:px-2.5 py-1 sm:py-1.5 text-[10px] sm:text-[11px] font-bold flex flex-wrap items-center justify-between gap-x-1 gap-y-0.5">
                                <span class="truncate">Grosir: ${formatRupiah(firstTier.wholesale_price)}</span>
                                <span class="text-red-500 shrink-0">(Min. ${firstTier.min_qty})</span>
                           </div>`
                        : `<div class="bg-slate-50 text-slate-500 border border-slate-100 rounded-xl px-2 sm:px-2.5 py-1 sm:py-1.5 text-[10px] sm:text-[11px] font-semibold truncate">
                                Harga Eceran Tetap
                           </div>`;

                    return `
                        <article data-product-card="${item.id}" class="bg-white border border-slate-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-md hover:border-red-200 transition flex flex-col">
                            <div class="relative h-28 sm:h-36 bg-slate-100 overflow-hidden">
                                ${thumbHtml}
                                <span data-stock-badge="${item.id}" class="absolute top-2 left-2 sm:top-2.5 sm:left-2.5 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-lg text-[10px] sm:text-[11px] font-bold backdrop-blur-xs max-w-[46%] truncate ${stockClass}">
                                    ${stockText}
                                </span>
                                <span class="absolute top-2 right-2 sm:top-2.5 sm:right-2.5 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-lg text-[10px] sm:text-[11px] font-bold max-w-[46%] truncate ${badgeClass}">
                                    ${escapeHtml(item.variant_badge || item.unit.toUpperCase())}
                                </span>
                            </div>
                            <div class="p-3 sm:p-4 flex-1 flex flex-col justify-between gap-2.5 sm:gap-3">
                                <div class="space-y-1 sm:space-y-1.5">
                                    <p class="text-[10px] sm:text-[11px] font-semibold text-slate-400 truncate">${escapeHtml(item.category_name)}</p>
                                    <h3 class="font-bold text-slate-800 text-xs sm:text-sm leading-snug line-clamp-2 min-h-[2.1rem] sm:min-h-[2.5rem]">${escapeHtml(item.name)}</h3>
                                    <div class="pt-0.5 sm:pt-1">
                                        <p class="text-[10px] sm:text-[11px] text-slate-400 font-medium">Eceran:</p>
                                        <p class="text-sm sm:text-base font-extrabold text-slate-900 tabular-nums">${formatRupiah(item.sell_price_retail)}</p>
                                    </div>
                                    ${tierHtml}
                                </div>
                                <button
                                    type="button"
                                    data-add-product="${item.id}"
                                    ${item.stock_qty <= 0 ? 'disabled' : ''}
                                    class="w-full py-2 sm:py-2.5 px-2.5 sm:px-4 rounded-xl bg-red-600 hover:bg-red-700 disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed text-white font-bold text-xs flex items-center justify-center gap-1.5 shadow-sm shadow-red-600/20 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                    </svg>
                                    <span>+ Tambah</span>
                                </button>
                            </div>
                        </article>
                    `;
                }).join('');
            };

            const computeCartTotals = () => {
                let totalProducts = 0;
                let totalPcs = 0;
                let subtotalRetail = 0;
                let totalDiscount = 0;
                let grandTotal = 0;
                const rows = [];

                cart.forEach((entry) => {
                    const product = getProduct(entry.productId);
                    if (!product) return;

                    const pricing = resolvePricing(product, entry.qty);
                    totalProducts += 1;
                    totalPcs += entry.qty;
                    subtotalRetail += pricing.retailSubtotal;
                    totalDiscount += pricing.discountAmount;
                    grandTotal += pricing.subtotal;

                    rows.push({ product, qty: entry.qty, pricing });
                });

                return { totalProducts, totalPcs, subtotalRetail, totalDiscount, grandTotal, rows };
            };

            const updatePaymentDisplays = (grandTotal) => {
                if (paymentMethod !== 'cash') {
                    cashAmount = grandTotal;
                    els.cashSection.classList.add('hidden');
                    els.nonCashNotice.classList.remove('hidden');
                    els.nonCashMethodLabel.textContent = paymentMethod === 'qris' ? 'QRIS' : 'Debit Bank';
                    els.nonCashExactTotal.textContent = formatRupiah(grandTotal);

                    els.changeCard.className = 'bg-emerald-600 text-white rounded-2xl p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 shadow-sm shadow-emerald-600/20 transition-colors';
                    els.changeCardLabel.textContent = 'PEMBAYARAN NON-TUNAI';
                    els.changeDisplay.textContent = formatRupiah(0);
                    els.changeBadge.textContent = 'Nominal Pas';
                    return;
                }

                els.cashSection.classList.remove('hidden');
                els.nonCashNotice.classList.add('hidden');

                const diff = cashAmount - grandTotal;
                if (grandTotal > 0 && diff < 0) {
                    els.changeCard.className = 'bg-amber-500 text-white rounded-2xl p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 shadow-sm transition-colors';
                    els.changeCardLabel.textContent = 'KEKURANGAN PEMBAYARAN';
                    els.changeDisplay.textContent = formatRupiah(Math.abs(diff));
                    els.changeBadge.textContent = 'Uang Kurang';
                } else {
                    els.changeCard.className = 'bg-emerald-600 text-white rounded-2xl p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 shadow-sm shadow-emerald-600/20 transition-colors';
                    els.changeCardLabel.textContent = 'KEMBALIAN KONSUMEN';
                    els.changeDisplay.textContent = formatRupiah(Math.max(0, diff));
                    els.changeBadge.textContent = grandTotal === 0 ? 'Siap Transaksi' : (diff === 0 ? 'Uang Pas' : 'Uang Pas Tersedia');
                }
            };

            const renderCart = () => {
                const totals = computeCartTotals();

                els.cartBadge.textContent = `${totals.totalProducts} Produk (${totals.totalPcs} pcs)`;
                els.summarySubtotalLabel.textContent = `Subtotal Eceran (${totals.totalPcs} pcs)`;
                els.summarySubtotalAmount.textContent = formatRupiah(totals.subtotalRetail);
                els.summaryDiscountAmount.textContent = `- ${formatRupiah(totals.totalDiscount)}`;
                els.summaryGrandTotal.textContent = formatRupiah(totals.grandTotal);
                els.summarySavingsHint.textContent = totals.totalDiscount > 0
                    ? `Hemat Grosir ${formatRupiah(totals.totalDiscount)}`
                    : 'Belum ada diskon grosir';

                if (els.mobileCartShortcut) {
                    els.mobileCartShortcut.classList.toggle('hidden', totals.totalPcs <= 0);
                    if (els.mobileCartCountText) {
                        els.mobileCartCountText.textContent = `${totals.totalProducts} Produk (${totals.totalPcs} pcs)`;
                    }
                    if (els.mobileCartTotalText) {
                        els.mobileCartTotalText.textContent = formatRupiah(totals.grandTotal);
                    }
                }

                if (totals.rows.length === 0) {
                    els.cartContainer.innerHTML = '';
                    els.cartContainer.appendChild(els.emptyCartState);
                    els.emptyCartState.classList.remove('hidden');
                } else {
                    els.emptyCartState.classList.add('hidden');
                    els.cartContainer.innerHTML = totals.rows.map(({ product, qty, pricing }) => {
                        const wholesaleBadge = pricing.isWholesale
                            ? `<div class="mt-1.5 inline-flex flex-wrap items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[11px] font-bold">
                                    <span>Grosir Aktif: ${formatRupiah(pricing.unitPrice)} (Hemat ${formatRupiah(pricing.discountAmount)})</span>
                               </div>`
                            : (pricing.nextTier
                                ? `<p class="mt-1 text-[11px] font-medium text-slate-400">Beli min. ${pricing.nextTier.min_qty} dapat ${formatRupiah(pricing.nextTier.wholesale_price)}</p>`
                                : '');

                        const subtotalHtml = pricing.isWholesale
                            ? `<div class="text-right">
                                    <p class="text-[11px] line-through text-slate-400 tabular-nums">${formatRupiah(pricing.retailSubtotal)}</p>
                                    <p class="text-sm font-extrabold text-slate-900 tabular-nums">${formatRupiah(pricing.subtotal)}</p>
                               </div>`
                            : `<div class="text-right">
                                    <p class="text-sm font-extrabold text-slate-900 tabular-nums">${formatRupiah(pricing.subtotal)}</p>
                               </div>`;

                        return `
                            <div class="py-3.5 space-y-2" data-cart-item="${product.id}">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 leading-snug">${escapeHtml(product.name)}</p>
                                        <p class="text-[11px] text-slate-400 font-medium">Eceran: ${formatRupiah(pricing.retailPrice)} / ${escapeHtml(product.unit)}</p>
                                        ${wholesaleBadge}
                                    </div>
                                    <button type="button"
                                            data-remove-cart="${product.id}"
                                            class="p-1 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer shrink-0"
                                            title="Hapus item">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-0.5">
                                    <div class="inline-flex items-center rounded-xl border border-slate-200 bg-slate-50 overflow-hidden">
                                        <button type="button"
                                                data-qty-dec="${product.id}"
                                                class="w-8 h-8 sm:w-7 sm:h-7 flex items-center justify-center text-slate-600 hover:bg-slate-200/70 font-bold text-sm transition cursor-pointer">
                                            -
                                        </button>
                                        <input type="number"
                                               min="1"
                                               max="${product.stock_qty}"
                                               value="${qty}"
                                               data-qty-input="${product.id}"
                                               class="w-11 h-8 sm:h-7 text-center bg-white text-xs font-extrabold text-slate-800 border-x border-slate-200 focus:outline-none">
                                        <button type="button"
                                                data-qty-inc="${product.id}"
                                                class="w-8 h-8 sm:w-7 sm:h-7 flex items-center justify-center text-slate-600 hover:bg-slate-200/70 font-bold text-sm transition cursor-pointer">
                                            +
                                        </button>
                                    </div>

                                    ${subtotalHtml}
                                </div>
                            </div>
                        `;
                    }).join('');
                }

                updatePaymentDisplays(totals.grandTotal);
            };

            const addProductToCart = (productId, delta = 1) => {
                const product = getProduct(productId);
                if (!product) return;

                if (product.stock_qty <= 0) {
                    showToast(`Stok ${product.name} sedang habis.`, 'error');
                    return;
                }

                const existing = cart.get(product.id);
                const nextQty = (existing ? existing.qty : 0) + delta;

                if (nextQty > product.stock_qty) {
                    showToast(`Stok ${product.name} maksimal ${product.stock_qty} ${product.unit}.`, 'error');
                    return;
                }

                cart.set(product.id, { productId: product.id, qty: nextQty });
                lastAddedProductId = product.id;
                renderCart();
            };

            const setCartQty = (productId, rawQty) => {
                const product = getProduct(productId);
                if (!product) return;

                const parsed = parseInt(rawQty, 10);
                if (isNaN(parsed) || parsed <= 0) {
                    cart.delete(product.id);
                    renderCart();
                    return;
                }

                if (parsed > product.stock_qty) {
                    showToast(`Stok ${product.name} hanya tersedia ${product.stock_qty} ${product.unit}.`, 'error');
                    cart.set(product.id, { productId: product.id, qty: product.stock_qty });
                } else {
                    cart.set(product.id, { productId: product.id, qty: parsed });
                }

                lastAddedProductId = product.id;
                renderCart();
            };

            const setCashAmount = (amount) => {
                cashAmount = Math.max(0, Math.round(Number(amount) || 0));
                els.cashInput.value = formatNumber(cashAmount);
                updatePaymentDisplays(computeCartTotals().grandTotal);
            };

            const openReceiptModal = (tx) => {
                const methodText = tx.payment_method === 'cash'
                    ? 'Tunai'
                    : (tx.payment_method === 'qris' ? 'QRIS' : 'Debit Bank');

                els.receiptMetaLine.textContent = `${tx.invoice_number} • ${tx.created_at || ''} • Kasir: ${tx.cashier_name}`;
                els.receiptItemsList.innerHTML = (tx.items || []).map((item) => `
                    <div class="flex justify-between gap-2">
                        <div>
                            <p class="font-bold text-slate-800">${escapeHtml(item.name)}</p>
                            <p class="text-[11px] text-slate-500">
                                ${item.qty} x ${formatRupiah(item.unit_price)}
                                ${item.is_wholesale ? '<span class="text-emerald-700 font-bold">(Grosir)</span>' : ''}
                            </p>
                        </div>
                        <span class="font-bold text-slate-800 whitespace-nowrap">${formatRupiah(item.subtotal)}</span>
                    </div>
                `).join('');

                els.receiptSubtotal.textContent = formatRupiah(tx.subtotal);
                els.receiptDiscount.textContent = `- ${formatRupiah(tx.total_discount)}`;
                els.receiptGrandTotal.textContent = formatRupiah(tx.grand_total);
                els.receiptMethodLabel.textContent = `Bayar (${methodText})`;
                els.receiptCashAmount.textContent = formatRupiah(tx.cash_amount);
                els.receiptChangeAmount.textContent = formatRupiah(tx.change_amount);

                els.receiptModal.classList.remove('hidden');
                els.receiptModal.classList.add('flex');
            };

            const closeReceiptModal = () => {
                els.receiptModal.classList.add('hidden');
                els.receiptModal.classList.remove('flex');
                els.searchInput.focus();
            };

            const submitTransaction = async () => {
                if (isSubmitting) return;

                const totals = computeCartTotals();
                if (totals.rows.length === 0) {
                    showToast('Keranjang masih kosong. Tambahkan produk terlebih dahulu.', 'error');
                    els.searchInput.focus();
                    return;
                }

                if (paymentMethod === 'cash' && cashAmount < totals.grandTotal) {
                    showToast('Uang diterima masih kurang dari total pembayaran.', 'error');
                    els.cashInput.focus();
                    els.cashInput.select();
                    return;
                }

                isSubmitting = true;
                els.btnSubmit.disabled = true;
                const originalText = els.btnSubmit.innerHTML;
                els.btnSubmit.innerHTML = '<span>Memproses Transaksi...</span>';

                try {
                    const response = await fetch(storeUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            payment_method: paymentMethod,
                            cash_amount: paymentMethod === 'cash' ? cashAmount : totals.grandTotal,
                            items: totals.rows.map(({ product, qty }) => ({
                                product_id: product.id,
                                qty,
                            })),
                        }),
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        const firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
                        showToast(firstError || data.message || 'Gagal menyimpan transaksi.', 'error');
                        return;
                    }

                    // Perbarui stok produk di memori lokal agar langsung sinkron
                    const updatedStocks = data.updated_stocks || {};
                    products = products.map((product) => {
                        if (Object.prototype.hasOwnProperty.call(updatedStocks, product.id)) {
                            return { ...product, stock_qty: Number(updatedStocks[product.id]) };
                        }
                        return product;
                    });

                    if (data.next_invoice_number) {
                        els.invoiceNumber.textContent = data.next_invoice_number;
                    }

                    // Beri tahu tab Dashboard (jika terbuka) agar riwayat transaksi langsung diperbarui
                    try {
                        localStorage.setItem('warungku_last_transaction', String(Date.now()));
                        if ('BroadcastChannel' in window) {
                            const posChannel = new BroadcastChannel('warungku_pos');
                            posChannel.postMessage({
                                type: 'transaction_completed',
                                invoice: data.transaction?.invoice_number || null,
                            });
                            posChannel.close();
                        }
                    } catch (e) {
                        // Abaikan jika storage/channel tidak tersedia
                    }

                    cart.clear();
                    lastAddedProductId = null;
                    setCashAmount(0);
                    renderCatalog();
                    renderCart();
                    openReceiptModal(data.transaction);
                    showToast(data.message || 'Transaksi berhasil disimpan!', 'success');
                } catch (err) {
                    showToast('Terjadi gangguan koneksi saat menyimpan transaksi.', 'error');
                } finally {
                    isSubmitting = false;
                    els.btnSubmit.disabled = false;
                    els.btnSubmit.innerHTML = originalText;
                }
            };

            const syncCatalog = async () => {
                const start = performance.now();
                els.syncIcon.classList.add('animate-spin');

                try {
                    const response = await fetch(syncUrl, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!response.ok) {
                        throw new Error('Sync failed');
                    }
                    const data = await response.json();
                    products = data.products || products;
                    if (data.invoice_number) {
                        els.invoiceNumber.textContent = data.invoice_number;
                    }
                    const elapsed = Math.max(1, Math.round(performance.now() - start));
                    els.syncLatency.textContent = `Latensi Server: ${elapsed}ms`;
                    renderCatalog();
                    renderCart();
                    showToast(`Katalog disinkronkan (${data.synced_at}).`, 'info');
                } catch (err) {
                    showToast('Gagal menyinkronkan data katalog.', 'error');
                } finally {
                    els.syncIcon.classList.remove('animate-spin');
                }
            };

            // Event: Search & Barcode Enter
            els.searchInput.addEventListener('input', (e) => {
                searchQuery = e.target.value;
                renderCatalog();
            });

            els.searchInput.addEventListener('keydown', (e) => {
                if (e.key !== 'Enter') return;
                e.preventDefault();
                const term = els.searchInput.value.trim().toLowerCase();
                if (!term) return;

                const exactMatch = products.find((p) =>
                    (p.barcode && p.barcode.toLowerCase() === term) ||
                    (p.sku && p.sku.toLowerCase() === term)
                );

                if (exactMatch) {
                    addProductToCart(exactMatch.id, 1);
                    els.searchInput.value = '';
                    searchQuery = '';
                    renderCatalog();
                    showToast(`${exactMatch.name} ditambahkan ke keranjang.`, 'success');
                }
            });

            els.btnSearch.addEventListener('click', () => {
                searchQuery = els.searchInput.value;
                renderCatalog();
                els.searchInput.focus();
            });

            // Event: Filter Kategori
            els.categoryPills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    activeCategory = pill.dataset.categoryPill || 'all';
                    els.categoryPills.forEach((btn) => {
                        const isActive = btn === pill;
                        btn.className = isActive
                            ? 'category-pill px-4 py-2 rounded-xl text-xs whitespace-nowrap transition cursor-pointer bg-red-600 text-white font-bold shadow-sm shadow-red-600/20 border border-red-600'
                            : 'category-pill px-4 py-2 rounded-xl text-xs whitespace-nowrap transition cursor-pointer bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold border border-slate-200/80';
                    });
                    renderCatalog();
                });
            });

            // Event Delegation: Add product from catalog
            els.catalogGrid.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-add-product]');
                if (!btn) return;
                addProductToCart(Number(btn.dataset.addProduct), 1);
            });

            // Event Delegation: Cart qty controls & remove
            els.cartContainer.addEventListener('click', (e) => {
                const incBtn = e.target.closest('[data-qty-inc]');
                if (incBtn) {
                    addProductToCart(Number(incBtn.dataset.qtyInc), 1);
                    return;
                }

                const decBtn = e.target.closest('[data-qty-dec]');
                if (decBtn) {
                    const id = Number(decBtn.dataset.qtyDec);
                    const existing = cart.get(id);
                    if (existing) {
                        setCartQty(id, existing.qty - 1);
                    }
                    return;
                }

                const removeBtn = e.target.closest('[data-remove-cart]');
                if (removeBtn) {
                    cart.delete(Number(removeBtn.dataset.removeCart));
                    renderCart();
                }
            });

            els.cartContainer.addEventListener('change', (e) => {
                const input = e.target.closest('[data-qty-input]');
                if (!input) return;
                setCartQty(Number(input.dataset.qtyInput), input.value);
            });

            // Event: Clear cart
            els.btnClearCart.addEventListener('click', () => {
                if (cart.size === 0) return;
                cart.clear();
                lastAddedProductId = null;
                setCashAmount(0);
                renderCart();
                showToast('Keranjang belanja dikosongkan.', 'info');
            });

            // Event: Payment methods
            els.paymentButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    paymentMethod = btn.dataset.paymentMethod || 'cash';
                    els.paymentButtons.forEach((b) => {
                        const active = b === btn;
                        b.className = active
                            ? 'payment-method-btn px-3 py-2.5 rounded-xl border text-xs font-bold flex items-center justify-center gap-1.5 transition cursor-pointer bg-red-600 text-white border-red-600 shadow-sm shadow-red-600/20'
                            : 'payment-method-btn px-3 py-2.5 rounded-xl border text-xs font-bold flex items-center justify-center gap-1.5 transition cursor-pointer bg-white text-slate-600 border-slate-200 hover:bg-slate-50';
                    });
                    updatePaymentDisplays(computeCartTotals().grandTotal);
                });
            });

            // Event: Cash manual input & quick nominal pills
            els.cashInput.addEventListener('input', (e) => {
                cashAmount = parseDigits(e.target.value);
                e.target.value = formatNumber(cashAmount);
                updatePaymentDisplays(computeCartTotals().grandTotal);
            });

            document.querySelector('[data-nominal-exact]')?.addEventListener('click', () => {
                setCashAmount(computeCartTotals().grandTotal);
            });

            document.querySelectorAll('[data-nominal-add]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const add = Number(btn.dataset.nominalAdd) || 0;
                    setCashAmount(cashAmount + add);
                });
            });

            document.querySelectorAll('[data-nominal-set]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    setCashAmount(Number(btn.dataset.nominalSet) || 0);
                });
            });

            // Event: Submit, Sync, Receipt Modal
            els.btnSubmit.addEventListener('click', submitTransaction);
            els.btnSync.addEventListener('click', syncCatalog);
            els.btnNewTransaction.addEventListener('click', closeReceiptModal);
            els.btnCloseReceiptTop.addEventListener('click', closeReceiptModal);

            // Keyboard Hotkeys: F2, F4, F9, ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'F2') {
                    e.preventDefault();
                    els.searchInput.focus();
                    els.searchInput.select();
                } else if (e.key === 'F4') {
                    e.preventDefault();
                    const targetId = lastAddedProductId || [...cart.keys()].pop();
                    if (targetId) {
                        const qtyInput = els.cartContainer.querySelector(`[data-qty-input="${targetId}"]`);
                        if (qtyInput) {
                            qtyInput.focus();
                            qtyInput.select();
                            return;
                        }
                    }
                    showToast('Tambahkan produk dulu untuk input kuantitas grosir.', 'info');
                } else if (e.key === 'F9') {
                    e.preventDefault();
                    submitTransaction();
                } else if (e.key === 'Escape') {
                    if (!els.receiptModal.classList.contains('hidden')) {
                        closeReceiptModal();
                        return;
                    }
                    if (cart.size > 0) {
                        cart.clear();
                        lastAddedProductId = null;
                        setCashAmount(0);
                        renderCart();
                        showToast('Transaksi dibatalkan, keranjang dikosongkan.', 'info');
                    }
                }
            });

            // Initial render
            renderCart();
        })();
    </script>
@endpush
