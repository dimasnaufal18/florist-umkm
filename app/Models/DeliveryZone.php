<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryZone extends Model
{
    protected $fillable = [
        'name',
        'description',
        'shipping_fee',
        'estimated_minutes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'shipping_fee' => 'integer',
            'estimated_minutes' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}