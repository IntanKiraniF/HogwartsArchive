<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;

class NewsController extends Controller
{
    /**
     * Display a listing of news articles.
     */
    public function index(Request $request)
    {
        $query = News::where('status', 'published');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category)
                  ->orWhere('id', $request->category);
            });
        }

        $news = $query->latest('published_at')
                      ->paginate(9);

        $categories = Category::has('news')->get();
        
        return view('news.index', compact('news', 'categories'));
    }

    /**
     * Display the specified news article.
     * If the request is AJAX (or ajax=1), return JSON for modal.
     */
    public function show(Request $request, $id)
    {
        $news = News::where('status', 'published')
                    ->findOrFail($id);

        // If this is an AJAX / JSON request, return JSON instead of full view
        if ($request->ajax() || $request->wantsJson() || $request->query('ajax') == 1) {
            return response()->json([
                'success' => true,
                'id' => $news->id,
                'title' => $news->title,
                'content' => $news->content,
                'excerpt' => $news->excerpt ?? strip_tags(substr($news->content, 0, 200)),
                'featured_image' => $news->featured_image ? asset('storage/' . $news->featured_image) : null,
                'date' => $news->published_at ? $news->published_at->format('M d, Y') : $news->created_at->format('M d, Y'),
                'time_ago' => $news->published_at ? $news->published_at->diffForHumans() : $news->created_at->diffForHumans(),
                'category' => $news->category ? [
                    'id' => $news->category->id,
                    'name' => $news->category->name,
                    'slug' => $news->category->slug,
                ] : null,
            ]);
        }

        // Get related news from the same category for normal page view
        $relatedNews = News::where('status', 'published')
                           ->where('id', '!=', $news->id)
                           ->where('category_id', $news->category_id)
                           ->latest('published_at')
                           ->limit(3)
                           ->get();
        
        return view('news.show', compact('news', 'relatedNews'));
    }

    /**
     * Get news content via API (for modal) - BARU
     */
    public function getContent($id)
    {
        try {
            $news = News::where('status', 'published')
                        ->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'id' => $news->id,
                'title' => $news->title,
                'content' => $news->content,
                'excerpt' => $news->excerpt ?? strip_tags(substr($news->content, 0, 200)),
                'featured_image' => $news->featured_image ? asset('storage/' . $news->featured_image) : null,
                'date' => $news->published_at ? $news->published_at->format('M d, Y') : $news->created_at->format('M d, Y'),
                'time_ago' => $news->published_at ? $news->published_at->diffForHumans() : $news->created_at->diffForHumans(),
                'category' => $news->category ? [
                    'id' => $news->category->id,
                    'name' => $news->category->name,
                    'slug' => $news->category->slug
                ] : null,
                'author' => $news->author ?? 'Daily Prophet',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found'
            ], 404);
        }
    }

    /**
     * Display news by category.
     */
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $news = News::where('status', 'published')
                    ->where('category_id', $category->id)
                    ->latest('published_at')
                    ->paginate(9);
        
        $categories = Category::has('news')->get();
        
        return view('news.index', compact('news', 'categories', 'category'));
    }

    /**
     * Search news articles.
     */
    public function search(Request $request)
    {
        $search = $request->input('q', '');
        
        $news = News::where('status', 'published')
                    ->where(function($query) use ($search) {
                        $query->where('title', 'like', "%{$search}%")
                              ->orWhere('content', 'like', "%{$search}%")
                              ->orWhere('excerpt', 'like', "%{$search}%");
                    })
                    ->latest('published_at')
                    ->paginate(9);
        
        $categories = Category::has('news')->get();
        
        return view('news.index', compact('news', 'categories', 'search'));
    }

    /**
     * Get latest news (for homepage or widgets).
     */
    public function latest($limit = 5)
    {
        $news = News::where('status', 'published')
                    ->latest('published_at')
                    ->limit($limit)
                    ->get();
        
        return $news;
    }

    /**
     * Get featured news.
     */
    public function featured()
    {
        $news = News::where('status', 'published')
                    ->whereNotNull('featured_image')
                    ->latest('published_at')
                    ->limit(3)
                    ->get();
        
        return view('news.featured', compact('news'));
    }

    /**
     * Get all published news as JSON (for AJAX).
     */
    public function apiIndex(Request $request)
    {
        $query = News::where('status', 'published');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $news = $query->latest('published_at')
                      ->paginate($request->per_page ?? 9);

        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    /**
     * Increment view count (optional).
     */
    public function incrementViews($id)
    {
        $news = News::findOrFail($id);
        
        // If you have a views column in your news table
        if (Schema::hasColumn('news', 'views')) {
            $news->increment('views');
        }

        return response()->json([
            'success' => true,
            'views' => $news->views ?? 0
        ]);
    }
}