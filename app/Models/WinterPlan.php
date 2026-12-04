<?php

namespace App\Models;

use App\Enums\SubscriptionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WinterPlan extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'name',
        'email',
        'phone',
        'quantity',
        'delivery_months',
        'status',
        'notes',
        'last_reminded_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'delivery_months' => 'array',
            'status' => SubscriptionStatus::class,
            'last_reminded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
