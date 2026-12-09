<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductWholesale extends Model
{
    protected $table = 'product_wholesales';

    protected $fillable = [
        'product_id',
        'min_qty',
        'wholesale_price',
    ];

    protected function casts(): array
    {
        return [
            'min_qty' => 'integer',
            'wholesale_price' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
