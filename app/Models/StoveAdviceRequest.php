<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoveAdviceRequest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'surface_m2',
        'housing_type',
        'budget_eur',
        'notes',
        'is_handled',
    ];

    protected function casts(): array
    {
        return [
            'surface_m2' => 'integer',
            'budget_eur' => 'integer',
            'is_handled' => 'boolean',
        ];
    }
}
