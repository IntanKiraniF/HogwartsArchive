<?php

namespace App\Http\Controllers;

use App\Models\Share;
use App\Models\Gallery;
use Illuminate\Http\Request;

class ShareController extends Controller
{
    public function record(Request $request, Gallery $gallery)
    {
        $request->validate([
            'platform' => 'required|in:facebook,twitter,whatsapp,copy'
        ]);

        Share::recordShare($gallery->id, $request->platform);

        return response()->json([
            'success' => true,
            'message' => 'Share recorded',
            'count' => Share::getShareCount($gallery->id)
        ]);
    }

    public function count(Gallery $gallery)
    {
        return response()->json([
            'success' => true,
            'total' => Share::getShareCount($gallery->id),
            'by_platform' => Share::getSharesByPlatform($gallery->id)
        ]);
    }
}

// app/Http/Controllers/Admin/CommentController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        $query = Comment::with('gallery');

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('comment', 'like', "%{$search}%");
            });
        }

        $comments = $query->latest()->paginate(20);
        $pending_count = Comment::pending()->count();

        return view('admin.comments.index', compact('comments', 'pending_count'));
    }

    public function approve(Comment $comment)
    {
        $comment->update(['status' => 'approved']);

        return response()->json([
            'success' => true,
            'message' => 'Comment approved'
        ]);
    }

    public function reject(Comment $comment)
    {
        $comment->update(['status' => 'rejected']);

        return response()->json([
            'success' => true,
            'message' => 'Comment rejected'
        ]);
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'comment_ids' => 'required|array',
            'action' => 'required|in:approve,reject,delete'
        ]);

        $comments = Comment::whereIn('id', $request->comment_ids);

        switch($request->action) {
            case 'approve':
                $comments->update(['status' => 'approved']);
                $message = 'Comments approved';
                break;
            case 'reject':
                $comments->update(['status' => 'rejected']);
                $message = 'Comments rejected';
                break;
            case 'delete':
                $comments->delete();
                $message = 'Comments deleted';
                break;
        }

        return redirect()->back()->with('success', $message);
    }
}