<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'movie_id',
        'cinema_id',
        'show_date',
        'show_time',
        'studio_label',
        'studio_type',
        'price',
        'vip_price',
    ];

    protected $casts = [
        'show_date' => 'date',
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function cinema()
    {
        return $this->belongsTo(Cinema::class);
    }

    public function bookedSeats()
    {
        return $this->hasMany(BookedSeat::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Helper: "13:00" dari kolom time H:i:s
    public function getShowTimeLabelAttribute(): string
    {
        return \Carbon\Carbon::parse($this->show_time)->format('H:i');
    }
}
