<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminNewsController extends Controller
{
    /**
     * Display a listing of the news articles for admin.
     */
    public function index()
    {
        $news = News::with(['category'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        $categories = Category::all();
        
        return view('admin.news.index', compact('news', 'categories'));
    }

    /**
     * Show the form for creating a new news article.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.news.create', compact('categories'));
    }

  /**
     * Store a newly created news article in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'category_id' => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'status' => 'required|in:published,draft',
        ]);

        // Generate slug from title
        $validatedData['slug'] = Str::slug($validatedData['title']);
        
        // Make sure slug is unique
        $originalSlug = $validatedData['slug'];
        $counter = 1;
        while (News::where('slug', $validatedData['slug'])->exists()) {
            $validatedData['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Handle file upload
        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('news', $imageName, 'public');
            $validatedData['featured_image'] = $imagePath;
        }

        // Set author if available
        $validatedData['author'] = auth()->user()->name ?? 'Admin';
        
        // Auto-generate excerpt if not provided
        if (empty($validatedData['excerpt'])) {
            $validatedData['excerpt'] = Str::limit(strip_tags($validatedData['content']), 150);
        }
        
        // Set published_at if status is published
        if ($validatedData['status'] === 'published') {
            $validatedData['published_at'] = now();
        }

        News::create($validatedData);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dibuat!');
    }

    /**
     * Display the specified news article.
     */
    public function show(News $news)
    {
        return view('admin.news.show', compact('news'));
    }

    /**
     * Show the form for editing the specified news article.
     */
  public function edit($id)
{
    $news = News::findOrFail($id); // penting: findOrFail biar 404 kalau id salah
    $categories = Category::all();
    return view('admin.news.edit', compact('news', 'categories'));
}

    /**
     * Update the specified news article in storage.
     */
    public function update(Request $request, News $news)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'category_id' => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:published,draft',
        ]);

        // Update slug if title changed
        if ($news->title !== $validatedData['title']) {
            $validatedData['slug'] = Str::slug($validatedData['title']);
            
            // Make sure slug is unique (excluding current news)
            $originalSlug = $validatedData['slug'];
            $counter = 1;
            while (News::where('slug', $validatedData['slug'])->where('id', '!=', $news->id)->exists()) {
                $validatedData['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        // Handle new file upload
        if ($request->hasFile('featured_image')) {
            // Delete old image if exists
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }

            $image = $request->file('featured_image');
            $imageName = time() . '_' . Str::slug($validatedData['title']) . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('news', $imageName, 'public');
            $validatedData['featured_image'] = $imagePath;
        }

        // Set published_at if changing from draft to published
        if ($news->status === 'draft' && $validatedData['status'] === 'published') {
            $validatedData['published_at'] = now();
        }

        $news->update($validatedData);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article updated successfully!');
    }

    /**
     * Remove the specified news article from storage.
     */
    public function destroy(News $news)
    {
        // Delete associated image
        if ($news->featured_image) {
            Storage::disk('public')->delete($news->featured_image);
        }

        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article deleted successfully!');
    }

    /**
     * Toggle the status of a news article.
     */
    public function toggleStatus(News $news)
    {
        $newStatus = $news->status === 'published' ? 'draft' : 'published';
        
        $updateData = ['status' => $newStatus];
        
        if ($newStatus === 'published' && !$news->published_at) {
            $updateData['published_at'] = now();
        }
        
        $news->update($updateData);

        return redirect()
            ->route('admin.news.index')
            ->with('success', "News article {$newStatus} successfully!");
    }

    /**
     * Bulk delete news articles.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'news_ids' => 'required|array',
            'news_ids.*' => 'exists:news,id'
        ]);

        $news = News::whereIn('id', $request->news_ids)->get();

        foreach ($news as $article) {
            // Delete associated images
            if ($article->featured_image) {
                Storage::disk('public')->delete($article->featured_image);
            }
        }

        News::whereIn('id', $request->news_ids)->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', count($request->news_ids) . ' news articles deleted successfully!');
    }

    /**
     * Bulk publish news articles.
     */
    public function bulkPublish(Request $request)
    {
        $request->validate([
            'news_ids' => 'required|array',
            'news_ids.*' => 'exists:news,id'
        ]);

        News::whereIn('id', $request->news_ids)
            ->update([
                'status' => 'published',
                'published_at' => now()
            ]);

        return redirect()
            ->route('admin.news.index')
            ->with('success', count($request->news_ids) . ' news articles published successfully!');
    }

    /**
     * Bulk draft news articles.
     */
    public function bulkDraft(Request $request)
    {
        $request->validate([
            'news_ids' => 'required|array',
            'news_ids.*' => 'exists:news,id'
        ]);

        News::whereIn('id', $request->news_ids)
            ->update(['status' => 'draft']);

        return redirect()
            ->route('admin.news.index')
            ->with('success', count($request->news_ids) . ' news articles moved to draft successfully!');
    }

    /**
     * API endpoint for admin news listing.
     */
    public function apiIndex(Request $request)
    {
        $query = News::with(['category']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $news = $query->paginate($request->get('per_page', 15));

        return response()->json($news);
    }

    /**
     * API search endpoint.
     */
    public function apiSearch(Request $request)
    {
        $search = $request->get('q', '');
        
        $news = News::where('title', 'like', "%{$search}%")
            ->orWhere('content', 'like', "%{$search}%")
            ->limit(10)
            ->get(['id', 'title', 'slug']);

        return response()->json($news);
    }

    /**
     * API filter endpoint.
     */
    public function apiFilter(Request $request)
    {
        $query = News::with(['category']);

        // Apply filters
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date_from) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $news = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json($news);
    }
}