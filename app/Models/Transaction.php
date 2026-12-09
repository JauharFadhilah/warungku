<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'subtotal',
        'total_discount',
        'grand_total',
        'payment_method',
        'cash_amount',
        'change_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'total_discount' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'cash_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * Membuat nomor invoice unik otomatis dengan format #TRX-YYYYMMDD-XXXX.
     */
    public static function generateInvoiceNumber(): string
    {
        $datePrefix = '#TRX-'.now()->format('Ymd').'-';

        $latestInvoice = static::query()
            ->where('invoice_number', 'like', $datePrefix.'%')
            ->orderByDesc('id')
            ->value('invoice_number');

        $nextNumber = 1;
        if ($latestInvoice && preg_match('/(\d+)$/', $latestInvoice, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $datePrefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
