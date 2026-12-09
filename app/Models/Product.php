<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'sku',
        'barcode',
        'name',
        'unit',
        'stock_qty',
        'min_stock',
        'buy_price',
        'sell_price_retail',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'stock_qty' => 'integer',
            'min_stock' => 'integer',
            'buy_price' => 'decimal:2',
            'sell_price_retail' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function wholesales(): HasMany
    {
        return $this->hasMany(ProductWholesale::class)->orderBy('min_qty');
    }

    /**
     * Alias kompatibilitas untuk halaman Manajemen Produk.
     */
    public function priceTiers(): HasMany
    {
        return $this->wholesales();
    }

    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * Menghitung harga satuan, diskon grosir, dan subtotal berdasarkan qty.
     *
     * @return array{unit_price: float, retail_price: float, is_wholesale: bool, min_qty: int|null, subtotal: float, retail_subtotal: float, discount_amount: float}
     */
    public function resolvePricingForQty(int $qty): array
    {
        $retailPrice = (float) $this->sell_price_retail;
        $tiers = $this->relationLoaded('wholesales')
            ? $this->wholesales
            : $this->wholesales()->get();

        $matchedTier = $tiers
            ->filter(fn (ProductWholesale $tier): bool => $qty >= $tier->min_qty)
            ->sortByDesc('min_qty')
            ->first();

        $unitPrice = $matchedTier ? (float) $matchedTier->wholesale_price : $retailPrice;
        $retailSubtotal = $retailPrice * $qty;
        $subtotal = $unitPrice * $qty;
        $discountAmount = max(0.0, $retailSubtotal - $subtotal);

        return [
            'unit_price' => $unitPrice,
            'retail_price' => $retailPrice,
            'is_wholesale' => $matchedTier !== null && $unitPrice < $retailPrice,
            'min_qty' => $matchedTier?->min_qty,
            'subtotal' => $subtotal,
            'retail_subtotal' => $retailSubtotal,
            'discount_amount' => $discountAmount,
        ];
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, '/')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        $relativePath = ltrim($this->image, '/');
        if (str_starts_with($relativePath, 'storage/')) {
            $relativePath = substr($relativePath, strlen('storage/'));
        }

        return asset('media/'.$relativePath);
    }

    /**
     * Batas minimum stok menipis (default 10 jika kolom min_stock belum dimigrasi).
     */
    public function effectiveMinStock(): int
    {
        return max(0, (int) ($this->attributes['min_stock'] ?? 10));
    }

    /*
     * Accessor kompatibilitas untuk view produk/index.blade.php yang sudah ada.
     */
    public function getStockPcsAttribute(): int
    {
        return (int) $this->stock_qty;
    }

    public function getRetailPriceAttribute(): float
    {
        return (float) $this->sell_price_retail;
    }

    public function getCostPriceAttribute(): float
    {
        return (float) $this->buy_price;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->imageUrl();
    }

    public function getCategoryNameAttribute(): string
    {
        return $this->category?->name ?? 'Umum';
    }

    public function getCategorySlugAttribute(): string
    {
        return $this->category?->slug ?? 'umum';
    }

    public function getStockPackLabelAttribute(): string
    {
        return $this->stock_qty.' '.ucfirst((string) $this->unit);
    }
}
