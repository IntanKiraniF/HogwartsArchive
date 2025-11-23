<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description', 
        'image_path',
        'category_id',
        'post_id',
        'position',
        'status',
        'user_id'
    ];

    protected $casts = [
        'position' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $appends = ['like_count', 'comment_count', 'share_count'];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'post_galleries');
    }

    // New Relationships untuk interactions
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        // hanya komentar dengan status approved yang tampil di publik
        return $this->hasMany(Comment::class)
            ->where('status', 'approved')
            ->latest();
    }

    public function shares()
    {
        return $this->hasMany(Share::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position', 'asc')->orderBy('created_at', 'desc');
    }

    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeByCategory($query, $categorySlug)
    {
        return $query->whereHas('category', function($q) use ($categorySlug) {
            $q->where('slug', $categorySlug)->orWhere('name', $categorySlug);
        });
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('description', 'like', '%' . $search . '%')
              ->orWhereHas('post', function($postQuery) use ($search) {
                  $postQuery->where('title', 'like', '%' . $search . '%')
                           ->orWhere('content', 'like', '%' . $search . '%');
              })
              ->orWhereHas('category', function($catQuery) use ($search) {
                  $catQuery->where('name', 'like', '%' . $search . '%');
              });
        });
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        // Prioritas: gunakan image_path (upload di storage) terlebih dahulu,
        // lalu fallback ke kolom image (bisa URL penuh atau path di public/*).
        $primaryPath   = $this->image_path;
        $secondaryPath = $this->image;

        // Abaikan nilai legacy no-image.png agar tidak menimpa foto asli
        if ($secondaryPath && str_contains($secondaryPath, 'no-image.png')) {
            $secondaryPath = null;
        }

        $imagePath = $primaryPath ?: $secondaryPath;

        if (!$imagePath) {
            return null;
        }

        // Jika sudah URL penuh, langsung kembalikan
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            return $imagePath;
        }

        // Normalisasi path (hapus leading slash)
        $cleanPath = ltrim($imagePath, '/');

        // 1) Coba cari di storage/app/public
        if (Storage::disk('public')->exists($cleanPath)) {
            return asset('storage/' . $cleanPath);
        }

        // 2) Kalau tidak ada di storage, cek langsung di public/*
        $publicFullPath = public_path($cleanPath);
        if (file_exists($publicFullPath)) {
            return asset($cleanPath);
        }

        // Jika file fisiknya tidak ditemukan di mana pun, anggap tidak ada gambar
        return null;
    }

    public function getLikeCountAttribute()
    {
        return $this->likes()->count();
    }

    public function getCommentCountAttribute()
    {
        return $this->comments()->count();
    }

    public function getShareCountAttribute()
    {
        return $this->shares()->count();
    }

    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M d, Y');
    }

    public function getFormattedTimeAttribute()
    {
        return $this->created_at->format('H:i');
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getTruncatedTitleAttribute()
    {
        return Str::limit($this->title ?: 'Untitled', 30);
    }

    public function getTruncatedDescriptionAttribute()
    {
        return Str::limit($this->description ?: '', 100);
    }

    public function getHouseColorAttribute()
    {
        $colors = ['gryffindor', 'slytherin', 'hufflepuff', 'ravenclaw'];
        return $colors[$this->id % 4];
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status === 'active' 
            ? '<span class="badge bg-success">Active</span>' 
            : '<span class="badge bg-secondary">Inactive</span>';
    }

    // Helper methods
    public function isLikedBy($userIdentifier)
    {
        return $this->likes()->where('user_identifier', $userIdentifier)->exists();
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isInactive()
    {
        return $this->status === 'inactive';
    }

    public function hasCategory()
    {
        return !is_null($this->category_id) && $this->category()->exists();
    }

    public function hasPost()
    {
        return !is_null($this->post_id) && $this->post()->exists();
    }

    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'Uncategorized';
    }

    public function getPostTitleAttribute()
    {
        return $this->post ? $this->post->title : null;
    }

    public function getUserNameAttribute()
    {
        return $this->user ? $this->user->name : 'Unknown';
    }

    // Static methods
    public static function getNextPosition()
    {
        return static::max('position') + 1;
    }

    public static function getActiveCount()
    {
        return static::where('status', 'active')->count();
    }

    public static function getInactiveCount()
    {
        return static::where('status', 'inactive')->count();
    }

    public static function getRecentCount($days = 7)
    {
        return static::where('created_at', '>=', now()->subDays($days))->count();
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($gallery) {
            if (empty($gallery->position)) {
                $gallery->position = static::getNextPosition();
            }
            
            if (empty($gallery->status)) {
                $gallery->status = 'active';
            }

            if (empty($gallery->user_id) && auth()->check()) {
                $gallery->user_id = auth()->id();
            }

            if (empty($gallery->title)) {
                $gallery->title = 'Gallery Image ' . now()->format('Y-m-d H:i:s');
            }
        });

        static::updating(function ($gallery) {
            if (empty($gallery->title)) {
                $gallery->title = 'Gallery Image ' . $gallery->id;
            }
        });

        static::deleting(function ($gallery) {
            $imagePath = $gallery->image ?? $gallery->image_path;
            if ($imagePath && 
                !filter_var($imagePath, FILTER_VALIDATE_URL) && 
                Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
        });
    }

    // Mutators
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value ?: 'Untitled Gallery';
    }

    public function setStatusAttribute($value)
    {
        $this->attributes['status'] = in_array($value, ['active', 'inactive']) ? $value : 'active';
    }

    public function setPositionAttribute($value)
    {
        $this->attributes['position'] = max(1, (int)$value);
    }
    
}