<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourImages extends Model
{
    protected $fillable = [
        'tour_id',
        'image_url',
    ];

    public function tour()
    {
        return $this->belongsTo(Tours::class, 'tour_id');
    }


}
