<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsFormEvent extends Model
{
    protected $table = 'analytics_form_events';

    public $timestamps = false;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}
