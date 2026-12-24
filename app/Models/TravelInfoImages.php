<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelInfoImages extends Model
{
    protected $fillable = [
        'travel_id',
        'image_path',
        // 'caption',
    ];

    public function travelInformation()
    {
        return $this->belongsTo(TravelInformation::class, 'travel_id');
    }
}
