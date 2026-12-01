<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PosController extends Controller
{
    /**
     * Menampilkan halaman Transaksi Kasir POS WarungKu.
     */
    public function index(): View
    {
        $dbProducts = Product::query()
            ->orderBy('name')
            ->get()
            ->filter(static fn (Product $product): bool => ! isset($product->is_active_pos) || (bool) $product->is_active_pos)
            ->values();

        $isDemoCatalog = $dbProducts->isEmpty();

        $products = $isDemoCatalog
            ? $this->getDemoCatalog()
            : $dbProducts->map(static function (Product $product): array {
                return [
                    'id' => $product->id,
                    'sku' => $product->sku ?? ('SKU-' . str_pad((string) $product->id, 4, '0', STR_PAD_LEFT)),
                    'name' => $product->name,
                    'category' => $product->category ?: 'Sembako',
                    'unit' => $product->unit ?: 'pcs',
                    'stock' => (int) $product->stock,
                    'min_stock' => (int) ($product->min_stock ?? 5),
                    'selling_price' => (float) $product->selling_price,
                    'wholesale_price' => $product->wholesale_price ? (float) $product->wholesale_price : null,
                    'wholesale_min_qty' => $product->wholesale_min_qty ? (int) $product->wholesale_min_qty : null,
                    'image_url' => $product->image ? asset('storage/' . $product->image) : null,
                    'badge_text' => null,
                    'badge_color' => 'slate',
                    'is_demo' => false,
                ];
            })->all();

        $categories = [
            ['key' => 'all', 'label' => 'Semua Produk', 'icon' => 'grid'],
            ['key' => 'Sembako', 'label' => 'Sembako', 'icon' => 'bag'],
            ['key' => 'Minuman Dingin', 'label' => 'Minuman Dingin', 'icon' => 'cup'],
            ['key' => 'Snack & Biskuit', 'label' => 'Snack & Biskuit', 'icon' => 'cookie'],
            ['key' => 'Bumbu Dapur', 'label' => 'Bumbu Dapur', 'icon' => 'spice'],
        ];

        $currentUser = [
            'name' => auth()->user()->name ?? 'Budi Santoso',
            'role' => 'Admin Toko',
            'branch' => 'Cabang Utama - Pasar Baru',
            'shift' => 'Shift 1 (08:00 - 16:00 WIB)',
            'terminal' => 'Mesin Kasir #01 Siap',
            'initials' => 'BS',
        ];

        $receiptNumber = '#TRX-' . now()->format('Ymd') . '-0089';

        $notifications = [
            [
                'title' => 'Terminal Kasir #01 Terhubung',
                'detail' => 'Sinkronisasi stok & harga grosir otomatis aktif',
                'time' => 'Baru saja',
            ],
            [
                'title' => 'Stok Menipis: Beras Ramos 5kg',
                'detail' => 'Sisa 24 karung di Cabang Utama - Pasar Baru',
                'time' => '12 menit lalu',
            ],
            [
                'title' => 'Update Skema Grosir',
                'detail' => 'Harga grosir Minyak Goreng Bimoli 2L diperbarui',
                'time' => '1 jam lalu',
            ],
        ];

        return view('admin.pos.index', compact(
            'products',
            'categories',
            'currentUser',
            'receiptNumber',
            'notifications',
            'isDemoCatalog'
        ));
    }

    /**
     * Memproses checkout transaksi POS, memotong stok, dan mengembalikan data struk.
     */
    public function checkout(Request $request): JsonResponse
    {
        if ($request->boolean('demo_mode') && Product::count() === 0) {
            $request->validate([
                'items' => 'required|array|min:1',
                'items.*.name' => 'required|string',
                'items.*.qty' => 'required|integer|min:1',
                'items.*.selling_price' => 'required|numeric|min:0',
                'payment_method' => 'nullable|string|in:Tunai,QRIS,Debit Bank',
                'cash_received' => 'nullable|numeric|min:0',
                'receipt_number' => 'nullable|string|max:50',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi demo berhasil diproses! (Tambahkan produk ke database untuk pemotongan stok nyata).',
                'receipt' => $this->buildReceiptPayload($request->all()),
            ]);
        }

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'payment_method' => 'nullable|string|in:Tunai,QRIS,Debit Bank',
            'cash_received' => 'nullable|numeric|min:0',
            'receipt_number' => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            $receiptItems = [];
            $subtotalRetail = 0;
            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['id']);
                $qty = (int) $item['qty'];

                if ($product->stock < $qty) {
                    throw new \RuntimeException("Stok produk {$product->name} tidak mencukupi (tersisa {$product->stock}).");
                }

                $retailPrice = (float) $product->selling_price;
                $hasWholesale = $product->wholesale_price
                    && $product->wholesale_min_qty
                    && $qty >= (int) $product->wholesale_min_qty;
                $appliedPrice = $hasWholesale ? (float) $product->wholesale_price : $retailPrice;

                $lineRetail = $retailPrice * $qty;
                $lineTotal = $appliedPrice * $qty;

                $subtotalRetail += $lineRetail;
                $totalAmount += $lineTotal;

                $product->stock -= $qty;
                $product->save();

                $receiptItems[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'qty' => $qty,
                    'unit' => $product->unit ?: 'pcs',
                    'retail_price' => $retailPrice,
                    'applied_price' => $appliedPrice,
                    'is_wholesale' => $hasWholesale,
                    'line_total' => $lineTotal,
                    'remaining_stock' => (int) $product->stock,
                ];
            }

            $paymentMethod = $validated['payment_method'] ?? 'Tunai';
            $cashReceived = (float) ($validated['cash_received'] ?? $totalAmount);
            if ($paymentMethod === 'Tunai' && $cashReceived < $totalAmount) {
                throw new \RuntimeException('Nominal uang diterima kurang dari total pembayaran.');
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil! Stok produk telah diperbarui.',
                'receipt' => [
                    'number' => $validated['receipt_number'] ?? ('#TRX-' . now()->format('Ymd') . '-' . random_int(1000, 9999)),
                    'timestamp' => now()->format('d/m/Y H:i:s'),
                    'cashier' => auth()->user()->name ?? 'Budi Santoso',
                    'branch' => 'Cabang Utama - Pasar Baru',
                    'payment_method' => $paymentMethod,
                    'subtotal_retail' => $subtotalRetail,
                    'wholesale_discount' => max(0, $subtotalRetail - $totalAmount),
                    'total_amount' => $totalAmount,
                    'cash_received' => $paymentMethod === 'Tunai' ? $cashReceived : $totalAmount,
                    'change_amount' => $paymentMethod === 'Tunai' ? max(0, $cashReceived - $totalAmount) : 0,
                    'items' => $receiptItems,
                ],
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Membangun payload struk untuk mode katalog contoh ketika database produk kosong.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function buildReceiptPayload(array $payload): array
    {
        $items = [];
        $subtotalRetail = 0;
        $totalAmount = 0;

        foreach ($payload['items'] as $item) {
            $qty = (int) $item['qty'];
            $retailPrice = (float) $item['selling_price'];
            $wholesalePrice = isset($item['wholesale_price']) && $item['wholesale_price'] !== null ? (float) $item['wholesale_price'] : null;
            $wholesaleMin = isset($item['wholesale_min_qty']) && $item['wholesale_min_qty'] !== null ? (int) $item['wholesale_min_qty'] : null;
            $isWholesale = $wholesalePrice !== null && $wholesaleMin !== null && $qty >= $wholesaleMin;
            $appliedPrice = $isWholesale ? $wholesalePrice : $retailPrice;

            $subtotalRetail += $retailPrice * $qty;
            $totalAmount += $appliedPrice * $qty;

            $items[] = [
                'id' => $item['id'] ?? 0,
                'name' => $item['name'],
                'qty' => $qty,
                'unit' => $item['unit'] ?? 'pcs',
                'retail_price' => $retailPrice,
                'applied_price' => $appliedPrice,
                'is_wholesale' => $isWholesale,
                'line_total' => $appliedPrice * $qty,
                'remaining_stock' => max(0, ((int) ($item['stock'] ?? 0)) - $qty),
            ];
        }

        $paymentMethod = $payload['payment_method'] ?? 'Tunai';
        $cashReceived = (float) ($payload['cash_received'] ?? $totalAmount);

        return [
            'number' => $payload['receipt_number'] ?? ('#TRX-' . now()->format('Ymd') . '-0089'),
            'timestamp' => now()->format('d/m/Y H:i:s'),
            'cashier' => auth()->user()->name ?? 'Budi Santoso',
            'branch' => 'Cabang Utama - Pasar Baru',
            'payment_method' => $paymentMethod,
            'subtotal_retail' => $subtotalRetail,
            'wholesale_discount' => max(0, $subtotalRetail - $totalAmount),
            'total_amount' => $totalAmount,
            'cash_received' => $paymentMethod === 'Tunai' ? $cashReceived : $totalAmount,
            'change_amount' => $paymentMethod === 'Tunai' ? max(0, $cashReceived - $totalAmount) : 0,
            'items' => $items,
        ];
    }

    /**
     * Katalog awal untuk pratinjau POS saat tabel products belum terisi.
     *
     * @return list<array<string, mixed>>
     */
    private function getDemoCatalog(): array
    {
        return [
            [
                'id' => 1,
                'sku' => '8992761139014',
                'name' => 'Minyak Goreng Bimoli 2L',
                'category' => 'Sembako',
                'unit' => 'pouch',
                'stock' => 38,
                'min_stock' => 10,
                'selling_price' => 38500,
                'wholesale_price' => 35000,
                'wholesale_min_qty' => 5,
                'image_url' => null,
                'badge_text' => 'Pouch 2L',
                'badge_color' => 'red',
                'is_demo' => true,
            ],
            [
                'id' => 2,
                'sku' => '8997014220015',
                'name' => 'Beras Ramos Super 5kg',
                'category' => 'Sembako',
                'unit' => 'karung',
                'stock' => 24,
                'min_stock' => 5,
                'selling_price' => 74000,
                'wholesale_price' => 71500,
                'wholesale_min_qty' => 3,
                'image_url' => null,
                'badge_text' => 'Karung 5kg',
                'badge_color' => 'slate',
                'is_demo' => true,
            ],
            [
                'id' => 3,
                'sku' => '089686010947',
                'name' => 'Indomie Mi Goreng 85g',
                'category' => 'Snack & Biskuit',
                'unit' => 'pcs',
                'stock' => 140,
                'min_stock' => 20,
                'selling_price' => 3100,
                'wholesale_price' => 2900,
                'wholesale_min_qty' => 10,
                'image_url' => null,
                'badge_text' => 'Terlaris',
                'badge_color' => 'emerald',
                'is_demo' => true,
            ],
            [
                'id' => 4,
                'sku' => '8996001301883',
                'name' => 'Teh Pucuk Harum 350ml',
                'category' => 'Minuman Dingin',
                'unit' => 'botol',
                'stock' => 52,
                'min_stock' => 12,
                'selling_price' => 4000,
                'wholesale_price' => 3600,
                'wholesale_min_qty' => 12,
                'image_url' => null,
                'badge_text' => 'Dingin',
                'badge_color' => 'blue',
                'is_demo' => true,
            ],
            [
                'id' => 5,
                'sku' => '8997022101016',
                'name' => 'Gulaku Tebu Premium 1kg',
                'category' => 'Bumbu Dapur',
                'unit' => 'pack',
                'stock' => 45,
                'min_stock' => 10,
                'selling_price' => 17500,
                'wholesale_price' => 16500,
                'wholesale_min_qty' => 6,
                'image_url' => null,
                'badge_text' => 'Tebu Alami',
                'badge_color' => 'emerald',
                'is_demo' => true,
            ],
            [
                'id' => 6,
                'sku' => '8991002101425',
                'name' => 'Kopi Kapal Api Spesial',
                'category' => 'Minuman Dingin',
                'unit' => 'pack',
                'stock' => 63,
                'min_stock' => 10,
                'selling_price' => 15000,
                'wholesale_price' => 14100,
                'wholesale_min_qty' => 10,
                'image_url' => null,
                'badge_text' => '165g',
                'badge_color' => 'slate',
                'is_demo' => true,
            ],
        ];
    }
}