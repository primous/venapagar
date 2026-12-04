<?php

namespace App\Models;

use App\Enums\Universe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingRate extends Model
{
    protected $fillable = [
        'shipping_zone_id',
        'universe',
        'calculation_type',
        'min_weight_kg',
        'max_weight_kg',
        'price',
        'free_above',
    ];

    protected function casts(): array
    {
        return [
            'universe' => Universe::class,
            'min_weight_kg' => 'decimal:2',
            'max_weight_kg' => 'decimal:2',
            'price' => 'decimal:2',
            'free_above' => 'decimal:2',
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(ShippingZone::class, 'shipping_zone_id');
    }
}
