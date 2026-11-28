<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'court_id',
        'customer_name',
        'phone',
        'booking_date',
        'start_time',
        'end_time',
        'total_price',
        'status',
        'paid',
        'paid_at',
        'note'
    ];

    protected $casts = [
        'paid' => 'boolean',
        'paid_at' => 'datetime',
        'total_price' => 'integer'
    ];

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }
}
