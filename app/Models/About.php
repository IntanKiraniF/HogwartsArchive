<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'vision',
        'mission',
        'contact_info',
        'image',
        'is_active'
    ];

    protected $casts = [
        'contact_info' => 'array',
        'is_active' => 'boolean'
    ];

    /**
     * Ambil data About yang aktif
     */
    public static function getActive()
    {
        return self::where('is_active', true)->first();
    }

    /**
     * Scope untuk data aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}