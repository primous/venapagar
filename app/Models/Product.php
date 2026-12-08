<?php

namespace App\Models;

use App\Enums\Universe;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'universe',
        'category_id',
        'badge_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'base_price',
        'compare_at_price',
        'price_per_kg',
        'cost_per_kwh',
        'weight_kg',
        'stock',
        'low_stock_threshold',
        'is_featured',
        'is_active',
        'rank_order',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'universe' => Universe::class,
            'base_price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'price_per_kg' => 'decimal:4',
            'cost_per_kwh' => 'decimal:4',
            'weight_kg' => 'decimal:2',
            'stock' => 'integer',
            'low_stock_threshold' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'rank_order' => 'integer',
            'position' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeForUniverse(Builder $query, Universe|string $universe): Builder
    {
        $val = $universe instanceof Universe ? $universe->value : $universe;

        return $query->where('universe', $val);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function badge(): BelongsTo
    {
        return $this->belongsTo(Badge::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(ProductOption::class)->orderBy('position');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('position');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->approved()->orderByDesc('reviewed_at')->orderByDesc('id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function stockAlerts(): HasMany
    {
        return $this->hasMany(StockAlert::class);
    }

    public function effectiveFromPrice(): float
    {
        if ($this->relationLoaded('options') && $this->options->isNotEmpty()) {
            return (float) $this->options->min('price');
        }

        return (float) $this->base_price;
    }

    public function stockStatus(): string
    {
        $available = $this->relationLoaded('options') && $this->options->isNotEmpty()
            ? (int) $this->options->sum('stock')
            : (int) $this->stock;

        if ($available <= 0) {
            return 'out_of_stock';
        }

        if ($available <= $this->low_stock_threshold) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    public function publicUrl(): string
    {
        return $this->universe === Universe::Ps5
            ? url('/ps5/p/'.$this->slug)
            : url('/p/'.$this->slug);
    }

    /**
     * A real PS5 console (or console pack) for the pack rule: PlayStation Portal
     * sits in "consolas" but needs a PS5 to work, so it does not count.
     */
    public function isPackConsole(): bool
    {
        return $this->category?->slug === 'consolas'
            && ! str_contains(strtolower($this->name), 'portal');
    }
}
