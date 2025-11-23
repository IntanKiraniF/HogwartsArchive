<?php
// app/Http/Controllers/LikeController.php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Gallery;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Gallery $gallery)
    {
        $result = Like::toggleLike($gallery->id);
        
        return response()->json([
            'success' => true,
            'liked' => $result['liked'],
            'count' => $result['count'],
            'message' => $result['liked'] ? 'Gallery liked!' : 'Like removed'
        ]);
    }

    public function count(Gallery $gallery)
    {
        return response()->json([
            'success' => true,
            'count' => $gallery->likes()->count(),
            'is_liked' => Like::isLikedByCurrentUser($gallery->id)
        ]);
    }
}