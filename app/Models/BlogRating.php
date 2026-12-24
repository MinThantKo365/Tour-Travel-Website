<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogRating extends Model
{
    protected $fillable = [
        'blog_id',
        'user_id',
        'rating_status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function blog()
    {
        return $this->belongsTo(Blogs::class, 'blog_id');
    }
}
