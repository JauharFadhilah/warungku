<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman Dashboard Admin & Laporan Penjualan WarungKu.
     */
    public function index(Request $request): View
    {
        $period = $request->string('period')->toString() ?: 'today';
        if (! in_array($period, ['yesterday', 'today', '7days', 'month'], true)) {
            $period = 'today';
        }

        $search = trim($request->string('search')->toString());
        $perPage = (int) $request->integer('per_page', 25);
        if (! in_array($perPage, [6, 10, 25, 50], true)) {
            $perPage = 25;
        }

        $periodLabels = [
            'yesterday' => 'Kemarin',
            'today' => 'Hari Ini (24 Okt 2024)',
            '7days' => '7 Hari Terakhir',
            'month' => 'Bulan Ini',
        ];

        $kpisByPeriod = [
            'yesterday' => [
                'omzet' => 7620000,
                'omzet_growth' => '+3.0% vs target harian',
                'target_label' => 'Target: 7.4M',
                'transactions' => 128,
                'avg_basket' => 59531,
                'active_skus' => 384,
                'low_stock_skus' => 9,
                'inventory_value' => 49120000,
                'margin_pct' => 23,
            ],
            'today' => [
                'omzet' => 8450000,
                'omzet_growth' => '+14.2% vs target harian',
                'target_label' => 'Target: 7.4M',
                'transactions' => 142,
                'avg_basket' => 59500,
                'active_skus' => 384,
                'low_stock_skus' => 12,
                'inventory_value' => 48650000,
                'margin_pct' => 24,
            ],
            '7days' => [
                'omzet' => 50850000,
                'omzet_growth' => '+3.8% vs target mingguan',
                'target_label' => 'Target: 49.0M',
                'transactions' => 864,
                'avg_basket' => 58854,
                'active_skus' => 384,
                'low_stock_skus' => 12,
                'inventory_value' => 48650000,
                'margin_pct' => 24,
            ],
            'month' => [
                'omzet' => 198420000,
                'omzet_growth' => '+10.2% vs target bulanan',
                'target_label' => 'Target: 180.0M',
                'transactions' => 3412,
                'avg_basket' => 58154,
                'active_skus' => 384,
                'low_stock_skus' => 12,
                'inventory_value' => 48650000,
                'margin_pct' => 25,
            ],
        ];

        $trendSeries = [
            ['label' => '18 Okt', 'day' => 'Jumat', 'amount' => 5850000, 'transactions' => 104],
            ['label' => '19 Okt', 'day' => 'Sabtu', 'amount' => 6420000, 'transactions' => 115],
            ['label' => '20 Okt', 'day' => 'Minggu', 'amount' => 7080000, 'transactions' => 122],
            ['label' => '21 Okt', 'day' => 'Senin', 'amount' => 6150000, 'transactions' => 109],
            ['label' => '22 Okt', 'day' => 'Selasa', 'amount' => 8120000, 'transactions' => 136],
            ['label' => '23 Okt', 'day' => 'Rabu', 'amount' => 8780000, 'transactions' => 136],
            ['label' => 'Hari Ini', 'day' => 'Kamis', 'amount' => 8450000, 'transactions' => 142, 'is_today' => true],
        ];

        $paymentDistributions = [
            [
                'key' => 'qris',
                'label' => 'QRIS Digital (GoPay, OVO, BCA)',
                'percentage' => 52,
                'amount' => 4394000,
                'bar_class' => 'bg-red-600',
                'dot_class' => 'bg-red-600',
            ],
            [
                'key' => 'cash',
                'label' => 'Tunai / Uang Pas & Kembalian',
                'percentage' => 38,
                'amount' => 3211000,
                'bar_class' => 'bg-emerald-600',
                'dot_class' => 'bg-emerald-600',
            ],
            [
                'key' => 'edc',
                'label' => 'EDC Debit & Transfer Bank',
                'percentage' => 10,
                'amount' => 845000,
                'bar_class' => 'bg-slate-600',
                'dot_class' => 'bg-slate-600',
            ],
        ];

        $activeShift = [
            'name' => 'Budi Santoso',
            'initials' => 'BS',
            'terminal' => 'KASIR 01',
            'shift_time' => 'Shift Pagi (07:30 - 16:00 WIB)',
            'processed_notes' => 82,
            'total_notes' => 142,
            'speed' => '1m 24s',
        ];

        $allTransactions = [
            [
                'invoice' => '#TRX-20241024-006',
                'cashier' => 'Budi Santoso',
                'initials' => 'BS',
                'total' => 125000,
                'paid' => 150000,
                'change' => 25000,
                'method' => 'Tunai',
                'status' => 'Lunas',
                'time' => '14:48:12',
                'items' => [
                    ['name' => 'Beras Pandan Wangi 5kg', 'qty' => 1, 'price' => 74000],
                    ['name' => 'Minyak Goreng Bimoli 2L', 'qty' => 1, 'price' => 38000],
                    ['name' => 'Gula Pasir Gulaku 1kg', 'qty' => 1, 'price' => 13000],
                ],
            ],
            [
                'invoice' => '#TRX-20241024-005',
                'cashier' => 'Budi Santoso',
                'initials' => 'BS',
                'total' => 48500,
                'paid' => 48500,
                'change' => 0,
                'method' => 'QRIS',
                'status' => 'Lunas',
                'time' => '14:42:05',
                'items' => [
                    ['name' => 'Kopi Kapal Api Special 165g', 'qty' => 2, 'price' => 16500],
                    ['name' => 'Susu Kental Manis Frisian Flag', 'qty' => 1, 'price' => 15500],
                ],
            ],
            [
                'invoice' => '#TRX-20241024-004',
                'cashier' => 'Ani Permata',
                'initials' => 'AP',
                'total' => 310000,
                'paid' => 310000,
                'change' => 0,
                'method' => 'Debit BCA',
                'status' => 'Lunas',
                'time' => '14:35:50',
                'items' => [
                    ['name' => 'Indomie Goreng (1 Dus / 40 pcs)', 'qty' => 2, 'price' => 118000],
                    ['name' => 'Teh Pucuk Harum 350ml (1 Krat)', 'qty' => 1, 'price' => 74000],
                ],
            ],
            [
                'invoice' => '#TRX-20241024-003',
                'cashier' => 'Budi Santoso',
                'initials' => 'BS',
                'total' => 76000,
                'paid' => 100000,
                'change' => 24000,
                'method' => 'Tunai',
                'status' => 'Lunas',
                'time' => '14:19:14',
                'items' => [
                    ['name' => 'Telur Ayam Negeri 1kg', 'qty' => 2, 'price' => 29000],
                    ['name' => 'Kecap Manis Bango 520ml', 'qty' => 1, 'price' => 18000],
                ],
            ],
            [
                'invoice' => '#TRX-20241024-002',
                'cashier' => 'Ani Permata',
                'initials' => 'AP',
                'total' => 540000,
                'paid' => 540000,
                'change' => 0,
                'method' => 'QRIS',
                'status' => 'Lunas',
                'time' => '13:58:33',
                'items' => [
                    ['name' => 'Paket Grosir Sembako Warung A', 'qty' => 3, 'price' => 180000],
                ],
            ],
            [
                'invoice' => '#TRX-20241024-001',
                'cashier' => 'Budi Santoso',
                'initials' => 'BS',
                'total' => 18000,
                'paid' => 20000,
                'change' => 2000,
                'method' => 'Tunai',
                'status' => 'Lunas',
                'time' => '13:40:02',
                'items' => [
                    ['name' => 'Air Mineral Aqua 1500ml', 'qty' => 3, 'price' => 6000],
                ],
            ],
        ];

        $transactions = array_values(array_filter($allTransactions, function (array $trx) use ($search): bool {
            if ($search === '') {
                return true;
            }

            $needle = mb_strtolower($search);

            return str_contains(mb_strtolower($trx['invoice']), $needle)
                || str_contains(mb_strtolower($trx['cashier']), $needle)
                || str_contains(mb_strtolower($trx['method']), $needle);
        }));

        return view('admin.dashboard', [
            'period' => $period,
            'periodLabels' => $periodLabels,
            'search' => $search,
            'perPage' => $perPage,
            'kpi' => $kpisByPeriod[$period],
            'trendSeries' => $trendSeries,
            'trendSummary' => [
                'date_range' => '18 - 24 Okt',
                'total_7days' => 50850000,
                'target_amount' => 7000000,
                'target_label' => 'Target 7.0M',
                'average_7days' => 7264000,
                'highest_day' => 'Kamis (Hari Ini)',
                'conversion_rate' => '98.4% Nota Sah',
            ],
            'paymentDistributions' => $paymentDistributions,
            'activeShift' => $activeShift,
            'transactions' => $transactions,
            'totalTransactionsCount' => $kpisByPeriod[$period]['transactions'],
        ]);
    }
}
