<!-- Modal Konfirmasi Hapus Produk (Danger Theme + Alpine.js) -->
<div x-show="openDeleteModal"
     x-cloak
     @keydown.escape.window="if (openDeleteModal) closeDeleteModal()"
     @click.self="closeDeleteModal()"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="deleteProductModalTitle">

    <div x-show="openDeleteModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-md overflow-hidden p-6 sm:p-7">

        <!-- Icon Peringatan Merah Raksasa -->
        <div class="bg-red-100 text-red-600 p-4 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>

        <h2 id="deleteProductModalTitle" class="text-xl font-bold text-slate-800 text-center">
            Hapus Produk dari Katalog?
        </h2>

        <p class="text-xs sm:text-sm text-slate-500 text-center mt-2.5 leading-relaxed">
            Apakah Anda yakin ingin menghapus produk
            '<span class="font-bold text-slate-800" x-text="deleteTarget.name"></span>'
            (SKU: <span class="font-mono font-semibold text-slate-700" x-text="deleteTarget.sku"></span>)?
            Tindakan ini tidak dapat dibatalkan dan akan menghapus seluruh histori stok serta skema harga grosir terkait.
        </p>

        <form method="POST" :action="deleteTarget.actionUrl" class="mt-6 flex items-center justify-center gap-3">
            @csrf
            @method('DELETE')

            <button type="button"
                    @click="closeDeleteModal()"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs sm:text-sm font-semibold text-slate-600 transition cursor-pointer">
                Batal
            </button>

            <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold shadow-md shadow-red-500/20 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                </svg>
                <span>Ya, Hapus Produk</span>
            </button>
        </form>
    </div>
</div>
