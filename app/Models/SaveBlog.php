<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaveBlog extends Model
{
    protected $fillable = [
        'user_id',
        'blog_id',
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
