<?php

namespace App\Models;

use App\Enums\Universe;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'universe',
        'question',
        'answer',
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
}
