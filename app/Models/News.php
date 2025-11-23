<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'category_id',
        'author',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'author', 'name');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeLatest($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    public function scopeByCategory($query, $categorySlug)
    {
        return $query->whereHas('category', function($q) use ($categorySlug) {
            $q->where('slug', $categorySlug);
        });
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('content', 'like', '%' . $search . '%')
              ->orWhere('excerpt', 'like', '%' . $search . '%');
        });
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        if ($this->featured_image) {
            if (filter_var($this->featured_image, FILTER_VALIDATE_URL)) {
                return $this->featured_image;
            }
            if (Storage::disk('public')->exists($this->featured_image)) {
                return Storage::disk('public')->url($this->featured_image);
            }
        }
        return asset('images/news-placeholder.jpg');
    }

    public function getImageAttribute()
    {
        return $this->getImageUrlAttribute();
    }

    public function getFormattedDateAttribute()
    {
        return $this->published_at ? $this->published_at->format('M d, Y') : $this->created_at->format('M d, Y');
    }

    public function getReadingTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = ceil($wordCount / 200); // Average reading speed
        return $minutes . ' min read';
    }

    public function getExcerptTextAttribute()
    {
        if ($this->excerpt) {
            return $this->excerpt;
        }
        return Str::limit(strip_tags($this->content), 150);
    }

    public function getTruncatedTitleAttribute()
    {
        return Str::limit($this->title, 50);
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status === 'published' 
            ? '<span class="badge bg-success">Published</span>' 
            : '<span class="badge bg-warning">Draft</span>';
    }

    // Mutators
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        if (empty($this->attributes['slug'])) {
            $this->attributes['slug'] = Str::slug($value);
        }
    }

    public function setContentAttribute($value)
    {
        $this->attributes['content'] = $value;
        
        // Auto-generate excerpt if not set
        if (empty($this->attributes['excerpt'])) {
            $this->attributes['excerpt'] = Str::limit(strip_tags($value), 150);
        }
    }

    // Helper methods
    public function isPublished()
    {
        return $this->status === 'published';
    }

    public function isDraft()
    {
        return $this->status === 'draft';
    }

    public function hasImage()
    {
        return !empty($this->featured_image) && Storage::disk('public')->exists($this->featured_image);
    }

    public function hasCategory()
    {
        return !is_null($this->category_id) && $this->category()->exists();
    }

    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'Uncategorized';
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug on creating
        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title);
                
                // Ensure unique slug
                $originalSlug = $news->slug;
                $counter = 1;
                while (static::where('slug', $news->slug)->exists()) {
                    $news->slug = $originalSlug . '-' . $counter;
                    $counter++;
                }
            }

            // Auto-generate excerpt if empty
            if (empty($news->excerpt) && !empty($news->content)) {
                $news->excerpt = Str::limit(strip_tags($news->content), 150);
            }

            // Set published_at for published news
            if ($news->status === 'published' && empty($news->published_at)) {
                $news->published_at = now();
            }
        });

        // Delete image file when model deleted
        static::deleting(function ($news) {
            if ($news->featured_image && 
                !filter_var($news->featured_image, FILTER_VALIDATE_URL) && 
                Storage::disk('public')->exists($news->featured_image)) {
                Storage::disk('public')->delete($news->featured_image);
            }
        });
    }
}