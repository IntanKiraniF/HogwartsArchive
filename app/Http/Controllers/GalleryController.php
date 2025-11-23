<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Like;
use App\Models\Comment;
use App\Models\Share;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    /**
     * Get user identifier (IP + User Agent hash)
     */
    private function getUserIdentifier(Request $request)
    {
        // Jika user login, gunakan user_id
        if (auth()->check()) {
            return 'user_' . auth()->id();
        }

        // Jika guest, gunakan kombinasi IP + User Agent (hashed)
        $ip = $request->ip();
        $userAgent = $request->userAgent();
        return 'guest_' . md5($ip . $userAgent);
    }

    /**
     * Display gallery index
     */
    public function index(Request $request)
    {
        $query = Gallery::with(['category', 'likes', 'comments'])
            ->withCount(['likes', 'comments', 'shares'])
            ->active()
            ->ordered();

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category)
                    ->orWhere('id', $request->category);
            });
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'popular':
                $query->orderByDesc('likes_count');
                break;
            case 'most_commented':
                $query->orderByDesc('comments_count');
                break;
            case 'most_shared':
                $query->orderByDesc('shares_count');
                break;
            case 'oldest':
                $query->oldest();
                break;
            default:
                $query->ordered();
                break;
        }

        $galleries = $query->paginate(12);
        $categories = Category::withCount('galleries')->orderBy('name')->get();

        // Statistics
        $stats = [
            'total'          => Gallery::where('status', 'active')->count(),
            'total_likes'    => Like::count(),
            // hanya komentar approved yang dihitung
            'total_comments' => Comment::where('status', 'approved')->count(),
            'total_shares'   => Share::count(),
        ];

        return view('home.gallery', compact('galleries', 'categories', 'stats'));
    }

    /**
     * Show single gallery with details
     */
    public function show(Request $request, Gallery $gallery)
    {
        // Pastikan gallery active (kecuali admin yang akses)
        if ($gallery->status !== 'active' && !auth()->check()) {
            abort(404);
        }

        $gallery->load([
            'category',
            'post',
            'user',
            'likes',
            'comments' => function ($q) {
                $q->where('status', 'approved')->latest()->limit(20);
            },
            'shares'
        ]);

        $userIdentifier = $this->getUserIdentifier($request);
        $isLiked = $gallery->isLikedBy($userIdentifier);

        // Related galleries
        $relatedGalleries = Gallery::active()
            ->where('id', '!=', $gallery->id)
            ->where('category_id', $gallery->category_id)
            ->inRandomOrder()
            ->limit(6)
            ->get();

        return view('gallery.show', compact('gallery', 'isLiked', 'relatedGalleries'));
    }

    /**
     * Toggle like untuk gallery
     */
    public function toggleLike(Request $request, Gallery $gallery)
    {
        $userIdentifier = $this->getUserIdentifier($request);
        $userName = $request->input('user_name', 'Guest User');

        $existingLike = $gallery->likes()->where('user_identifier', $userIdentifier)->first();

        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
            $message = 'Like removed';
        } else {
            $gallery->likes()->create([
                'user_identifier' => $userIdentifier,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            $liked = true;
            $message = 'Liked!';
        }

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'isLiked' => $liked, // Alias untuk compatibility
            'like_count' => $gallery->likes()->count(),
            'likeCount' => $gallery->likes()->count(), // Alias untuk compatibility
            'message' => $message
        ]);
    }

    /**
     * Store comment
     */
    public function storeComment(Request $request, Gallery $gallery)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'nullable|email|max:100',
            'comment' => 'required|string|max:1000',
        ]);

        // Jika email tidak diisi, set ke string kosong agar tidak null (kolom NOT NULL)
        $email = $request->filled('email') ? $request->email : '';

        // Rate limiting: max 5 comments per hour per IP
        $recentComments = Comment::where('ip_address', $request->ip())
            ->where('created_at', '>', now()->subHour())
            ->count();

        if ($recentComments >= 5) {
            return response()->json([
                'success' => false,
                'message' => 'You have reached the comment limit. Please try again later.'
            ], 429);
        }

        // Komentar langsung di-approve otomatis
        $comment = $gallery->comments()->create([
            'name'       => $request->name,
            'email'      => $email,
            'comment'    => $request->comment,
            'status'     => 'approved',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $message = 'Comment submitted!';

        return response()->json([
            'success' => true,
            'message' => $message,
            'comment' => [
                'id'        => $comment->id,
                'name'      => $comment->name,
                'comment'   => $comment->comment,
                'time_ago'  => $comment->created_at->diffForHumans(),
            ],
            // hitung hanya komentar approved yang tampil di publik
            'comment_count' => $gallery->comments()->where('status', 'approved')->count(),
            'commentCount'  => $gallery->comments()->where('status', 'approved')->count(), // Alias
        ]);
    }

    /**
     * Track share
     */
    public function trackShare(Request $request, Gallery $gallery)
    {
        $request->validate([
            'platform' => 'required|string|in:facebook,twitter,whatsapp,telegram,linkedin,email,copy'
        ]);

        $userIdentifier = $this->getUserIdentifier($request);

        $gallery->shares()->create([
            'platform' => $request->platform,
            'user_identifier' => $userIdentifier,
            'shared_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Share tracked successfully!',
            'share_count' => $gallery->shares()->count(),
            'shareCount' => $gallery->shares()->count() // Alias
        ]);
    }

    /**
     * Load more comments (pagination via AJAX)
     */
    public function loadComments(Request $request, Gallery $gallery)
    {
        $page = $request->input('page', 1);
        $skip = $request->input('skip', 0);
        $perPage = 10;

        $comments = $gallery->comments()
            ->where('status', 'approved')
            ->latest()
            ->skip($skip)
            ->take($perPage)
            ->get();

        // Total approved comments for this gallery
        $totalApproved = $gallery->comments()
            ->where('status', 'approved')
            ->count();

        $hasMore = $totalApproved > ($skip + $perPage);

        return response()->json([
            'success' => true,
            'comments' => $comments->map(function ($comment) {
                return [
                    'id'           => $comment->id,
                    'name'         => $comment->name,
                    'comment'      => $comment->comment,
                    'time_ago'     => $comment->created_at->diffForHumans(),
                    'created_at'   => $comment->created_at->format('Y-m-d H:i:s'),
                    'initials'     => strtoupper(substr($comment->name, 0, 2)),
                    'avatar'       => method_exists($comment, 'getAvatarAttribute') ? $comment->avatar : null,
                    'avatar_color' => $comment->avatar_color ?? 'primary',
                ];
            }),
            // total approved comments (for UI counters)
            'count'   => $totalApproved,
            'has_more' => $hasMore,
            'hasMore' => $hasMore // Alias
        ]);
    }

    /**
     * Get gallery stats
     */
    public function getStats(Gallery $gallery)
    {
        return response()->json([
            'success' => true,
            'stats' => [
                'likes' => $gallery->like_count,
                'comments' => $gallery->comment_count,
                'shares' => $gallery->share_count
            ]
        ]);
    }

    /**
     * Download gallery image
     */
    public function download(Gallery $gallery)
    {
        // Check if gallery is active
        if ($gallery->status !== 'active' && !auth()->check()) {
            abort(404);
        }

        $imagePath = $gallery->image_path ?: $gallery->image;

        if (!$imagePath) {
            abort(404, 'Image not found');
        }

        $relativePath = ltrim($imagePath, '/');

        // Coba cari di storage/app/public terlebih dahulu
        if (Storage::disk('public')->exists($relativePath)) {
            $fullPath = Storage::disk('public')->path($relativePath);
        } else {
            // Jika tidak ada di storage, coba di public path (misal public/galleries)
            $fullPath = public_path($relativePath);
            if (!file_exists($fullPath)) {
                abort(404, 'Image not found');
            }
        }

        $extension = pathinfo($relativePath, PATHINFO_EXTENSION) ?: 'jpg';
        $fileName = ($gallery->slug ?? Str::slug($gallery->title)) . '.' . $extension;

        return response()->download($fullPath, $fileName);
    }
}