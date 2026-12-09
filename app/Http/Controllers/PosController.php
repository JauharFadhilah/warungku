<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductWholesale;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosController extends Controller
{
    /**
     * Menampilkan halaman Transaksi Kasir POS WarungKu.
     */
    public function index(Request $request): View
    {
        $categories = Category::query()->orderBy('id')->get();
        $products = Product::with(['category', 'wholesales'])
            ->where('status', 'aktif')
            ->orderBy('id')
            ->get();

        $productsPayload = $products
            ->map(fn (Product $product): array => $this->transformProduct($product))
            ->values()
            ->all();

        $invoiceNumber = Transaction::generateInvoiceNumber();
        $user = $request->user();

        return view('pos.index', [
            'categories' => $categories,
            'products' => $products,
            'productsPayload' => $productsPayload,
            'invoiceNumber' => $invoiceNumber,
            'activeBranch' => $user?->branch ?: 'Cabang Utama - Pasar Baru',
            'shiftLabel' => 'Shift 1 (08:00 - 16:00)',
            'terminalCode' => 'Mesin Kasir #01 Siap',
        ]);
    }

    /**
     * Menyinkronkan katalog produk, stok, dan nomor nota terbaru secara real-time.
     */
    public function sync(): JsonResponse
    {
        $products = Product::with(['category', 'wholesales'])
            ->where('status', 'aktif')
            ->orderBy('id')
            ->get()
            ->map(fn (Product $product): array => $this->transformProduct($product))
            ->values()
            ->all();

        return response()->json([
            'products' => $products,
            'invoice_number' => Transaction::generateInvoiceNumber(),
            'synced_at' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Memvalidasi, menghitung harga grosir server-side, menyimpan transaksi, dan memotong stok produk.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(['cash', 'qris', 'debit'])],
            'cash_amount' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ], [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'items.required' => 'Keranjang belanja masih kosong.',
            'items.min' => 'Tambahkan minimal 1 produk ke keranjang.',
            'items.*.qty.min' => 'Jumlah pembelian minimal 1 unit.',
        ]);

        // Gabungkan item dengan product_id yang sama agar validasi stok akurat
        $groupedItems = [];
        foreach ($validated['items'] as $item) {
            $productId = (int) $item['product_id'];
            $groupedItems[$productId] = ($groupedItems[$productId] ?? 0) + (int) $item['qty'];
        }

        $paymentMethod = $validated['payment_method'];
        $cashInput = (float) ($validated['cash_amount'] ?? 0);

        $result = DB::transaction(function () use ($request, $groupedItems, $paymentMethod, $cashInput): array {
            $productIds = array_keys($groupedItems);

            $products = Product::with('wholesales')
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotalRetail = 0.0;
            $totalDiscount = 0.0;
            $grandTotal = 0.0;
            $detailRows = [];
            $receiptItems = [];
            $updatedStocks = [];

            foreach ($groupedItems as $productId => $qty) {
                /** @var Product|null $product */
                $product = $products->get($productId);

                if (! $product || $product->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'items' => 'Produk tidak ditemukan atau sudah tidak aktif.',
                    ]);
                }

                if ($product->stock_qty < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi (tersedia {$product->stock_qty} {$product->unit}).",
                    ]);
                }

                $pricing = $product->resolvePricingForQty($qty);

                $subtotalRetail += $pricing['retail_subtotal'];
                $totalDiscount += $pricing['discount_amount'];
                $grandTotal += $pricing['subtotal'];

                $detailRows[] = [
                    'product_id' => $product->id,
                    'price' => $pricing['unit_price'],
                    'qty' => $qty,
                    'subtotal' => $pricing['subtotal'],
                    'discount_amount' => $pricing['discount_amount'],
                ];

                $receiptItems[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'unit' => $product->unit,
                    'qty' => $qty,
                    'retail_price' => $pricing['retail_price'],
                    'unit_price' => $pricing['unit_price'],
                    'is_wholesale' => $pricing['is_wholesale'],
                    'discount_amount' => $pricing['discount_amount'],
                    'subtotal' => $pricing['subtotal'],
                ];

                $product->decrement('stock_qty', $qty);
                $updatedStocks[$product->id] = max(0, $product->stock_qty - $qty);
            }

            $cashAmount = $paymentMethod === 'cash' ? $cashInput : $grandTotal;
            if ($paymentMethod === 'cash' && $cashAmount < $grandTotal) {
                throw ValidationException::withMessages([
                    'cash_amount' => 'Uang diterima kurang dari total pembayaran.',
                ]);
            }

            $changeAmount = $paymentMethod === 'cash'
                ? max(0.0, $cashAmount - $grandTotal)
                : 0.0;

            $transaction = Transaction::create([
                'invoice_number' => Transaction::generateInvoiceNumber(),
                'user_id' => $request->user()->id,
                'subtotal' => $subtotalRetail,
                'total_discount' => $totalDiscount,
                'grand_total' => $grandTotal,
                'payment_method' => $paymentMethod,
                'cash_amount' => $cashAmount,
                'change_amount' => $changeAmount,
                'status' => 'lunas',
            ]);

            $transaction->details()->createMany($detailRows);

            return [
                'transaction' => $transaction,
                'receipt_items' => $receiptItems,
                'updated_stocks' => $updatedStocks,
            ];
        });

        /** @var Transaction $transaction */
        $transaction = $result['transaction'];

        return response()->json([
            'message' => "Transaksi {$transaction->invoice_number} berhasil disimpan!",
            'transaction' => [
                'id' => $transaction->id,
                'invoice_number' => $transaction->invoice_number,
                'cashier_name' => $request->user()->name,
                'payment_method' => $transaction->payment_method,
                'subtotal' => (float) $transaction->subtotal,
                'total_discount' => (float) $transaction->total_discount,
                'grand_total' => (float) $transaction->grand_total,
                'cash_amount' => (float) $transaction->cash_amount,
                'change_amount' => (float) $transaction->change_amount,
                'status' => $transaction->status,
                'created_at' => $transaction->created_at?->format('d M Y, H:i:s'),
                'items' => $result['receipt_items'],
            ],
            'updated_stocks' => $result['updated_stocks'],
            'next_invoice_number' => Transaction::generateInvoiceNumber(),
        ], 201);
    }

    /**
     * Menyiapkan payload produk terstruktur untuk katalog POS.
     *
     * @return array<string, mixed>
     */
    private function transformProduct(Product $product): array
    {
        $wholesales = $product->wholesales
            ->sortBy('min_qty')
            ->values()
            ->map(fn (ProductWholesale $tier): array => [
                'min_qty' => (int) $tier->min_qty,
                'wholesale_price' => (float) $tier->wholesale_price,
            ])
            ->all();

        $badge = $this->resolveVariantBadge($product, $wholesales);

        return [
            'id' => $product->id,
            'sku' => $product->sku,
            'barcode' => $product->barcode,
            'name' => $product->name,
            'unit' => $product->unit ?: 'pcs',
            'stock_qty' => (int) $product->stock_qty,
            'sell_price_retail' => (float) $product->sell_price_retail,
            'image_url' => $product->imageUrl(),
            'category_id' => $product->category_id,
            'category_name' => $product->category?->name ?? 'Umum',
            'category_slug' => $product->category?->slug ?? 'umum',
            'variant_badge' => $badge['label'],
            'variant_badge_tone' => $badge['tone'],
            'wholesales' => $wholesales,
        ];
    }

    /**
     * Menentukan badge varian ringkas untuk kartu produk POS.
     *
     * @param  list<array{min_qty: int, wholesale_price: float}>  $wholesales
     * @return array{label: string, tone: string}
     */
    private function resolveVariantBadge(Product $product, array $wholesales): array
    {
        $name = mb_strtolower($product->name);

        if (str_contains($name, 'indomie')) {
            return ['label' => 'Terlaris', 'tone' => 'emerald'];
        }
        if (str_contains($name, '2l')) {
            return ['label' => 'Pouch 2L', 'tone' => 'red'];
        }
        if (str_contains($name, '5kg')) {
            return ['label' => 'Karung 5kg', 'tone' => 'slate'];
        }
        if (str_contains($name, 'teh') || str_contains($name, 'aqua') || str_contains($name, 'dingin')) {
            return ['label' => 'Dingin', 'tone' => 'slate'];
        }
        if (str_contains($name, 'gulaku')) {
            return ['label' => 'Tebu Alami', 'tone' => 'emerald'];
        }
        if (preg_match('/(\d+\s?(?:g|gr|kg|ml|l))/i', $product->name, $match)) {
            return ['label' => $match[1], 'tone' => 'slate'];
        }
        if ($wholesales !== []) {
            return ['label' => 'Grosir', 'tone' => 'red'];
        }

        return ['label' => strtoupper((string) $product->unit), 'tone' => 'slate'];
    }
}
