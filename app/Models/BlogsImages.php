<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogsImages extends Model
{
    protected $fillable = [
        'blog_id',
        'blog_image_url',
    ];

    public function blog()
    {
        return $this->belongsTo(Blogs::class, 'blog_id');
    }



}
