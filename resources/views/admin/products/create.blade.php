<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru - WarungKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9ff; font-family: 'Inter', 'Segoe UI', sans-serif; }
        .btn-warung { background-color: #b70011; color: white; }
        .btn-warung:hover { background-color: #93000a; color: white; }
        .card-form { border-radius: 16px; border: 1px solid #e5eeff; }
        .form-control, .form-select { background-color: #f8f9ff; border-color: #d3e4fe; }
        .form-control:focus, .form-select:focus { background-color: #fff; border-color: #b70011; box-shadow: 0 0 0 0.25rem rgba(183, 0, 17, 0.15); }
    </style>
</head>
<body class="py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Card Modal / Form Tambah Produk -->
                <div class="card card-form shadow-sm bg-white p-4 p-md-5">
                    
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                        <div>
                            <h4 class="fw-bold text-dark mb-1">Tambah Produk Baru</h4>
                            <p class="text-muted small mb-0">Lengkapi informasi detail produk dan pengaturan harga grosir</p>
                        </div>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger py-2 small rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form Input -->
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Foto Produk Etalase -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Foto Produk Etalase</label>
                            <input type="file" class="form-control" name="image">
                        </div>

                        <div class="row">
                            <!-- Kode Produk (SKU / Barcode) -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-secondary">Kode Produk (SKU / Barcode) *</label>
                                <input type="text" class="form-control" name="sku" value="{{ old('sku') }}" placeholder="Contoh: BRG-001" required autofocus>
                            </div>
                            <!-- Satuan Ritel -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-secondary">Satuan Ritel *</label>
                                <select class="form-select" name="unit" required>
                                    <option value="" disabled selected>Pilih Satuan</option>
                                    <option value="Pcs" {{ old('unit') == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                    <option value="Pack" {{ old('unit') == 'Pack' ? 'selected' : '' }}>Pack</option>
                                    <option value="Kg" {{ old('unit') == 'Kg' ? 'selected' : '' }}>Kg</option>
                                    <option value="Liter" {{ old('unit') == 'Liter' ? 'selected' : '' }}>Liter</option>
                                    <option value="Dus" {{ old('unit') == 'Dus' ? 'selected' : '' }}>Dus</option>
                                </select>
                            </div>
                        </div>

                        <!-- Nama Produk Lengkap -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Nama Produk Lengkap *</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Contoh: Minyak Goreng Bimoli Spesial 2L" required>
                        </div>

                        <div class="row">
                            <!-- Stok Awal Inventaris -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-secondary">Stok Awal Inventaris</label>
                                <input type="number" class="form-control" name="stock" value="{{ old('stock', 0) }}" min="0" placeholder="0">
                            </div>
                            <!-- Batas Stok Menipis -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-secondary">Batas Stok Menipis</label>
                                <input type="number" class="form-control" name="min_stock" value="{{ old('min_stock', 10) }}" min="0" placeholder="10">
                            </div>
                        </div>

                        <div class="row">
                            <!-- Harga Beli / Modal -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-secondary">Harga Beli / Modal (Rp) *</label>
                                <input type="number" class="form-control" name="purchase_price" value="{{ old('purchase_price') }}" placeholder="Contoh: 30000" min="0" required>
                            </div>
                            <!-- Harga Jual Eceran -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-secondary">Harga Jual Eceran (Satuan Normal) *</label>
                                <input type="number" class="form-control" name="selling_price" value="{{ old('selling_price') }}" placeholder="Contoh: 38500" min="0" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Harga Grosir -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-secondary">Harga Grosir / Satuan (Rp) *</label>
                                <input type="number" class="form-control" name="wholesale_price" value="{{ old('wholesale_price') }}" placeholder="Contoh: 35000" min="0">
                            </div>
                            <!-- Minimal Qty Grosir -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-secondary">Minimal Qty Grosir *</label>
                                <input type="number" class="form-control" name="wholesale_min_qty" value="{{ old('wholesale_min_qty', 5) }}" placeholder="Contoh: 5" min="1">
                            </div>
                        </div>

                        <!-- Checkbox Tampil di POS -->
                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="is_active_pos" name="is_active_pos" value="1" checked>
                            <label class="form-check-label text-dark small fw-medium" for="is_active_pos">
                                Langsung tampilkan di kasir POS kasir
                            </label>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-light px-4 rounded-pill">Batal</a>
                            <button type="submit" class="btn btn-warung px-4 rounded-pill fw-semibold shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Produk
                            </button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>