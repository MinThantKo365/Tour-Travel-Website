<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'admin_id',
        'customer_id',
        'booking_id',
        'subject',
        'content',
        'is_read',
    ];

    public function admin()
    {
        return $this->belongsTo('App\Models\User', 'admin_id');
    }

    public function customer()
    {
        return $this->belongsTo('App\Models\User', 'customer_id');
    }

    public function booking()
    {
        return $this->belongsTo('App\Models\Booking', 'booking_id');
    }
}
