<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('priceTiers')->where('is_active', true);

        if ($request->filled('cari')) {
            $cari = $request->string('cari')->trim();
            $query->where(function ($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                  ->orWhere('sku', 'like', "%{$cari}%")
                  ->orWhere('barcode', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('category_slug', $request->kategori);
        }

        if ($request->filled('tipe_harga')) {
            match ($request->tipe_harga) {
                'grosir' => $query->has('priceTiers'),
                'ecer' => $query->doesntHave('priceTiers'),
                'low_stock' => $query->where('stock_pcs', '<', 10),
                default => null,
            };
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        $metrics = [
            'total_sku' => Product::where('is_active', true)->count(),
            'total_grosir' => Product::where('is_active', true)->has('priceTiers')->count(),
            'low_stock' => Product::where('is_active', true)->where('stock_pcs', '<', 10)->count(),
            'inventory_value' => Product::where('is_active', true)->selectRaw('SUM(cost_price * stock_pcs) as total')->value('total') ?? 0,
            'avg_margin' => 24,
        ];

        return view('produk.index', compact('products', 'metrics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|unique:products,sku',
            'barcode' => 'required|string',
            'name' => 'required|string|max:150',
            'category_slug' => 'required|string',
            'stock_pcs' => 'required|integer|min:0',
            'retail_price' => 'required|integer|min:0',
        ]);

        $categoryLabels = [
            'sembako' => 'Sembako & Beras',
            'minuman' => 'Minuman',
            'snack' => 'Makanan Ringan',
        ];

        Product::create([
            ...$validated,
            'category_name' => $categoryLabels[$validated['category_slug']] ?? ucfirst($validated['category_slug']),
            'cost_price' => (int) round($validated['retail_price'] * 0.76),
            'unit' => 'pcs',
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk baru berhasil ditambahkan ke katalog.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}