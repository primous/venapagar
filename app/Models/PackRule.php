<?php

namespace App\Models;

use App\Enums\Universe;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PackRule extends Model
{
    protected $fillable = [
        'name',
        'universe',
        'min_items',
        'discount_percent',
        'requires_console',
        'requires_controller',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'universe' => Universe::class,
            'min_items' => 'integer',
            'discount_percent' => 'decimal:2',
            'requires_console' => 'boolean',
            'requires_controller' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
