<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blogs extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'blog_ratings',
        'active_status',
    ];

    public function images()
    {
        return $this->hasMany(BlogsImages::class, 'blog_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ratings()
    {
        return $this->hasMany(BlogRating::class, 'blog_id');
    }

    public function comments()
{
    return $this->hasMany(BlogComment::class, 'blog_id');
}
}
