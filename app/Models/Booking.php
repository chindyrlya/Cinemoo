<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'invoice_number',
        'schedule_id',
        'seats',
        'ticket_count',
        'total_price',
        'payment_method',
        'status',
        'ticket_code',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function bookedSeats()
    {
        return $this->hasMany(BookedSeat::class);
    }

    // Helper: "E10,E11" -> ["E10", "E11"]
    public function getSeatListAttribute(): array
    {
        return explode(',', $this->seats);
    }

    // Helper: format "Rp90.000"
    public function getTotalPriceLabelAttribute(): string
    {
        return 'Rp' . number_format($this->total_price, 0, ',', '.');
    }
}
