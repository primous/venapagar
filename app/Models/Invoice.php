<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'uuid',
        'invoice_number',
        'order_id',
        'subtotal_net',
        'vat_rate',
        'vat_amount',
        'total',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal_net' => 'decimal:2',
            'vat_rate' => 'decimal:2',
            'vat_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'issued_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
