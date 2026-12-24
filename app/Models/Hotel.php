<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
protected $fillable = [
        'name',
        'address',
        'hotel_latitude',
        'hotel_longitude',
        'description',
        'phone',
        'email',
        'image'
    ];


    public function rooms() {
       return $this->hasMany(Room::class, 'hotel_id', 'id');
}

public function tour() {
    return $this->belongsTo(Tours::class, 'hotel_id');
}

}
