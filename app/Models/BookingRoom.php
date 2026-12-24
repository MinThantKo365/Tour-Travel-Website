<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingRoom extends Model
{
    protected $fillable = [
        'booking_id',
        'room_id',
        'total_room'
    ];


    public function booking(){
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
