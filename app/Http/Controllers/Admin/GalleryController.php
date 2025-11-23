<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Comment; // FIXED: Changed from GalleryComment to Comment
use App\Models\Like;
use App\Models\Share;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with(['category', 'likes', 'comments', 'shares']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Ordering
        $query->orderBy('position', 'asc')->orderBy('created_at', 'desc');

        $galleries = $query->paginate(12);
        $categories = Category::orderBy('name')->get();
        
        // Statistics
        $stats = [
            'total'            => Gallery::count(),
            'active'           => Gallery::where('status', 'active')->count(),
            'inactive'         => Gallery::where('status', 'inactive')->count(),
            'total_likes'      => Like::count(),
            'total_comments'   => Comment::count(),
            'approved_comments'=> Comment::where('status', 'approved')->count(),
            'pending_comments' => Comment::where('status', 'pending')->count(),
            'total_shares'     => Share::count(),
        ];
        
        return view('admin.galleries.index', compact('galleries', 'categories', 'stats'));
    }

    public function create()
    {
        $posts = Post::orderBy('title')->get();
        $categories = Category::orderBy('name')->get();
        $recent_galleries = Gallery::latest()->limit(5)->get();
        
        return view('admin.galleries.create', compact('posts', 'categories', 'recent_galleries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'post_id'     => 'nullable|exists:posts,id',
            'position'    => 'nullable|integer|min:1',
            'status'      => 'nullable|in:active,inactive',
        ]);

        try {
            if ($request->hasFile('image')) {
                $image = $request->file('image');

                // Simpan langsung ke folder public/galleries dengan nama file rapi tanpa spasi
                $destinationPath = 'galleries';

                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                // hapus spasi dan karakter tidak aman, pertahankan huruf/angka/_/-
                $cleanBase = preg_replace('/\s+/', '', $originalName);
                $cleanBase = preg_replace('/[^A-Za-z0-9_\-]/', '', $cleanBase) ?: 'image';
                $extension = strtolower($image->getClientOriginalExtension());
                $filename = $cleanBase . '.' . $extension;

                // jika sudah ada file dengan nama sama, tambahkan suffix angka
                $counter = 1;
                while (file_exists(public_path($destinationPath . '/' . $filename))) {
                    $filename = $cleanBase . '_' . $counter . '.' . $extension;
                    $counter++;
                }

                $image->move(public_path($destinationPath), $filename);
                $imagePath = $destinationPath . '/' . $filename;

                $position = $request->position ?? (Gallery::max('position') + 1);

                Gallery::create([
                    'title'       => $request->title,
                    'description' => $request->description,
                    'image_path'  => $imagePath,
                    'category_id' => $request->category_id,
                    'post_id'     => $request->post_id,
                    'position'    => $position,
                    'status'      => $request->status ?? 'active',
                    'user_id'     => auth()->id()
                ]);

                return redirect()->route('admin.galleries.index')
                    ->with('success', 'Foto berhasil diunggah!');
            }

            return back()->with('error', 'File gambar tidak ditemukan.');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal mengunggah foto: ' . $e->getMessage()]);
        }
    }

    public function show(Gallery $gallery)
    {
        $gallery->load(['category', 'post', 'user', 'likes', 'comments' => function($q) {
            $q->latest()->limit(10);
        }, 'shares']);
        
        return view('admin.galleries.show', compact('gallery'));
    }

    public function edit(Gallery $gallery)
    {
        $posts = Post::orderBy('title')->get();
        $categories = Category::orderBy('name')->get();
        
        return view('admin.galleries.edit', compact('gallery', 'posts', 'categories'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'nullable|exists:categories,id',
            'post_id'     => 'nullable|exists:posts,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'position'    => 'nullable|integer|min:1',
            'status'      => 'nullable|in:active,inactive',
        ]);

        try {
            $data = $request->only(['title', 'description', 'category_id', 'post_id', 'position', 'status']);

            if ($request->hasFile('image')) {
                // Hapus gambar lama jika ada (di dalam public/*)
                $oldImage = $gallery->image_path;
                if ($oldImage) {
                    $oldFullPath = public_path($oldImage);
                    if (file_exists($oldFullPath)) {
                        @unlink($oldFullPath);
                    }
                }

                // Simpan gambar baru ke public/galleries dengan nama file rapi tanpa spasi
                $image = $request->file('image');
                $destinationPath = 'galleries';

                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $cleanBase = preg_replace('/\s+/', '', $originalName);
                $cleanBase = preg_replace('/[^A-Za-z0-9_\-]/', '', $cleanBase) ?: 'image';
                $extension = strtolower($image->getClientOriginalExtension());
                $filename = $cleanBase . '.' . $extension;

                $counter = 1;
                while (file_exists(public_path($destinationPath . '/' . $filename))) {
                    $filename = $cleanBase . '_' . $counter . '.' . $extension;
                    $counter++;
                }

                $image->move(public_path($destinationPath), $filename);
                $data['image_path'] = $destinationPath . '/' . $filename;
            }

            $gallery->update($data);

            return redirect()->route('admin.galleries.index')
                ->with('success', 'Galeri berhasil diperbarui.');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal memperbarui galeri: ' . $e->getMessage()]);
        }
    }

    public function destroy(Gallery $gallery)
    {
        try {
            // Hapus file fisik di public/* jika ada
            $imagePath = $gallery->image_path;
            if ($imagePath) {
                $fullPath = public_path($imagePath);
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }
            }

            $gallery->delete();

            return redirect()->route('admin.galleries.index')
                ->with('success', 'Galeri berhasil dihapus.');
                
        } catch (\Exception $e) {
            return redirect()->route('admin.galleries.index')
                ->with('error', 'Gagal menghapus galeri: ' . $e->getMessage());
        }
    }

    public function upload(Request $request)
    {
        $request->validate([
            'images.*'    => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'category_id' => 'nullable|exists:categories,id',
            'post_id'     => 'nullable|exists:posts,id'
        ]);

        $uploadedCount = 0;
        $errors = [];
        $nextPosition = Gallery::max('position') + 1;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                try {
                    $destinationPath = 'galleries';

                    $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                    $cleanBase = preg_replace('/\s+/', '', $originalName);
                    $cleanBase = preg_replace('/[^A-Za-z0-9_\-]/', '', $cleanBase) ?: 'image';
                    $extension = strtolower($image->getClientOriginalExtension());
                    $filename = $cleanBase . '.' . $extension;

                    $counter = 1;
                    while (file_exists(public_path($destinationPath . '/' . $filename))) {
                        $filename = $cleanBase . '_' . $counter . '.' . $extension;
                        $counter++;
                    }

                    $image->move(public_path($destinationPath), $filename);
                    $imagePath = $destinationPath . '/' . $filename;

                    Gallery::create([
                        'title'       => $request->input("titles.{$index}") ?? 'Gallery Image ' . date('Y-m-d H:i:s'),
                        'description' => $request->input("descriptions.{$index}") ?? null,
                        'image_path'  => $imagePath,
                        'category_id' => $request->category_id,
                        'post_id'     => $request->post_id,
                        'position'    => $nextPosition++,
                        'status'      => 'active',
                        'user_id'     => auth()->id()
                    ]);

                    $uploadedCount++;
                } catch (\Exception $e) {
                    $errors[] = "Foto ke-" . ($index + 1) . ": " . $e->getMessage();
                }
            }
        }

        if ($uploadedCount > 0) {
            $message = "$uploadedCount foto berhasil diunggah!";
            if (!empty($errors)) {
                $message .= " Namun ada " . count($errors) . " foto yang gagal diunggah.";
            }
            return redirect()->route('admin.galleries.index')->with('success', $message);
        }

        return redirect()->route('admin.galleries.index')
            ->with('error', 'Gagal mengunggah foto: ' . implode(', ', $errors));
    }

    public function toggleStatus(Gallery $gallery)
    {
        $gallery->update([
            'status' => $gallery->status === 'active' ? 'inactive' : 'active'
        ]);

        return response()->json([
            'success' => true,
            'status'  => $gallery->status,
            'message' => 'Status berhasil diubah ke ' . $gallery->status
        ]);
    }

    public function updatePosition(Request $request, Gallery $gallery)
    {
        $request->validate([
            'position' => 'required|integer|min:1'
        ]);

        $gallery->update(['position' => $request->position]);

        return response()->json([
            'success' => true,
            'message' => 'Posisi berhasil diperbarui'
        ]);
    }

    // ==============================
    // COMMENT MANAGEMENT (Admin)
    // ==============================
    public function comments(Request $request)
    {
        $query = Comment::with('gallery');

        // Filter status: approved / pending / rejected
        if ($request->filled('status') && in_array($request->status, ['approved', 'pending', 'rejected'])) {
            $query->where('status', $request->status);
        }

        // Search by name / email / comment
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('comment', 'like', "%{$search}%");
            });
        }

        $comments = $query->latest()->paginate(20);

        $stats = [
            'total'    => Comment::count(),
            'approved' => Comment::where('status', 'approved')->count(),
            'pending'  => Comment::where('status', 'pending')->count(),
            'rejected' => Comment::where('status', 'rejected')->count(),
            'today'    => Comment::whereDate('created_at', today())->count(),
        ];

        return view('admin.galleries.comments', compact('comments', 'stats'));
    }

    public function approveComment(Comment $comment)
    {
        $comment->update(['status' => 'approved']);

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil disetujui',
        ]);
    }

    public function deleteComment(Comment $comment)
    {
        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil dihapus',
        ]);
    }

    public function bulkApproveComments(Request $request)
    {
        $request->validate([
            'comment_ids'   => 'required|array',
            'comment_ids.*' => 'exists:comments,id',
        ]);

        Comment::whereIn('id', $request->comment_ids)
            ->update(['status' => 'approved']);

        return response()->json([
            'success' => true,
            'message' => count($request->comment_ids) . ' komentar berhasil disetujui',
        ]);
    }

    public function bulkDeleteComments(Request $request)
    {
        $request->validate([
            'comment_ids'   => 'required|array',
            'comment_ids.*' => 'exists:comments,id',
        ]);

        Comment::whereIn('id', $request->comment_ids)->delete();

        return response()->json([
            'success' => true,
            'message' => count($request->comment_ids) . ' komentar berhasil dihapus',
        ]);
    }

    // ADDED: Share analytics
    public function shareAnalytics()
    {
        $sharesByPlatform = Share::selectRaw('platform, COUNT(*) as count')
            ->groupBy('platform')
            ->orderByDesc('count')
            ->get();

        $recentShares = Share::with('gallery')
            ->latest()
            ->limit(20)
            ->get();

        $stats = [
            'total_shares' => Share::count(),
            'today_shares' => Share::whereDate('created_at', today())->count(),
            'this_week' => Share::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => Share::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
        ];

        return view('admin.galleries.share-analytics', compact('sharesByPlatform', 'recentShares', 'stats'));
    }

    // ADDED: Like analytics
    public function likeAnalytics()
    {
        $mostLikedGalleries = Gallery::withCount('likes')
            ->orderByDesc('likes_count')
            ->limit(10)
            ->get();

        $recentLikes = Like::with('gallery')
            ->latest()
            ->limit(20)
            ->get();

        $stats = [
            'total_likes' => Like::count(),
            'today_likes' => Like::whereDate('created_at', today())->count(),
            'this_week' => Like::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => Like::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
        ];

        return view('admin.galleries.like-analytics', compact('mostLikedGalleries', 'recentLikes', 'stats'));
    }
}