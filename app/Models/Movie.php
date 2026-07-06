<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'genre',
        'duration',
        'synopsis',
        'poster',
        'status',
        'release_date',
        'rating',
        'director',
        'writer',
        'production',
        'cast',
    ];

    protected $casts = [
        'release_date' => 'date',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // Helper: URL lengkap poster
    public function getPosterUrlAttribute(): string
    {
        if (str_starts_with($this->poster, 'http')) {
            return $this->poster;
        }
        return asset('images/posters/' . $this->poster);
    }

    // Helper: durasi dalam format "X jam Y menit"
    public function getDurationLabelAttribute(): string
    {
        $minutes = (int) $this->duration;
        if ($minutes < 60) return $minutes . ' menit';
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;
        return $m > 0 ? "{$h}j {$m}m" : "{$h} jam";
    }

    // Helper: berapa hari lagi tayang
    public function getDaysUntilAttribute(): int
    {
        return max(0, now()->diffInDays($this->release_date, false));
    }
}
