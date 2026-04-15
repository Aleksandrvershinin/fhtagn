<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'type',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function pickupDelivery(): HasOne
    {
        return $this->hasOne(PickupDelivery::class);
    }

    public function courierDelivery(): HasOne
    {
        return $this->hasOne(CourierDelivery::class);
    }
}

