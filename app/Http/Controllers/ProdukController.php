<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProdukController extends Controller
{
    /**
     * Daftar satuan ritel default WarungKu.
     *
     * @return list<string>
     */
    private function unitOptions(): array
    {
        return ['pcs', 'pouch', 'dus', 'kg', 'botol', 'renteng', 'pak', 'kaleng', 'karung'];
    }

    /**
     * Memastikan kategori default tersedia jika tabel categories masih kosong.
     */
    private function ensureDefaultCategories(): void
    {
        if (Category::query()->exists()) {
            return;
        }

        $defaults = [
            ['slug' => 'sembako', 'name' => 'Sembako'],
            ['slug' => 'minuman-dingin', 'name' => 'Minuman Dingin'],
            ['slug' => 'snack-biskuit', 'name' => 'Snack & Biskuit'],
            ['slug' => 'bumbu-dapur', 'name' => 'Bumbu Dapur'],
        ];

        foreach ($defaults as $item) {
            Category::firstOrCreate(['slug' => $item['slug']], ['name' => $item['name']]);
        }
    }

    /**
     * Menampilkan halaman Manajemen Produk & Harga Grosir.
     */
    public function index(Request $request, ?Product $product = null): View
    {
        $this->ensureDefaultCategories();

        $categories = Category::query()->orderBy('name')->get();
        $hasMinStock = Schema::hasColumn('products', 'min_stock');

        $query = Product::with(['category', 'wholesales'])->where('status', 'aktif');

        if ($request->filled('cari')) {
            $cari = $request->string('cari')->trim();
            $query->where(function ($q) use ($cari): void {
                $q->where('name', 'like', "%{$cari}%")
                    ->orWhere('sku', 'like', "%{$cari}%")
                    ->orWhere('barcode', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $slug = $request->string('kategori')->toString();
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }

        if ($request->filled('tipe_harga')) {
            match ($request->tipe_harga) {
                'grosir' => $query->has('wholesales'),
                'ecer' => $query->doesntHave('wholesales'),
                'low_stock' => $hasMinStock
                    ? $query->whereColumn('stock_qty', '<', 'min_stock')
                    : $query->where('stock_qty', '<', 10),
                default => null,
            };
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        $activeBase = Product::query()->where('status', 'aktif');
        $lowStockCount = $hasMinStock
            ? (clone $activeBase)->whereColumn('stock_qty', '<', 'min_stock')->count()
            : (clone $activeBase)->where('stock_qty', '<', 10)->count();

        $marginProducts = (clone $activeBase)
            ->where('sell_price_retail', '>', 0)
            ->get(['buy_price', 'sell_price_retail']);

        $avgMargin = $marginProducts->isNotEmpty()
            ? (int) round($marginProducts->avg(function (Product $p): float {
                $sell = (float) $p->sell_price_retail;
                $buy = (float) $p->buy_price;

                return $sell > 0 ? (($sell - $buy) / $sell) * 100 : 0.0;
            }))
            : 24;

        $metrics = [
            'total_sku' => (clone $activeBase)->count(),
            'total_grosir' => (clone $activeBase)->has('wholesales')->count(),
            'low_stock' => $lowStockCount,
            'inventory_value' => (float) ((clone $activeBase)->selectRaw('COALESCE(SUM(buy_price * stock_qty), 0) as total')->value('total') ?? 0),
            'avg_margin' => max(0, $avgMargin),
        ];

        $editingProductPayload = null;
        if ($product && $product->exists) {
            $product->loadMissing('wholesales');
            $editingProductPayload = $this->serializeProductForModal($product);
        }

        return view('produk.index', [
            'products' => $products,
            'categories' => $categories,
            'metrics' => $metrics,
            'unitOptions' => $this->unitOptions(),
            'editingProductPayload' => $editingProductPayload,
        ]);
    }

    /**
     * Menyimpan produk baru beserta foto & skema tiering harga grosir.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProductRequest($request);
        $categoryId = $this->resolveCategoryId($validated);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('products', 'public');
        }

        $retailPrice = (float) ($validated['sell_price_retail'] ?? $validated['retail_price']);
        $buyPrice = isset($validated['buy_price']) && $validated['buy_price'] !== ''
            ? (float) $validated['buy_price']
            : round($retailPrice * 0.76, 2);
        $stockQty = (int) ($validated['stock_qty'] ?? $validated['stock_pcs'] ?? 0);
        $minStock = (int) ($validated['min_stock'] ?? 10);
        $unit = strtolower(trim((string) ($validated['unit'] ?? 'pcs'))) ?: 'pcs';

        $wholesales = $this->normalizeWholesales($request->input('wholesales', []));

        DB::transaction(function () use ($validated, $categoryId, $retailPrice, $buyPrice, $stockQty, $minStock, $unit, $photoPath, $wholesales): void {
            $attributes = [
                'category_id' => $categoryId,
                'sku' => trim($validated['sku']),
                'barcode' => isset($validated['barcode']) && trim((string) $validated['barcode']) !== ''
                    ? trim((string) $validated['barcode'])
                    : null,
                'name' => trim($validated['name']),
                'unit' => $unit,
                'stock_qty' => $stockQty,
                'buy_price' => $buyPrice,
                'sell_price_retail' => $retailPrice,
                'image' => $photoPath,
                'status' => 'aktif',
            ];

            if (Schema::hasColumn('products', 'min_stock')) {
                $attributes['min_stock'] = $minStock;
            }

            $product = Product::create($attributes);

            if ($wholesales !== []) {
                $product->wholesales()->createMany($wholesales);
            }
        });

        return redirect()
            ->route('produk.index')
            ->with('success', "Produk {$validated['name']} berhasil ditambahkan ke katalog.");
    }

    /**
     * Memperbarui data produk, foto thumbnail, dan skema tiering harga grosir.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProductRequest($request, $product);
        $categoryId = $this->resolveCategoryId($validated);

        $imagePath = $product->image;
        if ($request->hasFile('photo')) {
            $this->deleteStoredProductPhoto($product->image);
            $imagePath = $request->file('photo')->store('products', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $this->deleteStoredProductPhoto($product->image);
            $imagePath = null;
        }

        $retailPrice = (float) ($validated['sell_price_retail'] ?? $validated['retail_price']);
        $buyPrice = isset($validated['buy_price']) && $validated['buy_price'] !== ''
            ? (float) $validated['buy_price']
            : round($retailPrice * 0.76, 2);
        $stockQty = (int) ($validated['stock_qty'] ?? $validated['stock_pcs'] ?? 0);
        $minStock = (int) ($validated['min_stock'] ?? $product->effectiveMinStock());
        $unit = strtolower(trim((string) ($validated['unit'] ?? $product->unit ?? 'pcs'))) ?: 'pcs';

        $wholesales = $this->normalizeWholesales($request->input('wholesales', []));

        DB::transaction(function () use ($product, $validated, $categoryId, $retailPrice, $buyPrice, $stockQty, $minStock, $unit, $imagePath, $wholesales): void {
            $attributes = [
                'category_id' => $categoryId,
                'sku' => trim($validated['sku']),
                'barcode' => isset($validated['barcode']) && trim((string) $validated['barcode']) !== ''
                    ? trim((string) $validated['barcode'])
                    : null,
                'name' => trim($validated['name']),
                'unit' => $unit,
                'stock_qty' => $stockQty,
                'buy_price' => $buyPrice,
                'sell_price_retail' => $retailPrice,
                'image' => $imagePath,
            ];

            if (Schema::hasColumn('products', 'min_stock')) {
                $attributes['min_stock'] = $minStock;
            }

            $product->update($attributes);

            $product->wholesales()->delete();
            if ($wholesales !== []) {
                $product->wholesales()->createMany($wholesales);
            }
        });

        return redirect()
            ->route('produk.index')
            ->with('success', "Data produk {$validated['name']} berhasil diperbarui.");
    }

    /**
     * Menghapus produk (atau menonaktifkan jika sudah tercatat pada riwayat transaksi).
     */
    public function destroy(Product $product): RedirectResponse
    {
        $productName = $product->name;

        if ($product->transactionDetails()->exists()) {
            $product->update(['status' => 'nonaktif']);

            return redirect()
                ->route('produk.index')
                ->with('success', "Produk {$productName} memiliki riwayat transaksi sehingga dinonaktifkan dari katalog aktif.");
        }

        $this->deleteStoredProductPhoto($product->image);
        $product->delete();

        return redirect()
            ->route('produk.index')
            ->with('success', "Produk {$productName} berhasil dihapus dari katalog.");
    }

    /**
     * Mengunduh katalog produk dan tiering harga grosir dalam format CSV.
     */
    public function export(): StreamedResponse
    {
        $filename = 'katalog-produk-warungku-'.now()->format('Y-m-d').'.csv';
        $products = Product::with(['category', 'wholesales'])
            ->where('status', 'aktif')
            ->orderBy('id')
            ->get();

        return response()->streamDownload(static function () use ($products): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'SKU',
                'Barcode',
                'Nama Produk',
                'Kategori',
                'Satuan',
                'Stok',
                'Batas Min Stok',
                'Harga Beli (HPP)',
                'Harga Eceran',
                'Skema Grosir',
            ]);

            foreach ($products as $product) {
                $tiersText = $product->wholesales
                    ->map(fn ($tier): string => "Min {$tier->min_qty}: Rp ".number_format((float) $tier->wholesale_price, 0, ',', '.'))
                    ->implode(' | ');

                fputcsv($handle, [
                    $product->sku,
                    $product->barcode ?: '-',
                    $product->name,
                    $product->category_name,
                    $product->unit,
                    $product->stock_qty,
                    $product->effectiveMinStock(),
                    (float) $product->buy_price,
                    (float) $product->sell_price_retail,
                    $tiersText ?: 'Eceran saja',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Memvalidasi input tambah/ubah produk.
     *
     * @return array<string, mixed>
     */
    private function validateProductRequest(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'sku' => ['required', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($product?->id)],
            'barcode' => ['nullable', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id', 'required_without:category_slug'],
            'category_slug' => ['nullable', 'string', 'max:80', 'required_without:category_id'],
            'unit' => ['nullable', 'string', 'max:20'],
            'stock_qty' => ['nullable', 'integer', 'min:0', 'required_without:stock_pcs'],
            'stock_pcs' => ['nullable', 'integer', 'min:0', 'required_without:stock_qty'],
            'min_stock' => ['nullable', 'integer', 'min:0'],
            'buy_price' => ['nullable', 'numeric', 'min:0'],
            'sell_price_retail' => ['nullable', 'numeric', 'min:0', 'required_without:retail_price'],
            'retail_price' => ['nullable', 'numeric', 'min:0', 'required_without:sell_price_retail'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
            'wholesales' => ['nullable', 'array'],
            'wholesales.*.min_qty' => ['nullable', 'integer', 'min:2'],
            'wholesales.*.wholesale_price' => ['nullable', 'numeric', 'min:0'],
        ], [
            'sku.required' => 'Kode SKU wajib diisi.',
            'sku.unique' => 'Kode SKU sudah terdaftar pada produk lain.',
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required_without' => 'Kategori produk wajib dipilih.',
            'sell_price_retail.required_without' => 'Harga jual eceran wajib diisi.',
            'photo.image' => 'File thumbnail harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto produk maksimal 2 MB.',
            'wholesales.*.min_qty.min' => 'Minimal pembelian grosir paling sedikit 2 unit.',
        ]);
    }

    /**
     * Menentukan ID kategori dari input category_id atau category_slug.
     *
     * @param  array<string, mixed>  $validated
     */
    private function resolveCategoryId(array $validated): int
    {
        if (! empty($validated['category_id'])) {
            return (int) $validated['category_id'];
        }

        $slug = (string) ($validated['category_slug'] ?? 'sembako');
        $categoryLabels = [
            'sembako' => 'Sembako',
            'minuman' => 'Minuman Dingin',
            'minuman-dingin' => 'Minuman Dingin',
            'snack' => 'Snack & Biskuit',
            'snack-biskuit' => 'Snack & Biskuit',
            'bumbu-dapur' => 'Bumbu Dapur',
        ];

        $category = Category::firstOrCreate(
            ['slug' => $slug],
            ['name' => $categoryLabels[$slug] ?? ucfirst(str_replace('-', ' ', $slug))]
        );

        return (int) $category->id;
    }

    /**
     * Menormalkan baris tiering grosir yang dikirim dari Alpine.js.
     *
     * @param  mixed  $rawTiers
     * @return list<array{min_qty: int, wholesale_price: float}>
     */
    private function normalizeWholesales(mixed $rawTiers): array
    {
        if (! is_array($rawTiers)) {
            return [];
        }

        $byQty = [];
        foreach ($rawTiers as $tier) {
            if (! is_array($tier)) {
                continue;
            }
            $minQty = isset($tier['min_qty']) ? (int) $tier['min_qty'] : 0;
            $price = isset($tier['wholesale_price']) ? (float) $tier['wholesale_price'] : 0.0;

            if ($minQty < 2 || $price <= 0) {
                continue;
            }

            $byQty[$minQty] = [
                'min_qty' => $minQty,
                'wholesale_price' => $price,
            ];
        }

        ksort($byQty);

        return array_values($byQty);
    }

    /**
     * Menghapus foto produk yang tersimpan di storage publik (mengabaikan aset statis /images).
     */
    private function deleteStoredProductPhoto(?string $imagePath): void
    {
        if (! $imagePath || str_starts_with($imagePath, '/') || str_starts_with($imagePath, 'http')) {
            return;
        }

        if (Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }

    /**
     * Memformat data produk untuk kebutuhan edit modal Alpine.js.
     *
     * @return array<string, mixed>
     */
    public function serializeProductForModal(Product $product): array
    {
        return [
            'id' => $product->id,
            'sku' => $product->sku,
            'barcode' => $product->barcode ?? '',
            'name' => $product->name,
            'category_id' => $product->category_id,
            'unit' => strtolower((string) ($product->unit ?: 'pcs')),
            'stock_qty' => (int) $product->stock_qty,
            'min_stock' => $product->effectiveMinStock(),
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
    }
}
