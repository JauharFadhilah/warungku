<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Halaman Kasir POS - WarungKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-[#f8f9ff] font-sans text-[#0b1c30] antialiased">

    <div class="flex h-screen overflow-hidden" x-data="posApp()">
        
        <!-- KIRI: Daftar Produk (Katalog POS) -->
        <div class="flex-1 flex flex-col h-full border-r border-gray-200">
            <!-- Header POS -->
            <div class="h-16 px-6 bg-white border-b border-gray-200 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="font-bold text-xl text-red-600">WarungKu POS</span>
                    <span class="text-xs px-2.5 py-1 rounded-full bg-green-100 text-green-800 font-semibold">Kasir Aktif</span>
                </div>
                <div class="relative w-72">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[18px]">search</span>
                    <input type="text" x-model="searchQuery" placeholder="Cari produk atau SKU..." class="w-full pl-9 pr-4 py-2 rounded-lg bg-gray-50 border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"/>
                </div>
            </div>

            <!-- Grid Produk -->
            <div class="flex-1 p-6 overflow-y-auto grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 content-start">
                @foreach($products as $product)
                <div @click="addToCart({{ json_encode($product) }})" class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 hover:border-red-500 cursor-pointer transition flex flex-col justify-between group">
                    <div>
                        <div class="w-full h-28 rounded-lg bg-gray-100 mb-3 overflow-hidden flex items-center justify-center">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                            @else
                                <span class="material-symbols-outlined text-gray-400 text-3xl">inventory_2</span>
                            @endif
                        </div>
                        <h4 class="font-bold text-sm text-gray-800 line-clamp-1">{{ $product->name }}</h4>
                        <span class="text-xs text-gray-400 font-mono">{{ $product->sku }}</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-gray-500 block">Eceran</span>
                            <span class="font-bold text-red-600 text-sm">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                        </div>
                        <span class="text-xs px-2 py-1 rounded bg-gray-100 text-gray-700 font-medium">Stok: {{ $product->stock }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- KANAN: Keranjang & Checkout -->
        <div class="w-[400px] bg-white flex flex-col h-full shadow-lg">
            <div class="h-16 px-6 border-b border-gray-200 flex items-center justify-between bg-gray-50">
                <h3 class="font-bold text-base text-gray-800">Keranjang Belanja</h3>
                <button @click="cart = []" class="text-xs text-red-600 font-semibold hover:underline">Kosongkan</button>
            </div>

            <!-- List Item Keranjang -->
            <div class="flex-1 p-4 overflow-y-auto flex flex-col gap-3">
                <template x-for="(item, index) in cart" :key="item.id">
                    <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <div class="flex flex-col flex-1 pr-2">
                            <span class="font-bold text-sm text-gray-800" x-text="item.name"></span>
                            <span class="text-xs text-red-600 font-semibold" x-text="'Rp ' + Number(item.selling_price).toLocaleString('id-ID')"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="updateQty(index, -1)" class="w-6 h-6 rounded bg-gray-200 font-bold text-xs flex items-center justify-center hover:bg-gray-300">-</button>
                            <span class="text-sm font-semibold w-6 text-center" x-text="item.qty"></span>
                            <button @click="updateQty(index, 1)" class="w-6 h-6 rounded bg-gray-200 font-bold text-xs flex items-center justify-center hover:bg-gray-300">+</button>
                        </div>
                    </div>
                </template>
                <div x-show="cart.length === 0" class="text-center py-16 text-gray-400 text-sm">
                    Belum ada produk dipilih di keranjang.
                </div>
            </div>

            <!-- Footer Total & Bayar -->
            <div class="p-6 border-t border-gray-200 bg-gray-50 flex flex-col gap-3">
                <div class="flex items-center justify-between text-base font-bold text-gray-800">
                    <span>Total Pembayaran:</span>
                    <span class="text-lg text-red-600" x-text="'Rp ' + totalAmount.toLocaleString('id-ID')"></span>
                </div>
                <button @click="checkout()" :disabled="cart.length === 0" class="w-full py-3 rounded-xl bg-red-600 text-white font-bold text-sm shadow-md hover:bg-red-700 transition disabled:opacity-50">
                    Bayar & Selesaikan Transaksi
                </button>
            </div>
        </div>

    </div>

    <script>
        function posApp() {
            return {
                searchQuery: '',
                cart: [],
                get totalAmount() {
                    return this.cart.reduce((sum, item) => sum + (item.selling_price * item.qty), 0);
                },
                addToCart(product) {
                    let existing = this.cart.find(i => i.id === product.id);
                    if (existing) {
                        if (existing.qty < product.stock) {
                            existing.qty++;
                        } else {
                            alert('Stok produk tidak mencukupi!');
                        }
                    } else {
                        if (product.stock > 0) {
                            this.cart.push({ ...product, qty: 1 });
                        } else {
                            alert('Stok produk habis!');
                        }
                    }
                },
                updateQty(index, amount) {
                    this.cart[index].qty += amount;
                    if (this.cart[index].qty <= 0) {
                        this.cart.splice(index, 1);
                    }
                },
                checkout() {
                    fetch('{{ route("admin.pos.checkout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ items: this.cart })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            location.reload();
                        } else {
                            alert(data.message);
                        }
                    });
                }
            }
        }
    </script>
</body>
</html>