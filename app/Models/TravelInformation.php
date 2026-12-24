<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelInformation extends Model
{
    protected $fillable = [
        'title',
        'description',
        'location',
        'latitude',
        'longitude',
    ];

    public function images()
    {
        return $this->hasMany(TravelInfoImages::class, 'travel_id');
    }
}
