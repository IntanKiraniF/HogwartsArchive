<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // PERBAIKAN: Gunakan 'name' dan 'slug' bukan 'nama_kategori'
    protected $fillable = [
        'name',
        'slug'
    ];

    // Relationship with posts
    public function posts()
    {
        return $this->hasMany(Post::class, 'category_id');
    }

    public function news()
{
    return $this->hasMany(News::class);
}

    // Relationship with galleries
    public function galleries()
    {
        return $this->hasMany(Gallery::class, 'category_id');
    }

    // Get active posts count
    public function getActivePostsCountAttribute()
    {
        return $this->posts()->count();
    }

    // Get active galleries count
    public function getActiveGalleriesCountAttribute()
    {
        return $this->galleries()->where('status', 'active')->count();
    }

    // Helper method untuk mendapatkan total galleries
    public function getTotalGalleriesAttribute()
    {
        return $this->galleries()->count();
    }

    // Method untuk cek apakah category punya galleries aktif
    public function hasActiveGalleries()
    {
        return $this->galleries()->where('status', 'active')->exists();
    }
}