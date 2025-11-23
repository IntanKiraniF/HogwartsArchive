<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\About;
use App\Models\News;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display homepage
     */
    public function index()
    {
        // --- Data dari dashboard ---
        $categories_count = Category::count();
        $posts_count      = Post::count();
        $galleries_count  = Gallery::count();
        $users_count      = User::count();

        $latest_posts = Post::with(['category', 'user'])
            ->latest('created_at')
            ->take(5)
            ->get();

        $latest_galleries = Gallery::latest('created_at')
            ->take(6)
            ->get();

        $categories = Category::withCount('posts')
            ->latest()
            ->get();

        // --- Latest News (menggunakan model News) ---
        $latest_news = News::with('category')
            ->where('status', 'published')
            ->latest('published_at')
            ->take(3)
            ->get();

        // --- Data kategori khusus ---
        $informasi_terkini = Post::with(['category', 'user'])
            ->whereHas('category', function($query) {
                $query->where('name', 'Informasi Terkini');
            })
            ->latest('created_at')
            ->limit(3)
            ->get();

        $gallery_sekolah = Post::with(['category', 'user'])
            ->whereHas('category', function($query) {
                $query->where('name', 'Gallery Sekolah');
            })
            ->latest('created_at')
            ->limit(6)
            ->get();

        $agenda_sekolah = Post::with(['category', 'user'])
            ->whereHas('category', function($query) {
                $query->where('name', 'Agenda Sekolah');
            })
            ->latest('created_at')
            ->limit(3)
            ->get();

        $featured_galleries = Gallery::with(['category', 'post'])
            ->where('status', 'active')
            ->orderBy('position', 'asc')
            ->latest('created_at')
            ->limit(8)
            ->get();

        $jurusan = Jurusan::latest()->take(4)->get();

        // --- Ambil data tentang kami ---
        $about = About::where('is_active', true)->latest()->first();

        return view('home.index', compact(
            'categories_count',
            'posts_count',
            'galleries_count',
            'users_count',
            'latest_posts',
            'latest_galleries',
            'categories',
            'latest_news',
            'informasi_terkini',
            'gallery_sekolah',
            'agenda_sekolah',
            'featured_galleries',
            'jurusan',
            'about'
        ));
    }

    /**
     * Display the magical gallery page
     * Route: /gallery
     */
    public function gallery(Request $request)
    {
        // ========================================
        // GET CATEGORIES WITH GALLERY COUNT
        // ========================================
        $categories = Category::whereHas('galleries', function($query) {
            $query->where('status', 'active');
        })->withCount(['galleries' => function($query) {
            $query->where('status', 'active');
        }])->orderBy('name')->get();

        // ========================================
        // QUERY GALLERIES
        // ========================================
        $query = Gallery::with(['category', 'post', 'user'])
            ->where('status', 'active');

        // Filter by category
        if ($request->has('category') && $request->category != '' && $request->category != 'all') {
            if (is_numeric($request->category)) {
                $query->where('category_id', $request->category);
            } else {
                $query->whereHas('category', function($q) use ($request) {
                    $q->where('name', $request->category)
                      ->orWhere('slug', $request->category);
                });
            }
        }

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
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

        // Order and paginate
        $galleries = $query->orderBy('position', 'asc')
                          ->latest('created_at')
                          ->paginate(12)
                          ->withQueryString(); // Keep search params in pagination

        // ========================================
        // GALLERY STATISTICS (UNTUK COUNTER)
        // ========================================
        $stats = [
            'total_galleries' => Gallery::where('status', 'active')->count(),
            'total_categories' => Category::whereHas('galleries', function($q) {
                $q->where('status', 'active');
            })->count(),
            'recent_uploads' => Gallery::where('status', 'active')
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
            'current_year' => date('Y')
        ];

        // Current filter info
        $current_category = $request->get('category', 'all');
        $search_term = $request->get('search', '');

        return view('home.gallery', compact(
            'galleries',
            'categories', 
            'current_category', 
            'search_term',
            'stats' // Pass stats ke view
        ));
    }

    /**
     * Display gallery by category
     * Route: /gallery/{category}
     */
    public function categoryGallery($categorySlug)
    {
        // Find category
        $category = Category::where('slug', $categorySlug)
                           ->orWhere('name', $categorySlug)
                           ->firstOrFail();

        // Get galleries in this category
        $galleries = Gallery::with(['category', 'post', 'user'])
            ->where('status', 'active')
            ->where('category_id', $category->id)
            ->orderBy('position', 'asc')
            ->latest('created_at')
            ->paginate(12);

        // Get all categories for filter
        $categories = Category::whereHas('galleries', function($query) {
            $query->where('status', 'active');
        })->withCount(['galleries' => function($query) {
            $query->where('status', 'active');
        }])->orderBy('name')->get();

        // Statistics
        $stats = [
            'total_galleries' => $galleries->total(),
            'total_categories' => $categories->count(),
            'recent_uploads' => Gallery::where('status', 'active')
                ->where('category_id', $category->id)
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
            'current_year' => date('Y')
        ];

        return view('home.gallery', compact(
            'galleries', 
            'category', 
            'categories',
            'stats'
        ));
    }

    /**
     * Display single gallery item (BARU!)
     * Route: /gallery/show/{gallery}
     */
    public function showGallery(Gallery $gallery)
    {
        // Check if active
        if ($gallery->status !== 'active') {
            abort(404, 'Gallery not found or inactive');
        }

        // Load relationships
        $gallery->load(['category', 'user', 'post']);

        // Get related galleries (same category)
        $relatedGalleries = Gallery::where('status', 'active')
            ->where('category_id', $gallery->category_id)
            ->where('id', '!=', $gallery->id)
            ->orderBy('position', 'asc')
            ->latest('created_at')
            ->limit(6)
            ->get();

        // Get next & previous
        $nextGallery = Gallery::where('status', 'active')
            ->where('id', '>', $gallery->id)
            ->orderBy('id', 'asc')
            ->first();

        $previousGallery = Gallery::where('status', 'active')
            ->where('id', '<', $gallery->id)
            ->orderBy('id', 'desc')
            ->first();

        return view('home.gallery-show', compact(
            'gallery',
            'relatedGalleries',
            'nextGallery',
            'previousGallery'
        ));
    }

    /**
     * Display single post
     */
    public function show(Post $post)
    {
        $post->load(['category', 'user', 'galleries']);

        $related_posts = Post::with(['category'])
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest('created_at')
            ->limit(4)
            ->get();

        return view('home.show', compact('post', 'related_posts'));
    }

    /**
     * Search functionality
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2',
        ]);

        $search = $request->q;

        $posts = Post::with(['category', 'user'])
            ->where('title', 'like', '%' . $search . '%')
            ->orWhere('content', 'like', '%' . $search . '%')
            ->latest('created_at')
            ->get();

        $galleries = Gallery::with(['category', 'post'])
            ->where('status', 'active')
            ->where(function($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
            })
            ->latest('created_at')
            ->get();

        return view('home.search-results', compact('posts', 'galleries', 'search'));
    }

    /**
     * Get gallery data for AJAX requests (API)
     */
    public function galleryData(Request $request)
    {
        $query = Gallery::with(['category', 'post', 'user'])
            ->where('status', 'active');
        
        // Filter by category
        if ($request->has('category') && $request->category != 'all') {
            if (is_numeric($request->category)) {
                $query->where('category_id', $request->category);
            } else {
                $query->whereHas('category', function($q) use ($request) {
                    $q->where('name', $request->category)
                      ->orWhere('slug', $request->category);
                });
            }
        }
        
        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereHas('category', function($catQuery) use ($search) {
                      $catQuery->where('name', 'like', '%' . $search . '%');
                  });
            });
        }
        
        // Paginate
        $galleries = $query->orderBy('position', 'asc')
                          ->latest('created_at')
                          ->paginate(12);
        
        // Return JSON for AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $galleries->items(),
                'pagination' => [
                    'current_page' => $galleries->currentPage(),
                    'last_page' => $galleries->lastPage(),
                    'total' => $galleries->total(),
                    'per_page' => $galleries->perPage(),
                ]
            ]);
        }
        
        return $galleries;
    }

    /**
     * Load more galleries (Infinite scroll/Load more button)
     */
    public function loadMoreGalleries(Request $request)
    {
        $page = $request->get('page', 1);
        $category = $request->get('category', 'all');
        
        $query = Gallery::with(['category', 'post', 'user'])
            ->where('status', 'active');
        
        if ($category != 'all') {
            $query->where('category_id', $category);
        }
        
        $galleries = $query->orderBy('position', 'asc')
                          ->latest('created_at')
                          ->paginate(12, ['*'], 'page', $page);
        
        return response()->json([
            'success' => true,
            'galleries' => $galleries->items(),
            'has_more' => $galleries->hasMorePages(),
            'current_page' => $galleries->currentPage(),
            'last_page' => $galleries->lastPage()
        ]);
    }
}