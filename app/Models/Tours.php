<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tours extends Model
{
    protected $fillable = [
        'guide_id',
        'driver_id',
        'hotel_id',
        'title',
        'description',
        'cover_img',
        'duration',
        'price',
        'start_time',
        'end_time',
        'available_seats',
        'type_of_tour',
    ];

    public function guide()
    {
        return $this->belongsTo(User::class, 'guide_id');
    }

      public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

       public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }
    public function locations()
    {
       return $this->hasMany(TourLocation::class, 'tour_id', 'id');
    }

    public function images()
    {
        return $this->hasMany(TourImages::class, 'tour_id', 'id');
    }

    public function bookings()
{
     return $this->hasMany(Booking::class, 'tour_id', 'id');
}
}
