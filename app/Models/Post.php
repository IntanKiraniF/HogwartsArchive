<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'image',
        'category_id',
        'user_id',
        'status'
    ];

    // Relationship with category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Relationship with user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Alias untuk author (digunakan di view)
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship with galleries
    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    // Get photo URL
    public function getPhotoUrlAttribute()
    {
        if ($this->image) { // Ganti dari thumbnail ke image
            return Storage::url('posts/' . $this->image); // Sesuaikan path
        }
        return asset('images/no-image.jpg');
    }

    // Get formatted date
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d F Y');
    }

    // Get short content
    public function getShortContentAttribute()
    {
        return Str::limit(strip_tags($this->content), 150);
    }
}