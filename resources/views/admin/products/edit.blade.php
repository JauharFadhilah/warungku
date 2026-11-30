<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - WarungKu</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .bg-warung-red { background-color: #dc3545; }
        .btn-warung { background-color: #dc3545; color: white; }
        .btn-warung:hover { background-color: #bb2d3b; color: white; }
    </style>
</head>
<body class="py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <!-- Header -->
                    <div class="card-header bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                        <h5 class="modal-title fw-bold text-danger mb-0">
                            <i class="fas fa-edit me-2"></i> Edit Produk: {{ $product->name }}
                        </h5>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger m-4 mb-0 py-2 small rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form Edit -->
                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="card-body px-4 py-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Kode Produk (SKU / Barcode) *</label>
                                    <input type="text" class="form-control" name="sku" value="{{ old('sku', $product->sku) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Satuan Ritel *</label>
                                    <select class="form-select" name="unit" required>
                                        <option value="" disabled>Pilih Satuan</option>
                                        <option value="Pcs" {{ old('unit', $product->unit) == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                        <option value="Pack" {{ old('unit', $product->unit) == 'Pack' ? 'selected' : '' }}>Pack</option>
                                        <option value="Kg" {{ old('unit', $product->unit) == 'Kg' ? 'selected' : '' }}>Kg</option>
                                        <option value="Liter" {{ old('unit', $product->unit) == 'Liter' ? 'selected' : '' }}>Liter</option>
                                        <option value="Dus" {{ old('unit', $product->unit) == 'Dus' ? 'selected' : '' }}>Dus</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Produk Lengkap *</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $product->name) }}" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Kategori *</label>
                                    <input type="text" class="form-control" name="category" value="{{ old('category', $product->category) }}" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label small fw-bold">Stok Saat Ini *</label>
                                    <input type="number" class="form-control" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label small fw-bold">Batas Stok Minimum *</label>
                                    <input type="number" class="form-control" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" min="0" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Harga Beli / Modal (Rp) *</label>
                                    <input type="number" class="form-control" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" min="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Harga Jual Eceran (Rp) *</label>
                                    <input type="number" class="form-control" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" min="0" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Harga Grosir (Opsional)</label>
                                    <input type="number" class="form-control" name="wholesale_price" value="{{ old('wholesale_price', $product->wholesale_price) }}" min="0">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Minimal Qty Grosir</label>
                                    <input type="number" class="form-control" name="wholesale_min_qty" value="{{ old('wholesale_min_qty', $product->wholesale_min_qty) }}" min="1">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Foto Produk (Biarkan kosong jika tidak ingin diubah)</label>
                                @if($product->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="Foto Produk" class="img-thumbnail" style="height: 60px;">
                                    </div>
                                @endif
                                <input type="file" class="form-control" name="image">
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="is_active_pos" name="is_active_pos" value="1" {{ old('is_active_pos', $product->is_active_pos) ? 'checked' : '' }}>
                                <label class="form-check-label text-dark small fw-medium" for="is_active_pos">
                                    Langsung tampilkan di halaman kasir POS
                                </label>
                            </div>
                        </div>

                        <div class="card-footer bg-light px-4 py-3 d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm px-4 rounded-pill">Batal</a>
                            <button type="submit" class="btn btn-warung btn-sm px-4 rounded-pill fw-semibold">Perbarui Produk</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>