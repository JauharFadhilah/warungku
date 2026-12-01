<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'sku', 'barcode', 'name', 'category_slug', 'category_name',
        'thumbnail_url', 'stock_pcs', 'stock_pack_label',
        'cost_price', 'retail_price', 'unit', 'is_active',
    ];

    public function priceTiers(): HasMany
    {
        return $this->hasMany(ProductPriceTier::class)->orderBy('min_qty');
    }
}