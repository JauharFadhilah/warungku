<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk.
     */
    public function index(): View
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Menampilkan halaman form tambah produk.
     */
    public function create(): View
    {
        return view('admin.products.create');
    }

    /**
     * Menyimpan data produk baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku'               => 'required|string|max:100|unique:products,sku',
            'name'              => 'required|string|max:255',
            'category'          => 'nullable|string|max:255',
            'unit'              => 'required|string|max:50',
            'stock'             => 'required|integer|min:0',
            'min_stock'         => 'required|integer|min:0',
            'purchase_price'    => 'required|numeric|min:0',
            'selling_price'     => 'required|numeric|min:0',
            'wholesale_price'   => 'nullable|numeric|min:0',
            'wholesale_min_qty' => 'nullable|integer|min:1',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $validated['image'] = $imagePath;
        $validated['is_active_pos'] = $request->has('is_active_pos') ? 1 : 0;

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit($id): View
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Memperbarui data produk di database.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'sku'               => 'required|string|max:100|unique:products,sku,' . $id,
            'name'              => 'required|string|max:255',
            'category'          => 'nullable|string|max:255',
            'unit'              => 'required|string|max:50',
            'stock'             => 'required|integer|min:0',
            'min_stock'         => 'required|integer|min:0',
            'purchase_price'    => 'required|numeric|min:0',
            'selling_price'     => 'required|numeric|min:0',
            'wholesale_price'   => 'nullable|numeric|min:0',
            'wholesale_min_qty' => 'nullable|integer|min:1',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $validated['image'] = $imagePath;
        $validated['is_active_pos'] = $request->has('is_active_pos') ? 1 : 0;

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus data produk dari database.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}