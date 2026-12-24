<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'tour_id',
        'vehicle_number',
        'capacity',
        'vehicle_type',
        'vehicle_image'
    ];

    public function tour()
    {
        return $this->belongsTo(Tours::class, 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'vehicle_id');
    }
}
