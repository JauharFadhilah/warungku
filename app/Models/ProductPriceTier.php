<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPriceTier extends Model
{
    protected $fillable = ['product_id', 'min_qty', 'tier_note', 'wholesale_price'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}