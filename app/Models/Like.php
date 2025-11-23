<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;

    protected $fillable = [
        'gallery_id',
        'user_identifier',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationship
    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    // Scopes
    public function scopeByGallery($query, $galleryId)
    {
        return $query->where('gallery_id', $galleryId);
    }

    public function scopeByUser($query, $userIdentifier)
    {
        return $query->where('user_identifier', $userIdentifier);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    // Accessors
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getIsGuestAttribute()
    {
        return str_starts_with($this->user_identifier, 'guest_');
    }

    public function getIsAuthenticatedAttribute()
    {
        return str_starts_with($this->user_identifier, 'user_');
    }

    // Static methods
    public static function getTodayCount()
    {
        return static::whereDate('created_at', today())->count();
    }

    public static function getThisWeekCount()
    {
        return static::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
    }

    public static function getThisMonthCount()
    {
        return static::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
    }

    public static function getMostLikedGalleries($limit = 10)
    {
        return static::selectRaw('gallery_id, COUNT(*) as likes_count')
            ->groupBy('gallery_id')
            ->orderByDesc('likes_count')
            ->limit($limit)
            ->with('gallery')
            ->get();
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($like) {
            if (empty($like->ip_address)) {
                $like->ip_address = request()->ip();
            }

            if (empty($like->user_agent)) {
                $like->user_agent = request()->userAgent();
            }
        });
    }
}