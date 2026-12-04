<?php

namespace App\Models;

use App\Enums\Universe;
use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = [
        'email',
        'universe',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'universe' => Universe::class,
            'is_active' => 'boolean',
        ];
    }
}
