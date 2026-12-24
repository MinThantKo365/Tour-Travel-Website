<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourLocation extends Model
{
    protected $fillable = [
        'tour_id',
        'location_number',
        'location_name',
    ];

    public function tour()
    {
        return $this->belongsTo(Tours::class, 'tour_id');
    }
}
