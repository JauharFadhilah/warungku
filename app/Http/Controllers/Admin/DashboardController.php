<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const APP_DISPLAY_TZ = 'Asia/Jakarta';
    private const DAILY_TARGET_AMOUNT = 7000000;
    private const LOW_STOCK_THRESHOLD = 10;

    /**
     * Menampilkan halaman Dashboard Admin & Laporan Penjualan WarungKu.
     */
    public function index(Request $request): View
    {
        $nowWib = Carbon::now(self::APP_DISPLAY_TZ);

        $period = $request->string('period')->toString() ?: 'today';
        if (! in_array($period, ['yesterday', 'today', '7days', 'month', 'custom'], true)) {
            $period = 'today';
        }

        $search = trim($request->string('search')->toString());
        $perPage = (int) $request->integer('per_page', 25);
        if (! in_array($perPage, [5, 6, 10, 25, 50], true)) {
            $perPage = 25;
        }
        $currentPage = max(1, (int) $request->integer('page', 1));

        [$rangeStartWib, $rangeEndWib, $customStartStr, $customEndStr] = $this->resolvePeriodRange(
            $period,
            $request->string('start_date')->toString(),
            $request->string('end_date')->toString(),
            $nowWib
        );

        // Jika period=custom tetapi tanggal tidak valid, fallback ke today
        if ($period === 'custom' && (! $customStartStr || ! $customEndStr)) {
            $period = 'today';
        }

        $periodLabels = [
            'yesterday' => 'Kemarin',
            'today' => 'Hari Ini (' . $nowWib->copy()->locale('id')->translatedFormat('d M Y') . ')',
            '7days' => '7 Hari Terakhir',
            'month' => 'Bulan Ini',
        ];

        // Ambil transaksi nyata dari database sesuai periode aktif
        $periodTransactions = $this->fetchTransactionsInRange($rangeStartWib, $rangeEndWib);
        $validTransactions = $periodTransactions->where('status_raw', 'lunas')->values();

        $totalValidCount = $validTransactions->count();
        $totalAllCount = $periodTransactions->count();
        $omzet = (float) $validTransactions->sum('total');
        $avgBasket = $totalValidCount > 0 ? (int) round($omzet / $totalValidCount) : 0;

        // Bandingkan dengan periode sebelumnya yang setara durasinya
        $periodDays = max(1, $rangeStartWib->copy()->startOfDay()->diffInDays($rangeEndWib->copy()->startOfDay()) + 1);
        $prevEndWib = $rangeStartWib->copy()->subSecond();
        $prevStartWib = $prevEndWib->copy()->subDays($periodDays - 1)->startOfDay();
        $previousOmzet = $this->sumValidOmzetInRange($prevStartWib, $prevEndWib);

        $periodTarget = self::DAILY_TARGET_AMOUNT * $periodDays;
        [$omzetGrowthLabel, $omzetGrowthTone] = $this->resolveOmzetGrowth($omzet, $previousOmzet, $periodTarget);

        // Metrik Katalog, SKU Aktif, Stok Menipis & Nilai Inventaris Gudang dari DB
        $catalogStats = $this->fetchCatalogStats();

        // Realisasi HPP & Margin dari detail transaksi yang lunas pada periode aktif
        $cogsSold = (float) $validTransactions->sum('cogs_total');
        $unitsSold = (int) $validTransactions->sum('units_total');
        $skusSoldCount = $validTransactions
            ->flatMap(fn (array $trx): array => $trx['product_ids'] ?? [])
            ->unique()
            ->count();

        $marginPct = ($totalValidCount > 0 && $omzet > 0)
            ? (int) round((($omzet - $cogsSold) / $omzet) * 100)
            : 0;

        $kpi = [
            'omzet_label' => match ($period) {
                'yesterday' => 'Omzet Kemarin',
                'today' => 'Omzet Hari Ini',
                '7days' => 'Omzet 7 Hari',
                'month' => 'Omzet Bulan Ini',
                'custom' => 'Omzet Periode',
            },
            'omzet' => $omzet,
            'omzet_growth' => $omzetGrowthLabel,
            'omzet_growth_tone' => $omzetGrowthTone,
            'target_label' => 'Target: ' . $this->formatCompactRupiah($periodTarget),
            'transactions' => $totalValidCount,
            'avg_basket' => $avgBasket,
            'active_skus' => $catalogStats['active_skus'],
            'low_stock_skus' => $catalogStats['low_stock_skus'],
            'units_sold' => $unitsSold,
            'skus_sold_count' => $skusSoldCount,
            'inventory_value' => $catalogStats['inventory_value'],
            'cogs_sold' => $cogsSold,
            'margin_pct' => $marginPct,
        ];

        // Grafik Tren Penjualan dari transaksi database
        [$trendSeries, $trendSummary] = $this->buildTrendData($period, $rangeStartWib, $rangeEndWib, $nowWib);

        // Distribusi Pembayaran berkorelasi langsung dengan transaksi periode aktif
        $paymentDistributions = $this->buildPaymentDistributions($validTransactions);

        // Informasi akun yang login sebagai pemroses nota
        $activeShift = $this->buildActiveShiftSummary(
            $request->user(),
            $periodTransactions,
            $validTransactions,
            $nowWib
        );

        // Filter pencarian tabel riwayat transaksi terkini
        $filteredTransactions = $periodTransactions
            ->filter(function (array $trx) use ($search): bool {
                if ($search === '') {
                    return true;
                }

                $needle = mb_strtolower($search);

                return str_contains(mb_strtolower($trx['invoice']), $needle)
                    || str_contains(mb_strtolower($trx['cashier']), $needle)
                    || str_contains(mb_strtolower($trx['method']), $needle);
            })
            ->values()
            ->all();

        $totalFiltered = count($filteredTransactions);
        $lastPage = max(1, (int) ceil($totalFiltered / $perPage));
        $resolvedPage = min($currentPage, $lastPage);
        $offset = ($resolvedPage - 1) * $perPage;
        $paginatedItems = array_slice($filteredTransactions, $offset, $perPage);

        $transactionsPaginator = new LengthAwarePaginator(
            $paginatedItems,
            $totalFiltered,
            $perPage,
            $resolvedPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('admin.dashboard', [
            'period' => $period,
            'periodLabels' => $periodLabels,
            'customStartDate' => $customStartStr ?: $nowWib->copy()->subDays(6)->toDateString(),
            'customEndDate' => $customEndStr ?: $nowWib->toDateString(),
            'isCustomPeriod' => $period === 'custom',
            'search' => $search,
            'perPage' => $perPage,
            'kpi' => $kpi,
            'lowStockProducts' => $catalogStats['low_stock_products'],
            'trendSeries' => $trendSeries,
            'trendSummary' => $trendSummary,
            'paymentDistributions' => $paymentDistributions,
            'activeShift' => $activeShift,
            'transactions' => $paginatedItems,
            'transactionsPaginator' => $transactionsPaginator,
            'totalTransactionsCount' => $totalFiltered,
            'totalAllPeriodTransactions' => $totalAllCount,
        ]);
    }

    /**
     * Menentukan rentang waktu WIB [start, end] berdasarkan filter periode.
     *
     * @return array{0: Carbon, 1: Carbon, 2: string|null, 3: string|null}
     */
    private function resolvePeriodRange(string $period, string $startInput, string $endInput, Carbon $nowWib): array
    {
        if ($period === 'custom' && $startInput !== '' && $endInput !== '') {
            try {
                $start = Carbon::parse($startInput, self::APP_DISPLAY_TZ)->startOfDay();
                $end = Carbon::parse($endInput, self::APP_DISPLAY_TZ)->endOfDay();

                if ($start->greaterThan($end)) {
                    [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
                }

                return [$start, $end, $start->toDateString(), $end->toDateString()];
            } catch (\Throwable) {
                // Abaikan input tanggal tidak valid dan fallback ke hari ini
            }
        }

        return match ($period) {
            'yesterday' => [
                $nowWib->copy()->subDay()->startOfDay(),
                $nowWib->copy()->subDay()->endOfDay(),
                null,
                null,
            ],
            '7days' => [
                $nowWib->copy()->subDays(6)->startOfDay(),
                $nowWib->copy()->endOfDay(),
                null,
                null,
            ],
            'month' => [
                $nowWib->copy()->startOfMonth(),
                $nowWib->copy()->endOfDay(),
                null,
                null,
            ],
            default => [
                $nowWib->copy()->startOfDay(),
                $nowWib->copy()->endOfDay(),
                null,
                null,
            ],
        };
    }

    /**
     * Mengambil seluruh transaksi nyata pada rentang waktu tertentu.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function fetchTransactionsInRange(Carbon $startWib, Carbon $endWib): Collection
    {
        if (! Schema::hasTable('transactions')) {
            return collect();
        }

        $appTz = config('app.timezone', 'UTC');
        $queryStart = $startWib->copy()->timezone($appTz);
        $queryEnd = $endWib->copy()->timezone($appTz);

        return Transaction::with(['user', 'details.product'])
            ->whereBetween('created_at', [$queryStart, $queryEnd])
            ->latest('id')
            ->get()
            ->map(function (Transaction $trx): array {
                $methodKey = strtolower((string) $trx->payment_method);
                $methodLabel = match ($methodKey) {
                    'cash' => 'Tunai',
                    'qris' => 'QRIS',
                    'debit' => 'Debit Bank',
                    default => ucfirst((string) $trx->payment_method),
                };

                $statusRaw = strtolower((string) $trx->status);
                $createdWib = $trx->created_at?->copy()->timezone(self::APP_DISPLAY_TZ);

                $cogsTotal = 0.0;
                $unitsTotal = 0;
                $productIds = [];

                $items = $trx->details->map(function (TransactionDetail $detail) use (&$cogsTotal, &$unitsTotal, &$productIds): array {
                    $qty = (int) $detail->qty;
                    $buyPrice = (float) ($detail->product?->buy_price ?? 0);
                    $cogsTotal += $buyPrice * $qty;
                    $unitsTotal += $qty;
                    if ($detail->product_id) {
                        $productIds[] = (int) $detail->product_id;
                    }

                    return [
                        'name' => $detail->product?->name ?? 'Produk',
                        'qty' => $qty,
                        'price' => (float) $detail->price,
                    ];
                })->values()->all();

                return [
                    'id' => $trx->id,
                    'user_id' => $trx->user_id,
                    'invoice' => $trx->invoice_number,
                    'cashier' => $trx->user?->name ?? 'Kasir POS',
                    'initials' => $trx->user?->initials() ?? 'KP',
                    'total' => (float) $trx->grand_total,
                    'paid' => (float) $trx->cash_amount,
                    'change' => (float) $trx->change_amount,
                    'method_key' => $methodKey,
                    'method' => $methodLabel,
                    'status_raw' => $statusRaw,
                    'status' => ucfirst($statusRaw ?: 'lunas'),
                    'time' => $createdWib?->format('H:i:s') ?? Carbon::now(self::APP_DISPLAY_TZ)->format('H:i:s'),
                    'date_wib' => $createdWib?->toDateString(),
                    'created_at_ts' => $trx->created_at?->getTimestamp(),
                    'is_live' => true,
                    'cogs_total' => $cogsTotal,
                    'units_total' => $unitsTotal,
                    'product_ids' => $productIds,
                    'items' => $items,
                ];
            });
    }

    /**
     * Menghitung total omzet lunas pada rentang waktu tertentu.
     */
    private function sumValidOmzetInRange(Carbon $startWib, Carbon $endWib): float
    {
        if (! Schema::hasTable('transactions')) {
            return 0.0;
        }

        $appTz = config('app.timezone', 'UTC');

        return (float) Transaction::query()
            ->where('status', 'lunas')
            ->whereBetween('created_at', [
                $startWib->copy()->timezone($appTz),
                $endWib->copy()->timezone($appTz),
            ])
            ->sum('grand_total');
    }

    /**
     * Menghitung label pertumbuhan omzet secara dinamis.
     *
     * @return array{0: string, 1: string}
     */
    private function resolveOmzetGrowth(float $omzet, float $previousOmzet, float $periodTarget): array
    {
        if ($omzet <= 0) {
            return ['Belum ada transaksi', 'neutral'];
        }

        if ($previousOmzet > 0) {
            $pct = (($omzet - $previousOmzet) / $previousOmzet) * 100;
            $label = sprintf('%+.1f%% vs periode lalu', $pct);

            return [$label, $pct >= 0 ? 'positive' : 'negative'];
        }

        $targetPct = min(999.9, ($omzet / max(1, $periodTarget)) * 100);

        return [sprintf('%.1f%% dari target', $targetPct), 'positive'];
    }

    /**
     * Mengambil ringkasan katalog SKU aktif, stok menipis, dan nilai inventaris gudang.
     *
     * @return array{active_skus: int, low_stock_skus: int, inventory_value: float, low_stock_products: Collection<int, Product>}
     */
    private function fetchCatalogStats(): array
    {
        if (! Schema::hasTable('products')) {
            return [
                'active_skus' => 0,
                'low_stock_skus' => 0,
                'inventory_value' => 0.0,
                'low_stock_products' => collect(),
            ];
        }

        $activeQuery = Product::query()->where('status', 'aktif');

        $activeSkus = (clone $activeQuery)->count();
        $lowStockProducts = (clone $activeQuery)
            ->where('stock_qty', '<', self::LOW_STOCK_THRESHOLD)
            ->orderBy('stock_qty')
            ->orderBy('name')
            ->get();

        $inventoryValue = (float) ((clone $activeQuery)
            ->selectRaw('COALESCE(SUM(buy_price * stock_qty), 0) as total')
            ->value('total') ?? 0);

        return [
            'active_skus' => $activeSkus,
            'low_stock_skus' => $lowStockProducts->count(),
            'inventory_value' => $inventoryValue,
            'low_stock_products' => $lowStockProducts,
        ];
    }

    /**
     * Menyusun seri grafik dan ringkasan tren penjualan harian dari tabel transactions.
     *
     * @return array{0: list<array<string, mixed>>, 1: array<string, mixed>}
     */
    private function buildTrendData(string $period, Carbon $rangeStartWib, Carbon $rangeEndWib, Carbon $nowWib): array
    {
        if (in_array($period, ['month', 'custom'], true)) {
            $chartStart = $rangeStartWib->copy()->startOfDay();
            $chartEnd = $rangeEndWib->copy()->endOfDay();
            $chartTitle = $period === 'month'
                ? 'Tren Penjualan Bulan Ini'
                : 'Tren Penjualan Periode Dipilih';
        } elseif ($period === 'yesterday') {
            $chartEnd = $nowWib->copy()->subDay()->endOfDay();
            $chartStart = $chartEnd->copy()->subDays(6)->startOfDay();
            $chartTitle = 'Tren Penjualan 7 Hari Terakhir';
        } else {
            $chartEnd = $nowWib->copy()->endOfDay();
            $chartStart = $chartEnd->copy()->subDays(6)->startOfDay();
            $chartTitle = 'Tren Penjualan 7 Hari Terakhir';
        }

        $chartTransactions = $this->fetchTransactionsInRange($chartStart, $chartEnd);
        $validChartTransactions = $chartTransactions->where('status_raw', 'lunas');
        $groupedByDate = $validChartTransactions->groupBy('date_wib');

        $todayStr = $nowWib->toDateString();
        $trendSeries = [];
        $cursor = $chartStart->copy()->startOfDay();
        $endDay = $chartEnd->copy()->startOfDay();

        while ($cursor->lessThanOrEqualTo($endDay)) {
            $dateKey = $cursor->toDateString();
            $dayRows = $groupedByDate->get($dateKey, collect());
            $isToday = $dateKey === $todayStr;
            $dayName = $cursor->copy()->locale('id')->translatedFormat('l');

            $trendSeries[] = [
                'date' => $dateKey,
                'label' => $isToday ? 'Hari Ini' : $cursor->copy()->locale('id')->translatedFormat('d M'),
                'day' => $dayName,
                'amount' => (float) $dayRows->sum('total'),
                'transactions' => $dayRows->count(),
                'is_today' => $isToday,
            ];

            $cursor->addDay();
        }

        $dayCount = max(1, count($trendSeries));
        $totalChartAmount = (float) array_sum(array_column($trendSeries, 'amount'));
        $avgDailyAmount = (int) round($totalChartAmount / $dayCount);

        $highestDayLabel = 'Belum ada data';
        if ($totalChartAmount > 0) {
            $best = collect($trendSeries)->sortByDesc('amount')->first();
            if ($best && $best['amount'] > 0) {
                $highestDayLabel = $best['is_today']
                    ? "{$best['day']} (Hari Ini)"
                    : "{$best['day']} ({$best['label']})";
            }
        }

        $totalAllChartTrx = $chartTransactions->count();
        $validChartCount = $validChartTransactions->count();
        $conversionRatePct = $totalAllChartTrx > 0
            ? round(($validChartCount / $totalAllChartTrx) * 100, 1)
            : 0;

        $dateRangeLabel = $chartStart->copy()->locale('id')->translatedFormat('d M')
            . ' - '
            . $chartEnd->copy()->locale('id')->translatedFormat('d M');

        $summary = [
            'title' => $chartTitle,
            'day_count' => $dayCount,
            'date_range' => $dateRangeLabel,
            'total_7days' => $totalChartAmount,
            'target_amount' => self::DAILY_TARGET_AMOUNT,
            'target_label' => 'Target ' . $this->formatCompactRupiah(self::DAILY_TARGET_AMOUNT),
            'average_7days' => $avgDailyAmount,
            'highest_day' => $highestDayLabel,
            'conversion_rate' => $conversionRatePct . '% Nota Sah',
        ];

        return [$trendSeries, $summary];
    }

    /**
     * Menghitung distribusi metode pembayaran berdasarkan transaksi nyata.
     *
     * @param  Collection<int, array<string, mixed>>  $validTransactions
     * @return list<array<string, mixed>>
     */
    private function buildPaymentDistributions(Collection $validTransactions): array
    {
        $definitions = [
            'qris' => [
                'key' => 'qris',
                'label' => 'QRIS Digital (GoPay, OVO, BCA)',
                'bar_class' => 'bg-red-600',
                'dot_class' => 'bg-red-600',
            ],
            'cash' => [
                'key' => 'cash',
                'label' => 'Tunai / Uang Pas & Kembalian',
                'bar_class' => 'bg-emerald-600',
                'dot_class' => 'bg-emerald-600',
            ],
            'debit' => [
                'key' => 'edc',
                'label' => 'EDC Debit & Transfer Bank',
                'bar_class' => 'bg-slate-600',
                'dot_class' => 'bg-slate-600',
            ],
        ];

        $amounts = [];
        $counts = [];
        foreach (array_keys($definitions) as $methodKey) {
            $subset = $validTransactions->where('method_key', $methodKey);
            $amounts[$methodKey] = (float) $subset->sum('total');
            $counts[$methodKey] = $subset->count();
        }

        $totalAmount = array_sum($amounts);
        $percentages = $this->allocatePercentages($amounts, $totalAmount);

        $distributions = [];
        foreach ($definitions as $methodKey => $meta) {
            $distributions[] = [
                ...$meta,
                'percentage' => $percentages[$methodKey],
                'amount' => $amounts[$methodKey],
                'count' => $counts[$methodKey],
            ];
        }

        return $distributions;
    }

    /**
     * Membagi persentase bulat agar total non-nol tepat 100%.
     *
     * @param  array<string, float>  $amounts
     * @return array<string, int>
     */
    private function allocatePercentages(array $amounts, float $totalAmount): array
    {
        $result = [];
        if ($totalAmount <= 0) {
            foreach (array_keys($amounts) as $key) {
                $result[$key] = 0;
            }

            return $result;
        }

        $remainders = [];
        $allocated = 0;
        foreach ($amounts as $key => $value) {
            $exact = ($value / $totalAmount) * 100;
            $floor = (int) floor($exact);
            $result[$key] = $floor;
            $remainders[$key] = $exact - $floor;
            $allocated += $floor;
        }

        $missing = 100 - $allocated;
        if ($missing > 0) {
            arsort($remainders);
            foreach (array_keys($remainders) as $key) {
                if ($missing <= 0) {
                    break;
                }
                if ($amounts[$key] > 0) {
                    $result[$key]++;
                    $missing--;
                }
            }
        }

        return $result;
    }

    /**
     * Menyusun ringkasan akun login aktif yang memproses nota.
     *
     * @param  Collection<int, array<string, mixed>>  $periodTransactions
     * @param  Collection<int, array<string, mixed>>  $validTransactions
     * @return array<string, mixed>
     */
    private function buildActiveShiftSummary(
        ?User $loggedInUser,
        Collection $periodTransactions,
        Collection $validTransactions,
        Carbon $nowWib
    ): array {
        $userTransactions = $loggedInUser
            ? $validTransactions->where('user_id', $loggedInUser->id)->values()
            : collect();

        $processedNotes = $userTransactions->count();
        $totalNotes = $validTransactions->count();

        $speedLabel = 'Menunggu input nota';
        if ($processedNotes === 1) {
            $speedLabel = '1 nota berhasil diproses';
        } elseif ($processedNotes >= 2) {
            $timestamps = $userTransactions
                ->pluck('created_at_ts')
                ->filter()
                ->sort()
                ->values();

            if ($timestamps->count() >= 2) {
                $spanSeconds = max(1, (int) ($timestamps->last() - $timestamps->first()));
                $avgSeconds = (int) round($spanSeconds / max(1, $timestamps->count() - 1));
                $minutes = intdiv($avgSeconds, 60);
                $seconds = $avgSeconds % 60;
                $speedLabel = $minutes > 0
                    ? "Rata-rata {$minutes}m {$seconds}s / nota"
                    : "Rata-rata {$seconds}s / nota";
            } else {
                $speedLabel = "{$processedNotes} nota diproses";
            }
        }

        $hour = (int) $nowWib->format('H');
        $shiftWindow = $hour < 15
            ? 'Shift Pagi (07:30 - 15:00 WIB)'
            : 'Shift Sore (15:00 - 22:00 WIB)';

        $branch = $loggedInUser?->branch ?: 'Cabang Utama - Pasar Baru';

        return [
            'name' => $loggedInUser?->name ?? 'Akun Login',
            'initials' => $loggedInUser?->initials() ?? 'WK',
            'photo_url' => $loggedInUser?->photoUrl(),
            'role_label' => $loggedInUser?->roleLabel() ?? 'Administrator',
            'terminal' => $loggedInUser?->isAdmin() ? 'ADMIN LOGIN' : 'KASIR AKTIF',
            'staff_code' => $loggedInUser?->displayStaffCode() ?? 'STF-000',
            'branch' => $branch,
            'shift_time' => "{$branch} • {$shiftWindow}",
            'processed_notes' => $processedNotes,
            'total_notes' => $totalNotes,
            'all_period_notes' => $periodTransactions->count(),
            'speed' => $speedLabel,
        ];
    }

    /**
     * Format nominal ringkas untuk badge target (mis. 7.0M).
     */
    private function formatCompactRupiah(float $amount): string
    {
        if ($amount >= 1000000) {
            return number_format($amount / 1000000, 1, '.', '') . 'M';
        }

        if ($amount >= 1000) {
            return number_format($amount / 1000, 0, '.', '') . 'K';
        }

        return (string) (int) round($amount);
    }
}
