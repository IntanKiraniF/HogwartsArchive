<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Share extends Model
{
    use HasFactory;

    protected $fillable = [
        'gallery_id',
        'user_identifier',
        'platform',
        'shared_at',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'shared_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationship
    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    // Scopes
    public function scopeByPlatform($query, $platform)
    {
        return $query->where('platform', $platform);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('shared_at', '>=', now()->subDays($days));
    }

    public function scopeByGallery($query, $galleryId)
    {
        return $query->where('gallery_id', $galleryId);
    }

    // Accessors
    public function getPlatformIconAttribute()
    {
        $icons = [
            'facebook' => 'fab fa-facebook',
            'twitter' => 'fab fa-twitter',
            'whatsapp' => 'fab fa-whatsapp',
            'telegram' => 'fab fa-telegram',
            'linkedin' => 'fab fa-linkedin',
            'email' => 'fas fa-envelope',
            'copy' => 'fas fa-copy',
        ];

        return $icons[$this->platform] ?? 'fas fa-share-alt';
    }

    public function getPlatformColorAttribute()
    {
        $colors = [
            'facebook' => '#1877f2',
            'twitter' => '#1da1f2',
            'whatsapp' => '#25d366',
            'telegram' => '#0088cc',
            'linkedin' => '#0077b5',
            'email' => '#ea4335',
            'copy' => '#6c757d',
        ];

        return $colors[$this->platform] ?? '#6c757d';
    }

    public function getTimeAgoAttribute()
    {
        return $this->shared_at ? $this->shared_at->diffForHumans() : $this->created_at->diffForHumans();
    }

    // Static methods
    public static function trackShare($galleryId, $platform, $userIdentifier = null)
    {
        return static::create([
            'gallery_id' => $galleryId,
            'platform' => $platform,
            'user_identifier' => $userIdentifier ?? request()->ip() . '|' . request()->userAgent(),
            'shared_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    }

    public static function getPopularPlatforms($limit = 5)
    {
        return static::selectRaw('platform, COUNT(*) as count')
            ->groupBy('platform')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();
    }

    public static function getTodayCount()
    {
        return static::whereDate('shared_at', today())->count();
    }

    public static function getThisWeekCount()
    {
        return static::whereBetween('shared_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
    }

    public static function getThisMonthCount()
    {
        return static::whereMonth('shared_at', now()->month)
            ->whereYear('shared_at', now()->year)
            ->count();
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($share) {
            if (empty($share->shared_at)) {
                $share->shared_at = now();
            }

            if (empty($share->ip_address)) {
                $share->ip_address = request()->ip();
            }

            if (empty($share->user_agent)) {
                $share->user_agent = request()->userAgent();
            }
        });
    }
}