<?php

namespace App\Models;

use App\Enums\Universe;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'universe',
        'name',
        'slug',
        'description',
        'icon',
        'image',
        'position',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'universe' => Universe::class,
            'position' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('position');
    }

    public function scopeForUniverse(Builder $query, Universe|string $universe): Builder
    {
        $val = $universe instanceof Universe ? $universe->value : $universe;

        return $query->where('universe', $val);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
