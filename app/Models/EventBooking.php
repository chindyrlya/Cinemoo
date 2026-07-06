<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class EventBooking extends Model
{
    use HasFactory;

  protected $fillable = [
    'user_id',
    'name',
    'email',
    'phone',
    'event_type',
    'event_date',
    'guest_count',
    'payment_method',
    'cinema_preference',
    'studio_duration',
    'total_price',
    'payment_proof',
    'refund_bank',
    'refund_account_name',
    'refund_account_number',
    'message',
    'status',
];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}