<!-- Modal Terpadu Tambah & Ubah Produk (Alpine.js) -->
<div x-show="openProductModal"
     x-cloak
     @keydown.escape.window="if (openProductModal) closeProductModal()"
     @click.self="closeProductModal()"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="productModalTitle">

    <div x-show="openProductModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">

        <!-- Header Modal -->
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-4 shrink-0 bg-white">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                     :class="mode === 'edit' ? 'bg-amber-50 text-amber-600' : 'bg-red-50 text-red-600'">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 id="productModalTitle" class="text-base sm:text-lg font-bold text-slate-800"
                            x-text="mode === 'edit' ? 'Ubah Data Produk & Grosir' : 'Tambah Produk Baru'"></h2>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Tersinkron POS
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5 truncate"
                       x-text="mode === 'edit' ? 'Perbarui informasi SKU, foto thumbnail, stok, dan skema harga bertingkat.' : 'Lengkapi identitas produk, foto, stok awal, dan skema harga grosir.'"></p>
                </div>
            </div>

            <button type="button"
                    @click="closeProductModal()"
                    aria-label="Tutup modal produk"
                    class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form Body (Scrollable) -->
        <form :action="mode === 'edit' ? updateActionUrl : createActionUrl"
              method="POST"
              enctype="multipart/form-data"
              @submit="isSubmitting = true"
              class="flex-1 flex flex-col overflow-hidden">
            @csrf
            <template x-if="mode === 'edit'">
                <input type="hidden" name="_method" value="PUT">
            </template>
            <input type="hidden" name="remove_photo" :value="form.remove_photo ? '1' : '0'">

            <div class="flex-1 overflow-y-auto p-6 space-y-5">

                <!-- 1. Seksi Upload Foto Produk (Drag & Drop + Preview Instan 80x80px) -->
                <div @dragover.prevent="isDragging = true"
                     @dragleave.prevent="isDragging = false"
                     @drop.prevent="handlePhotoDrop($event)"
                     :class="isDragging ? 'border-red-500 bg-red-50/40' : 'border-slate-200 bg-slate-50/70'"
                     class="rounded-2xl border-2 border-dashed p-4 transition-colors">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <!-- Preview Foto 80x80px -->
                        <div class="w-20 h-20 rounded-xl overflow-hidden bg-white border border-slate-200 shadow-2xs flex items-center justify-center shrink-0">
                            <template x-if="photoPreviewUrl">
                                <img :src="photoPreviewUrl" :alt="form.name || 'Preview Produk'" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreviewUrl">
                                <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 bg-slate-100/70">
                                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                    </svg>
                                    <span class="text-[10px] font-semibold text-slate-400 mt-0.5">80x80</span>
                                </div>
                            </template>
                        </div>

                        <div class="flex-1 min-w-0 space-y-2">
                            <div>
                                <p class="text-xs font-bold text-slate-700">Foto Thumbnail Produk</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    Seret &amp; lepas gambar ke area ini atau pilih file (JPG, PNG, WEBP, maks. 2 MB).
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <label class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-700 shadow-2xs transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                    </svg>
                                    <span x-text="photoPreviewUrl ? 'Ganti Foto' : 'Unggah / Ganti Foto'"></span>
                                    <input type="file"
                                           x-ref="photoInput"
                                           name="photo"
                                           accept="image/jpeg,image/png,image/webp"
                                           @change="handlePhotoSelect($event)"
                                           class="sr-only">
                                </label>

                                <button type="button"
                                        x-show="photoPreviewUrl"
                                        @click="removePhoto()"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200/80 text-xs font-semibold text-red-600 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79" />
                                    </svg>
                                    <span>Hapus Foto</span>
                                </button>
                            </div>

                            <p x-show="photoError" x-text="photoError" class="text-[11px] font-semibold text-red-600"></p>
                        </div>
                    </div>
                </div>

                <!-- 2. Field Form Identitas Produk -->
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="modalProductSku" class="block text-xs font-bold text-slate-700">Kode SKU <span class="text-red-500">*</span></label>
                                <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/70 px-2 py-0.5 rounded-md">
                                    Tersinkron POS
                                </span>
                            </div>
                            <input type="text"
                                   id="modalProductSku"
                                   name="sku"
                                   x-model="form.sku"
                                   required
                                   placeholder="Contoh: BRG-010"
                                   class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="modalProductBarcode" class="block text-xs font-bold text-slate-700">Barcode (EAN-13)</label>
                                <span class="text-[10px] font-medium text-slate-400">Opsional</span>
                            </div>
                            <input type="text"
                                   id="modalProductBarcode"
                                   name="barcode"
                                   x-model="form.barcode"
                                   placeholder="Contoh: 8991001129991"
                                   class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition">
                        </div>
                    </div>

                    <div>
                        <label for="modalProductName" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Produk <span class="text-red-500">*</span></label>
                        <input type="text"
                               id="modalProductName"
                               name="name"
                               x-model="form.name"
                               required
                               placeholder="Contoh: Minyak Goreng Bimoli Pouch 2L"
                               class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="modalProductCategory" class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Produk <span class="text-red-500">*</span></label>
                            <select id="modalProductCategory"
                                    name="category_id"
                                    x-model="form.category_id"
                                    required
                                    class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition cursor-pointer">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="modalProductUnit" class="block text-xs font-bold text-slate-700 mb-1.5">Satuan Ritel <span class="text-red-500">*</span></label>
                            <select id="modalProductUnit"
                                    name="unit"
                                    x-model="form.unit"
                                    required
                                    class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition cursor-pointer">
                                @foreach($unitOptions as $unitOpt)
                                    <option value="{{ $unitOpt }}">{{ ucfirst($unitOpt) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 3. Inventaris & Harga Eceran -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 pt-1">
                    <div>
                        <label for="modalProductStock" class="block text-xs font-bold text-slate-700 mb-1.5">Stok Saat Ini <span class="text-red-500">*</span></label>
                        <input type="number"
                               id="modalProductStock"
                               name="stock_qty"
                               x-model.number="form.stock_qty"
                               min="0"
                               required
                               class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 tabular-nums focus:bg-white focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition">
                    </div>

                    <div>
                        <label for="modalProductMinStock" class="block text-xs font-bold text-slate-700 mb-1.5">Min. Stok Menipis</label>
                        <input type="number"
                               id="modalProductMinStock"
                               name="min_stock"
                               x-model.number="form.min_stock"
                               min="0"
                               class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 tabular-nums focus:bg-white focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition">
                    </div>

                    <div>
                        <label for="modalProductBuyPrice" class="block text-xs font-bold text-slate-700 mb-1.5">Harga Beli (HPP)</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                            <input type="number"
                                   id="modalProductBuyPrice"
                                   name="buy_price"
                                   x-model.number="form.buy_price"
                                   min="0"
                                   step="100"
                                   placeholder="Otomatis"
                                   class="w-full pl-9 pr-3 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 tabular-nums focus:bg-white focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition">
                        </div>
                    </div>

                    <div>
                        <label for="modalProductRetailPrice" class="block text-xs font-bold text-slate-700 mb-1.5">Harga Eceran <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-xs font-bold text-red-500">Rp</span>
                            <input type="number"
                                   id="modalProductRetailPrice"
                                   name="sell_price_retail"
                                   x-model.number="form.sell_price_retail"
                                   min="0"
                                   step="100"
                                   required
                                   placeholder="0"
                                   class="w-full pl-9 pr-3 py-2.5 text-sm font-bold bg-slate-50 border border-slate-200 rounded-xl text-slate-900 tabular-nums focus:bg-white focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/15 transition">
                        </div>
                    </div>
                </div>

                <!-- 4. Skema Harga Grosir (Tiering Dinamis via Alpine.js) -->
                <div x-ref="tieringSection" class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Skema Harga Grosir (Tiering)</h3>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Harga otomatis diterapkan di Kasir POS saat jumlah beli mencapai batas minimum.
                            </p>
                        </div>
                        <button type="button"
                                @click="addTier()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-red-50 border border-slate-200 hover:border-red-200 text-xs font-bold text-red-600 shadow-2xs transition cursor-pointer self-start sm:self-auto">
                            <svg class="w-3.5 h-3.5 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Tambah Tier Grosir</span>
                        </button>
                    </div>

                    <template x-if="form.tiers.length === 0">
                        <div class="rounded-xl border border-dashed border-slate-200 bg-white py-4 px-3 text-center">
                            <p class="text-xs text-slate-400">Belum ada skema grosir. Produk akan dijual dengan harga eceran tetap.</p>
                        </div>
                    </template>

                    <div class="space-y-2.5">
                        <template x-for="(tier, idx) in form.tiers" :key="idx">
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3 flex flex-col sm:flex-row sm:items-center gap-2.5">
                                <span class="inline-flex items-center justify-center px-2 py-1 rounded-lg bg-red-50 text-red-600 text-[11px] font-extrabold shrink-0"
                                      x-text="'Tier ' + (idx + 1)"></span>

                                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400 mb-1">
                                            Min. Pembelian (<span x-text="form.unit || 'pcs'"></span>)
                                        </label>
                                        <input type="number"
                                               :name="`wholesales[${idx}][min_qty]`"
                                               x-model.number="tier.min_qty"
                                               min="2"
                                               required
                                               placeholder="Min. 5"
                                               class="w-full px-3 py-1.5 text-xs font-semibold bg-slate-50 border border-slate-200 rounded-lg text-slate-800 tabular-nums focus:bg-white focus:outline-none focus:border-red-500">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400 mb-1">
                                            Harga Grosir / <span x-text="form.unit || 'pcs'"></span>
                                        </label>
                                        <div class="relative">
                                            <span class="pointer-events-none absolute inset-y-0 left-2.5 flex items-center text-[11px] font-bold text-slate-400">Rp</span>
                                            <input type="number"
                                                   :name="`wholesales[${idx}][wholesale_price]`"
                                                   x-model.number="tier.wholesale_price"
                                                   min="0"
                                                   step="100"
                                                   required
                                                   placeholder="35000"
                                                   class="w-full pl-8 pr-2.5 py-1.5 text-xs font-bold bg-slate-50 border border-slate-200 rounded-lg text-slate-900 tabular-nums focus:bg-white focus:outline-none focus:border-red-500">
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-2 shrink-0">
                                    <span x-show="tierDiscountPct(tier) > 0"
                                          class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[11px] font-bold whitespace-nowrap"
                                          x-text="'Hemat ' + tierDiscountPct(tier) + '%'"></span>
                                    <button type="button"
                                            @click="removeTier(idx)"
                                            title="Hapus tier ini"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-end gap-2.5 shrink-0">
                <button type="button"
                        @click="closeProductModal()"
                        class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        :disabled="isSubmitting"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 disabled:opacity-60 text-white text-xs font-bold shadow-md shadow-red-500/20 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    <span x-text="isSubmitting ? 'Menyimpan...' : (mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Produk')"></span>
                </button>
            </div>
        </form>
    </div>
</div>
