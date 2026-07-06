<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cinema extends Model
{
    protected $fillable = [
        'name',
        'group',
        'city',
        'address',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
