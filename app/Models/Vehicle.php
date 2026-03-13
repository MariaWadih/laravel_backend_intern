<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'category_id',
        'location_id',
        'make',
        'model',
        'year',
        'plate_number',
        'color',
        'daily_rate',
        'weekly_rate',
        'monthly_rate',
        'status',
        'description',
        'image_url',
    ];

    protected $casts = [
        'year' => 'integer',
        'daily_rate' => 'decimal:2',
        'weekly_rate' => 'decimal:2',
        'monthly_rate' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(VehicleCategory::class, 'category_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Get the formatted image URL.
     */
    public function getFormattedImageUrlAttribute(): string
    {
        $url = $this->image_url ?: config('app.vehicle_placeholder_url');
        
        // If it's a external URL, return as is. Otherwise, wrap in asset()
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            return $url;
        }

        return asset($url);
    }
}
