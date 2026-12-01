<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Ringkasan Penjualan &amp; Operasional - WarungKu</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
            .print-card { box-shadow: none !important; border-color: #e2e8f0 !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased" style="font-family: 'Plus Jakarta Sans', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;">
    @php
        $formatRupiah = static fn (int|float $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');

        // Hitung koordinat SVG untuk grafik garis 7 hari terakhir (viewBox 760 x 230)
        $chartWidth = 760;
        $chartHeight = 230;
        $padLeft = 36;
        $padRight = 36;
        $padTop = 44;
        $padBottom = 30;
        $plotWidth = $chartWidth - $padLeft - $padRight;
        $plotHeight = $chartHeight - $padTop - $padBottom;

        $amounts = array_column($trendSeries, 'amount');
        $minVal = 4500000;
        $maxVal = max(max($amounts), $trendSummary['target_amount']) + 700000;
        $valRange = max(1, $maxVal - $minVal);

        $pointCount = count($trendSeries);
        $chartPoints = [];
        foreach ($trendSeries as $index => $item) {
            $x = $pointCount > 1
                ? $padLeft + ($index / ($pointCount - 1)) * $plotWidth
                : $padLeft + $plotWidth / 2;
            $y = $padTop + $plotHeight - (($item['amount'] - $minVal) / $valRange) * $plotHeight;
            $chartPoints[] = [
                'x' => round($x, 2),
                'y' => round($y, 2),
                'label' => $item['label'],
                'day' => $item['day'],
                'amount' => $item['amount'],
                'formatted' => $formatRupiah($item['amount']),
                'transactions' => $item['transactions'],
                'is_today' => $item['is_today'] ?? false,
            ];
        }

        $targetY = round($padTop + $plotHeight - (($trendSummary['target_amount'] - $minVal) / $valRange) * $plotHeight, 2);
        $polylinePoints = implode(' ', array_map(static fn (array $pt): string => "{$pt['x']},{$pt['y']}", $chartPoints));
        $areaPoints = "{$chartPoints[0]['x']}," . ($padTop + $plotHeight) . " {$polylinePoints} {$chartPoints[$pointCount - 1]['x']}," . ($padTop + $plotHeight);
        $lastPoint = $chartPoints[$pointCount - 1];
    @endphp

    <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">

        <!-- 1. Header & Toolbar Kontrol -->
        <header class="bg-white border border-slate-100 rounded-2xl shadow-sm p-5 sm:p-6 print-card">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <!-- Kiri: Breadcrumb & Judul -->
                <div>
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs text-slate-400 mb-1.5">
                        <a href="{{ url('/') }}" class="hover:text-slate-600 transition-colors">Beranda</a>
                        <span aria-hidden="true">&gt;</span>
                        <span>Laporan &amp; Analitik</span>
                        <span aria-hidden="true">&gt;</span>
                        <span class="text-red-600 font-medium">Ikhtisar Penjualan Toko</span>
                    </nav>
                    <h1 class="font-bold text-2xl sm:text-3xl text-slate-800 tracking-tight">
                        Ringkasan Penjualan &amp; Operasional
                    </h1>
                </div>

                <!-- Kanan: Filter Waktu & Tombol Aksi -->
                <div class="flex flex-col items-start lg:items-end gap-2.5 no-print">
                    <!-- Button Pill Group -->
                    <div class="inline-flex flex-wrap items-center gap-1 bg-slate-50 border border-slate-200/80 p-1 rounded-xl" role="group" aria-label="Filter Periode Waktu">
                        @foreach ($periodLabels as $key => $label)
                            @php $isActive = $period === $key; @endphp
                            <a
                                href="{{ route('dashboard', array_filter(['period' => $key, 'search' => $search ?: null, 'per_page' => $perPage !== 25 ? $perPage : null])) }}"
                                class="px-3 py-1.5 rounded-lg text-xs transition-all {{ $isActive ? 'bg-red-50 text-red-600 border border-red-200/90 font-semibold shadow-2xs' : 'text-slate-600 hover:text-slate-800 hover:bg-white font-medium border border-transparent' }}"
                            >
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            id="refreshDashboardBtn"
                            onclick="refreshDashboard(this)"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 text-xs font-medium text-slate-600 transition-colors cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 text-slate-500 transition-transform duration-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 12a9 9 0 1 1-2.64-6.36" />
                                <polyline points="21 3 21 9 15 9" />
                            </svg>
                            <span>Perbarui</span>
                        </button>

                        <button
                            type="button"
                            id="customDateBtn"
                            onclick="toggleCustomDateModal(true)"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 text-xs font-medium text-slate-600 transition-colors cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            <span id="customDateLabel">Kustom Tanggal</span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- 2. Grid 4 Kartu KPI Utama (Top Metrics) -->
        <section aria-label="Indikator Kinerja Utama" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <!-- Card 1: Omzet Hari Ini -->
            <article class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between print-card">
                <div class="p-5 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Omzet Hari Ini
                        </p>
                        <p class="mt-2 text-2xl sm:text-[26px] font-extrabold text-slate-800 tracking-tight tabular-nums">
                            {{ $formatRupiah($kpi['omzet']) }}
                        </p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="6" width="20" height="12" rx="2" />
                            <circle cx="12" cy="12" r="2.5" />
                            <path d="M6 12h.01M18 12h.01" stroke-width="2.3" />
                        </svg>
                    </div>
                </div>
                <div class="bg-slate-50/70 border-t border-slate-100 px-5 py-3 flex items-center justify-between gap-2 text-xs">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-600 font-semibold">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                            <polyline points="16 7 22 7 22 13" />
                        </svg>
                        <span>{{ $kpi['omzet_growth'] }}</span>
                    </span>
                    <span class="text-slate-400 font-medium whitespace-nowrap">{{ $kpi['target_label'] }}</span>
                </div>
            </article>

            <!-- Card 2: Total Transaksi -->
            <article class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between print-card">
                <div class="p-5 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Total Transaksi
                        </p>
                        <div class="mt-2 flex items-baseline gap-1.5">
                            <span class="text-2xl sm:text-[26px] font-extrabold text-slate-800 tracking-tight tabular-nums">
                                {{ number_format($kpi['transactions'], 0, ',', '.') }}
                            </span>
                            <span class="text-xs font-medium text-slate-400">Nota Kasir</span>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 3h16v18l-2.5-1.8L15 21l-3-1.8L9 21l-2.5-1.8L4 21V3z" />
                            <path d="M8 8h8M8 12h6M8 16h4" />
                        </svg>
                    </div>
                </div>
                <div class="bg-slate-50/70 border-t border-slate-100 px-5 py-3 flex items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500">Rata-rata Keranjang (Basket)</span>
                    <span class="font-bold text-slate-700 tabular-nums whitespace-nowrap">{{ $formatRupiah($kpi['avg_basket']) }}</span>
                </div>
            </article>

            <!-- Card 3: Katalog & SKU Aktif -->
            <article class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between print-card">
                <div class="p-5 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Katalog &amp; SKU Aktif
                        </p>
                        <div class="mt-2 flex items-baseline gap-1.5">
                            <span class="text-2xl sm:text-[26px] font-extrabold text-slate-800 tracking-tight tabular-nums">
                                {{ number_format($kpi['active_skus'], 0, ',', '.') }}
                            </span>
                            <span class="text-xs font-medium text-slate-400">Produk Retail</span>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                            <path d="m3.3 7 8.7 5 8.7-5M12 22V12" />
                        </svg>
                    </div>
                </div>
                <div class="bg-red-50/50 border-t border-red-100/70 px-5 py-3 flex items-center justify-between gap-2 text-xs">
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-red-50 text-red-600 font-semibold">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                            <line x1="12" y1="9" x2="12" y2="13" />
                            <line x1="12" y1="17" x2="12.01" y2="17" />
                        </svg>
                        <span>{{ $kpi['low_stock_skus'] }} SKU Stok Menipis</span>
                    </span>
                    <button
                        type="button"
                        onclick="toggleRestockModal(true)"
                        class="text-red-600 hover:text-red-700 font-semibold inline-flex items-center gap-1 whitespace-nowrap cursor-pointer"
                    >
                        <span>Restock -&gt;</span>
                    </button>
                </div>
            </article>

            <!-- Card 4: Nilai Inventaris Gudang -->
            <article class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between print-card">
                <div class="p-5 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Nilai Inventaris Gudang
                        </p>
                        <p class="mt-2 text-2xl sm:text-[26px] font-extrabold text-slate-800 tracking-tight tabular-nums">
                            {{ $formatRupiah($kpi['inventory_value']) }}
                        </p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 21V9l9-6 9 6v12" />
                            <path d="M9 21v-6h6v6" />
                            <path d="M7 11h10" />
                        </svg>
                    </div>
                </div>
                <div class="bg-slate-50/70 border-t border-slate-100 px-5 py-3 flex items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500">Harga Pokok Penjualan (HPP)</span>
                    <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-600 font-semibold whitespace-nowrap">
                        Margin Sehat {{ $kpi['margin_pct'] }}%
                    </span>
                </div>
            </article>
        </section>

        <!-- 3. Seksi Grafik & Distribusi Pembayaran (Middle Layout 2/3 & 1/3) -->
        <section aria-label="Analitik Penjualan dan Pembayaran" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Kiri (Width 2/3) - Tren Penjualan 7 Hari Terakhir -->
            <div class="lg:col-span-8 bg-white border border-slate-100 rounded-2xl shadow-sm p-5 sm:p-6 flex flex-col justify-between print-card">
                <!-- Header Grafik -->
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base sm:text-lg font-bold text-slate-800">
                                Tren Penjualan 7 Hari Terakhir
                            </h2>
                            <span class="px-2 py-0.5 rounded-md bg-red-50 text-red-600 text-xs font-semibold">
                                {{ $trendSummary['date_range'] }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">
                            Akumulasi pendapatan retail dan order grosir terpusat
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-red-50 border border-red-100 text-xs font-semibold text-red-600 self-start tabular-nums">
                        <span class="font-medium text-rose-500">Total 7 Hari:</span>
                        <span class="font-bold">{{ $formatRupiah($trendSummary['total_7days']) }}</span>
                    </div>
                </div>

                <!-- Line Chart SVG Interaktif -->
                <div class="relative w-full my-2">
                    <!-- Tooltip aktif di titik terpilih / terakhir -->
                    <div
                        id="chartTooltip"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold shadow-lg mb-2 lg:mb-0 lg:absolute lg:z-10 transition-all duration-200 pointer-events-none"
                        style="right: 3%; top: 4%;"
                    >
                        <span class="w-2 h-2 rounded-full bg-red-500 inline-block"></span>
                        <span id="chartTooltipText">Hari Ini: {{ $formatRupiah($lastPoint['amount']) }}</span>
                    </div>

                    <svg
                        viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}"
                        class="w-full h-56 sm:h-64 overflow-visible"
                        role="img"
                        aria-label="Grafik tren penjualan 7 hari terakhir"
                    >
                        <defs>
                            <linearGradient id="salesAreaGradient" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#dc2626" stop-opacity="0.14" />
                                <stop offset="100%" stop-color="#dc2626" stop-opacity="0.0" />
                            </linearGradient>
                        </defs>

                        <!-- Garis Grid Horizontal Tipis -->
                        <line x1="{{ $padLeft }}" y1="{{ $padTop }}" x2="{{ $chartWidth - $padRight }}" y2="{{ $padTop }}" stroke="#f1f5f9" stroke-width="1" />
                        <line x1="{{ $padLeft }}" y1="{{ $padTop + $plotHeight }}" x2="{{ $chartWidth - $padRight }}" y2="{{ $padTop + $plotHeight }}" stroke="#f1f5f9" stroke-width="1" />

                        <!-- Garis Target Putus-putus (Target 7.0M) -->
                        <line
                            x1="{{ $padLeft }}"
                            y1="{{ $targetY }}"
                            x2="{{ $chartWidth - $padRight }}"
                            y2="{{ $targetY }}"
                            stroke="#cbd5e1"
                            stroke-width="1.5"
                            stroke-dasharray="5 5"
                        />
                        <text
                            x="{{ $chartWidth - $padRight }}"
                            y="{{ $targetY - 7 }}"
                            text-anchor="end"
                            fill="#94a3b8"
                            font-size="11"
                            font-weight="600"
                        >
                            {{ $trendSummary['target_label'] }}
                        </text>

                        <!-- Area Fill di bawah garis -->
                        <polygon points="{{ $areaPoints }}" fill="url(#salesAreaGradient)" />

                        <!-- Garis Penjualan Merah Cerah -->
                        <polyline
                            fill="none"
                            stroke="#dc2626"
                            stroke-width="3"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            points="{{ $polylinePoints }}"
                        />

                        <!-- Titik Data & Label Sumbu X -->
                        @foreach ($chartPoints as $idx => $pt)
                            <g
                                class="cursor-pointer group"
                                onclick="selectChartPoint('{{ $pt['label'] }}', '{{ $pt['formatted'] }}', {{ $pt['x'] }}, {{ $pt['y'] }}, {{ $idx }})"
                                onmouseenter="selectChartPoint('{{ $pt['label'] }}', '{{ $pt['formatted'] }}', {{ $pt['x'] }}, {{ $pt['y'] }}, {{ $idx }})"
                            >
                                <!-- Hit area transparan lebih besar -->
                                <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="18" fill="transparent" />

                                <!-- Ring luar saat aktif -->
                                <circle
                                    cx="{{ $pt['x'] }}"
                                    cy="{{ $pt['y'] }}"
                                    r="9"
                                    fill="#dc2626"
                                    fill-opacity="{{ $pt['is_today'] ? '0.16' : '0' }}"
                                    class="chart-point-halo transition-all"
                                    data-index="{{ $idx }}"
                                />

                                <!-- Titik Data -->
                                <circle
                                    cx="{{ $pt['x'] }}"
                                    cy="{{ $pt['y'] }}"
                                    r="{{ $pt['is_today'] ? '5.5' : '4.5' }}"
                                    fill="{{ $pt['is_today'] ? '#dc2626' : '#ffffff' }}"
                                    stroke="#dc2626"
                                    stroke-width="2.5"
                                    class="chart-point-dot transition-all"
                                    data-index="{{ $idx }}"
                                />

                                <!-- Label Sumbu X -->
                                <text
                                    x="{{ $pt['x'] }}"
                                    y="{{ $chartHeight - 4 }}"
                                    text-anchor="middle"
                                    fill="{{ $pt['is_today'] ? '#dc2626' : '#64748b' }}"
                                    font-size="11.5"
                                    font-weight="{{ $pt['is_today'] ? '700' : '500' }}"
                                >
                                    {{ $pt['label'] }}
                                </text>
                            </g>
                        @endforeach
                    </svg>
                </div>

                <!-- Footer Grafik (3 Kolom Ringkasan) -->
                <div class="mt-3 bg-slate-50/80 border border-slate-100 rounded-xl grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-200/70">
                    <div class="px-4 py-3 text-center">
                        <p class="text-[11px] font-medium text-slate-400">Rata-rata 7 Hari</p>
                        <p class="mt-0.5 text-sm font-bold text-slate-800 tabular-nums">{{ $formatRupiah($trendSummary['average_7days']) }}</p>
                    </div>
                    <div class="px-4 py-3 text-center">
                        <p class="text-[11px] font-medium text-slate-400">Hari Tertinggi</p>
                        <p class="mt-0.5 text-sm font-bold text-emerald-600">{{ $trendSummary['highest_day'] }}</p>
                    </div>
                    <div class="px-4 py-3 text-center">
                        <p class="text-[11px] font-medium text-slate-400">Tingkat Konversi</p>
                        <p class="mt-0.5 text-sm font-bold text-slate-800">{{ $trendSummary['conversion_rate'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Kanan (Width 1/3) - Distribusi Pembayaran & Shift Kasir -->
            <div class="lg:col-span-4 flex flex-col gap-5">
                <!-- Card Distribusi Pembayaran -->
                <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-5 sm:p-6 flex-1 print-card">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-red-50 text-red-600 flex items-center justify-center">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="5" width="20" height="14" rx="2" />
                                    <line x1="2" y1="10" x2="22" y2="10" />
                                </svg>
                            </span>
                            <h2 class="text-sm sm:text-base font-bold text-slate-800">
                                Distribusi Pembayaran
                            </h2>
                        </div>
                        <span class="text-xs font-medium text-slate-400">
                            Total: {{ number_format($kpi['transactions'], 0, ',', '.') }} Trx
                        </span>
                    </div>

                    <!-- Stacked Progress Bar Multi-warna -->
                    <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden flex mb-5" role="img" aria-label="Distribusi Pembayaran: QRIS 52%, Tunai 38%, EDC Debit 10%">
                        @foreach ($paymentDistributions as $payment)
                            <div
                                class="{{ $payment['bar_class'] }} h-full first:rounded-l-full last:rounded-r-full transition-all"
                                style="width: {{ $payment['percentage'] }}%"
                                title="{{ $payment['label'] }}: {{ $payment['percentage'] }}%"
                            ></div>
                        @endforeach
                    </div>

                    <!-- Breakdown Persentase & Nominal -->
                    <div class="space-y-2.5">
                        @foreach ($paymentDistributions as $payment)
                            <div class="flex items-center justify-between gap-2 rounded-xl bg-slate-50/80 border border-slate-100 px-3.5 py-2.5 text-xs">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-2.5 h-2.5 rounded-xs {{ $payment['dot_class'] }} shrink-0"></span>
                                    <span class="text-slate-700 font-medium truncate">{{ $payment['label'] }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0 tabular-nums">
                                    <span class="font-bold text-slate-800">{{ $payment['percentage'] }}%</span>
                                    <span class="text-slate-400">({{ $formatRupiah($payment['amount']) }})</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Card Info Shift Kasir Aktif -->
                <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-5 flex items-center justify-between gap-4 print-card">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="relative shrink-0">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-slate-700 to-slate-900 text-white font-bold text-sm flex items-center justify-center shadow-xs">
                                {{ $activeShift['initials'] }}
                            </div>
                            <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-emerald-500 ring-2 ring-white" title="Shift Aktif"></span>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-bold text-slate-800 truncate">{{ $activeShift['name'] }}</p>
                                <span class="px-1.5 py-0.5 rounded-md bg-red-50 text-red-600 border border-red-100 text-[10px] font-bold uppercase tracking-wide shrink-0">
                                    {{ $activeShift['terminal'] }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5 truncate">{{ $activeShift['shift_time'] }}</p>
                        </div>
                    </div>

                    <div class="text-right shrink-0">
                        <p class="text-[11px] font-medium text-slate-400">Nota Diproses</p>
                        <p class="text-sm font-semibold text-slate-500 tabular-nums">
                            <span class="text-lg font-extrabold text-red-600">{{ $activeShift['processed_notes'] }}</span>
                            <span>/ {{ $activeShift['total_notes'] }} Total</span>
                        </p>
                        <p class="text-[11px] font-semibold text-emerald-600 mt-0.5">
                            Tingkat Kecepatan {{ $activeShift['speed'] }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Tabel Riwayat Transaksi Terkini (Bottom Table) -->
        <section aria-label="Riwayat Transaksi Terkini" class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden print-card">
            <!-- Header Tabel -->
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-base sm:text-lg font-bold text-slate-800">
                            Riwayat Transaksi Terkini
                        </h2>
                        <span class="px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">
                            Semua Mesin POS
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">
                        Daftar nota belanja eceran &amp; grosir toko yang terverifikasi
                    </p>
                </div>

                <!-- Filter & Export -->
                <div class="flex flex-wrap items-center gap-2.5 no-print">
                    <form method="GET" action="{{ route('dashboard') }}" class="relative flex-1 sm:flex-initial">
                        <input type="hidden" name="period" value="{{ $period }}">
                        <input type="hidden" name="per_page" value="{{ $perPage }}">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                        </span>
                        <input
                            type="search"
                            id="transactionSearch"
                            name="search"
                            value="{{ $search }}"
                            oninput="filterTransactionsTable(this.value)"
                            placeholder="Cari No. Invoice / Kasir..."
                            aria-label="Cari No. Invoice atau Kasir"
                            class="w-full sm:w-64 rounded-xl bg-slate-50 border border-slate-200 pl-9 pr-3.5 py-2 text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all"
                        >
                    </form>

                    <button
                        type="button"
                        onclick="exportTransactionsToCsv()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <path d="m10 13 4 4m0-4-4 4" />
                        </svg>
                        <span>Export Excel</span>
                    </button>

                    <button
                        type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                        <span>Export PDF</span>
                    </button>
                </div>
            </div>

            <!-- Tabel Data -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="transactionsTable">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th scope="col" class="px-5 py-3.5 whitespace-nowrap">No. Invoice</th>
                            <th scope="col" class="px-5 py-3.5 whitespace-nowrap">Kasir</th>
                            <th scope="col" class="px-5 py-3.5 whitespace-nowrap text-right">Total Belanja</th>
                            <th scope="col" class="px-5 py-3.5 whitespace-nowrap text-right">Jumlah Bayar</th>
                            <th scope="col" class="px-5 py-3.5 whitespace-nowrap text-right">Kembalian</th>
                            <th scope="col" class="px-5 py-3.5 whitespace-nowrap text-center">Metode</th>
                            <th scope="col" class="px-5 py-3.5 whitespace-nowrap text-center">Status</th>
                            <th scope="col" class="px-5 py-3.5 whitespace-nowrap text-center">Waktu (WIB)</th>
                            <th scope="col" class="px-5 py-3.5 whitespace-nowrap text-center no-print">Aksi Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                        @forelse ($transactions as $trx)
                            @php
                                $methodStyles = match ($trx['method']) {
                                    'Tunai' => 'bg-teal-50 text-teal-700 border-teal-100',
                                    'QRIS' => 'bg-red-50 text-red-600 border-red-100',
                                    default => 'bg-blue-50 text-blue-700 border-blue-100',
                                };
                            @endphp
                            <tr
                                class="hover:bg-slate-50/80 transition-colors transaction-row"
                                data-search="{{ strtolower($trx['invoice'] . ' ' . $trx['cashier'] . ' ' . $trx['method']) }}"
                                data-invoice="{{ $trx['invoice'] }}"
                                data-cashier="{{ $trx['cashier'] }}"
                                data-total="{{ $trx['total'] }}"
                                data-paid="{{ $trx['paid'] }}"
                                data-change="{{ $trx['change'] }}"
                                data-method="{{ $trx['method'] }}"
                                data-status="{{ $trx['status'] }}"
                                data-time="{{ $trx['time'] }}"
                            >
                                <!-- 1. NO. INVOICE -->
                                <td class="px-5 py-4 whitespace-nowrap font-bold text-red-600 tabular-nums">
                                    {{ $trx['invoice'] }}
                                </td>

                                <!-- 2. KASIR -->
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-full bg-slate-100 border border-slate-200/80 text-slate-600 text-[11px] font-bold flex items-center justify-center shrink-0">
                                            {{ $trx['initials'] }}
                                        </span>
                                        <span class="font-medium text-slate-700">{{ $trx['cashier'] }}</span>
                                    </div>
                                </td>

                                <!-- 3. TOTAL BELANJA -->
                                <td class="px-5 py-4 whitespace-nowrap text-right font-bold text-slate-800 tabular-nums">
                                    {{ $formatRupiah($trx['total']) }}
                                </td>

                                <!-- 4a. JUMLAH BAYAR -->
                                <td class="px-5 py-4 whitespace-nowrap text-right text-slate-500 font-medium tabular-nums">
                                    {{ $formatRupiah($trx['paid']) }}
                                </td>

                                <!-- 4b. KEMBALIAN -->
                                <td class="px-5 py-4 whitespace-nowrap text-right text-slate-500 font-medium tabular-nums">
                                    {{ $formatRupiah($trx['change']) }}
                                </td>

                                <!-- 5. METODE -->
                                <td class="px-5 py-4 whitespace-nowrap text-center">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-semibold {{ $methodStyles }}">
                                        @if ($trx['method'] === 'Tunai')
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="2" y="6" width="20" height="12" rx="2" />
                                                <circle cx="12" cy="12" r="2" />
                                            </svg>
                                        @elseif ($trx['method'] === 'QRIS')
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="3" width="7" height="7" rx="1" />
                                                <rect x="14" y="3" width="7" height="7" rx="1" />
                                                <rect x="3" y="14" width="7" height="7" rx="1" />
                                                <path d="M14 14h3v3h-3zM20 14v7M14 20h7" />
                                            </svg>
                                        @else
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                                <line x1="2" y1="10" x2="22" y2="10" />
                                            </svg>
                                        @endif
                                        <span>{{ $trx['method'] }}</span>
                                    </span>
                                </td>

                                <!-- 6. STATUS -->
                                <td class="px-5 py-4 whitespace-nowrap text-center">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>{{ $trx['status'] }}</span>
                                    </span>
                                </td>

                                <!-- 7. WAKTU (WIB) -->
                                <td class="px-5 py-4 whitespace-nowrap text-center text-slate-500 font-medium tabular-nums">
                                    {{ $trx['time'] }}
                                </td>

                                <!-- 8. AKSI STRUK -->
                                <td class="px-5 py-4 whitespace-nowrap text-center no-print">
                                    <button
                                        type="button"
                                        onclick='openReceiptModal(@json($trx))'
                                        title="Cetak Struk {{ $trx['invoice'] }}"
                                        aria-label="Cetak Struk {{ $trx['invoice'] }}"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="6 9 6 2 18 2 18 9" />
                                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                            <rect x="6" y="14" width="12" height="8" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-10 text-center text-sm text-slate-400">
                                    Tidak ada transaksi yang cocok dengan pencarian Anda.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="emptySearchRow" class="hidden">
                            <td colspan="9" class="px-5 py-10 text-center text-sm text-slate-400">
                                Tidak ada transaksi yang cocok dengan kata kunci pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            <div class="px-5 sm:px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-500 no-print">
                <div class="flex flex-wrap items-center gap-3">
                    <p id="paginationSummary">
                        Menampilkan <span class="font-semibold text-slate-700">1 - {{ count($transactions) }}</span> dari total
                        <span class="font-semibold text-slate-700">{{ number_format($totalTransactionsCount, 0, ',', '.') }}</span> transaksi hari ini
                    </p>
                    <span class="hidden sm:inline text-slate-300">•</span>
                    <label class="inline-flex items-center gap-2">
                        <span>Baris per halaman:</span>
                        <select
                            aria-label="Baris per halaman"
                            onchange="window.location.href = updateQueryParam('per_page', this.value)"
                            class="rounded-lg bg-white border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 focus:border-red-500 focus:outline-none"
                        >
                            @foreach ([6, 10, 25, 50] as $option)
                                <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <!-- Tombol Halaman Kanan -->
                <nav aria-label="Navigasi Halaman" class="inline-flex items-center gap-1.5 self-start sm:self-auto">
                    <button
                        type="button"
                        disabled
                        aria-label="Halaman sebelumnya"
                        class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-300 flex items-center justify-center cursor-not-allowed"
                    >
                        &lt;
                    </button>
                    <button
                        type="button"
                        aria-current="page"
                        class="w-8 h-8 rounded-full bg-red-600 text-white font-bold flex items-center justify-center shadow-xs"
                    >
                        1
                    </button>
                    <button
                        type="button"
                        class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-medium flex items-center justify-center transition-colors cursor-pointer"
                    >
                        2
                    </button>
                    <button
                        type="button"
                        class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-medium flex items-center justify-center transition-colors cursor-pointer"
                    >
                        3
                    </button>
                    <span class="px-1 text-slate-400">...</span>
                    <button
                        type="button"
                        class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-medium flex items-center justify-center transition-colors cursor-pointer"
                    >
                        15
                    </button>
                    <button
                        type="button"
                        aria-label="Halaman berikutnya"
                        class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 flex items-center justify-center transition-colors cursor-pointer"
                    >
                        &gt;
                    </button>
                </nav>
            </div>
        </section>
    </div>

    <!-- Modal Kustom Tanggal -->
    <div id="customDateModal" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-2xs flex items-center justify-center p-4 no-print">
        <div class="w-full max-w-sm bg-white border border-slate-100 rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-800">Pilih Rentang Tanggal</h3>
                <button type="button" onclick="toggleCustomDateModal(false)" class="text-slate-400 hover:text-slate-600 cursor-pointer">&times;</button>
            </div>
            <div class="space-y-3 text-xs">
                <div>
                    <label for="startDateInput" class="block font-medium text-slate-600 mb-1">Tanggal Mulai</label>
                    <input type="date" id="startDateInput" value="2024-10-18" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-slate-700 focus:border-red-500 focus:outline-none">
                </div>
                <div>
                    <label for="endDateInput" class="block font-medium text-slate-600 mb-1">Tanggal Akhir</label>
                    <input type="date" id="endDateInput" value="2024-10-24" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-slate-700 focus:border-red-500 focus:outline-none">
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" onclick="toggleCustomDateModal(false)" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                <button type="button" onclick="applyCustomDateRange()" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold cursor-pointer">Terapkan</button>
            </div>
        </div>
    </div>

    <!-- Modal Restock SKU Menipis -->
    <div id="restockModal" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-2xs flex items-center justify-center p-4 no-print">
        <div class="w-full max-w-md bg-white border border-slate-100 rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Daftar SKU Stok Menipis</h3>
                    <p class="text-xs text-slate-400">Prioritas pengadaan ulang gudang toko</p>
                </div>
                <button type="button" onclick="toggleRestockModal(false)" class="text-slate-400 hover:text-slate-600 text-lg cursor-pointer">&times;</button>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-slate-700">Minyak Goreng Bimoli 2L</p>
                        <p class="text-slate-400">SKU-MNY-002</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-red-50 text-red-600 font-bold">Sisa 4 pcs</span>
                </div>
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-slate-700">Gula Pasir Gulaku 1kg</p>
                        <p class="text-slate-400">SKU-GUL-011</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-red-50 text-red-600 font-bold">Sisa 6 pcs</span>
                </div>
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-slate-700">Beras Pandan Wangi 5kg</p>
                        <p class="text-slate-400">SKU-BRS-001</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-red-50 text-red-600 font-bold">Sisa 3 sak</span>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <button type="button" onclick="toggleRestockModal(false)" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Pratinjau Struk Kasir -->
    <div id="receiptModal" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-2xs flex items-center justify-center p-4 no-print">
        <div class="w-full max-w-sm bg-white border border-slate-100 rounded-2xl shadow-xl p-6">
            <div class="text-center border-b border-dashed border-slate-200 pb-4 mb-4">
                <p class="text-base font-extrabold text-slate-800">Warung<span class="text-red-600">Ku</span> POS</p>
                <p class="text-[11px] text-slate-400">Jl. Merdeka Raya No. 24 • Kasir Terverifikasi</p>
                <p id="receiptInvoice" class="mt-2 text-xs font-bold text-red-600"></p>
                <p id="receiptMeta" class="text-[11px] text-slate-400 mt-0.5"></p>
            </div>
            <div id="receiptItems" class="space-y-2 text-xs text-slate-700 border-b border-dashed border-slate-200 pb-4 mb-4"></div>
            <div class="space-y-1.5 text-xs">
                <div class="flex justify-between font-bold text-slate-800">
                    <span>Total Belanja</span>
                    <span id="receiptTotal"></span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Jumlah Bayar (<span id="receiptMethod"></span>)</span>
                    <span id="receiptPaid"></span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Kembalian</span>
                    <span id="receiptChange"></span>
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" onclick="closeReceiptModal()" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">Tutup</button>
                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold cursor-pointer">Cetak Struk</button>
            </div>
        </div>
    </div>

    <script>
        function formatRupiah(value) {
            return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
        }

        function updateQueryParam(key, value) {
            const url = new URL(window.location.href);
            url.searchParams.set(key, value);
            return url.toString();
        }

        function selectChartPoint(label, formattedAmount, x, y, index) {
            const tooltipText = document.getElementById('chartTooltipText');
            const tooltip = document.getElementById('chartTooltip');
            if (tooltipText) {
                tooltipText.textContent = `${label}: ${formattedAmount}`;
            }

            if (tooltip && window.innerWidth >= 1024) {
                const leftPct = Math.min(72, Math.max(4, (x / 760) * 100 - 11));
                const topPct = Math.max(0, (y / 230) * 100 - 20);
                tooltip.style.right = 'auto';
                tooltip.style.left = `${leftPct}%`;
                tooltip.style.top = `${topPct}%`;
            }

            document.querySelectorAll('.chart-point-halo').forEach((el) => {
                el.setAttribute('fill-opacity', el.dataset.index === String(index) ? '0.18' : '0');
            });

            document.querySelectorAll('.chart-point-dot').forEach((el) => {
                const isSelected = el.dataset.index === String(index);
                el.setAttribute('r', isSelected ? '5.5' : '4.5');
                el.setAttribute('fill', isSelected ? '#dc2626' : '#ffffff');
            });
        }

        function refreshDashboard(button) {
            const icon = button.querySelector('svg');
            if (icon) {
                icon.classList.add('animate-spin');
            }
            window.setTimeout(() => {
                window.location.reload();
            }, 350);
        }

        function toggleCustomDateModal(show) {
            document.getElementById('customDateModal').classList.toggle('hidden', !show);
        }

        function applyCustomDateRange() {
            const start = document.getElementById('startDateInput').value;
            const end = document.getElementById('endDateInput').value;
            if (start && end) {
                document.getElementById('customDateLabel').textContent = `${start} s/d ${end}`;
            }
            toggleCustomDateModal(false);
        }

        function toggleRestockModal(show) {
            document.getElementById('restockModal').classList.toggle('hidden', !show);
        }

        function filterTransactionsTable(query) {
            const needle = (query || '').trim().toLowerCase();
            const rows = document.querySelectorAll('.transaction-row');
            let visibleCount = 0;

            rows.forEach((row) => {
                const haystack = row.dataset.search || '';
                const matched = needle === '' || haystack.includes(needle);
                row.classList.toggle('hidden', !matched);
                if (matched) visibleCount++;
            });

            const emptyRow = document.getElementById('emptySearchRow');
            if (emptyRow) {
                emptyRow.classList.toggle('hidden', visibleCount > 0 || rows.length === 0);
            }
        }

        function openReceiptModal(trx) {
            document.getElementById('receiptInvoice').textContent = trx.invoice;
            document.getElementById('receiptMeta').textContent = `Kasir: ${trx.cashier} • ${trx.time} WIB`;
            document.getElementById('receiptTotal').textContent = formatRupiah(trx.total);
            document.getElementById('receiptMethod').textContent = trx.method;
            document.getElementById('receiptPaid').textContent = formatRupiah(trx.paid);
            document.getElementById('receiptChange').textContent = formatRupiah(trx.change);

            const itemsContainer = document.getElementById('receiptItems');
            itemsContainer.innerHTML = '';
            (trx.items || []).forEach((item) => {
                const row = document.createElement('div');
                row.className = 'flex items-start justify-between gap-3';
                row.innerHTML = `
                    <div>
                        <p class="font-medium text-slate-700">${item.name}</p>
                        <p class="text-[11px] text-slate-400">${item.qty} x ${formatRupiah(item.price)}</p>
                    </div>
                    <span class="font-semibold text-slate-800 tabular-nums">${formatRupiah(item.qty * item.price)}</span>
                `;
                itemsContainer.appendChild(row);
            });

            document.getElementById('receiptModal').classList.remove('hidden');
        }

        function closeReceiptModal() {
            document.getElementById('receiptModal').classList.add('hidden');
        }

        function exportTransactionsToCsv() {
            const headers = ['No. Invoice', 'Kasir', 'Total Belanja', 'Jumlah Bayar', 'Kembalian', 'Metode', 'Status', 'Waktu (WIB)'];
            const rows = [headers];

            document.querySelectorAll('.transaction-row:not(.hidden)').forEach((row) => {
                rows.push([
                    row.dataset.invoice,
                    row.dataset.cashier,
                    row.dataset.total,
                    row.dataset.paid,
                    row.dataset.change,
                    row.dataset.method,
                    row.dataset.status,
                    row.dataset.time,
                ]);
            });

            const csvContent = rows
                .map((cols) => cols.map((val) => `"${String(val ?? '').replaceAll('"', '""')}"`).join(','))
                .join('\n');

            const blob = new Blob(['\uFEFF' + csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'laporan-penjualan-warungku.csv';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        }
    </script>
</body>
</html>
