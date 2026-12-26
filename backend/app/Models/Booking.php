<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'destination_id',
        'booking_code',
        'visit_date',
        'quantity',
        'ticket_price',
        'total_price',
        'status',
        'snap_token',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'quantity' => 'integer',
            'ticket_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function vehicleRental(): HasOne
    {
        return $this->hasOne(
            VehicleRental::class,
            'ticket_booking_id'
        );
    }
}
