<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class InsurancePlan extends Model
{
    protected $fillable = ['name', 'coverage_details', 'price_per_day'];

    protected $casts = [
        'price_per_day' => 'decimal:2',
    ];

    public function reservations(): BelongsToMany
    {
        return $this->belongsToMany(Reservation::class, 'reservation_insurance')
            ->withPivot(['price_applied'])
            ->withTimestamps();
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
}
