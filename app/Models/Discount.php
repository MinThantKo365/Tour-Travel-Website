<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable=[
        'tour_id',
        'discount_code',
        'discount_price',
        'valid_from',
        'final_valid',
    ];

    public function tour()
    {
        return $this->belongsTo(Tours::class, 'tour_id');
    }


}
