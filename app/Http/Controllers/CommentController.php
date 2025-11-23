<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    public function store(Request $request, Gallery $gallery)
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:100',
            'email'   => 'nullable|email|max:100',
            'comment' => 'required|string|min:3|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $comment = Comment::create([
            'gallery_id' => $gallery->id,
            'name'       => $request->name,
            'email'      => $request->email, // boleh null
            'comment'    => strip_tags($request->comment),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status'     => 'pending', // masuk dashboard untuk approval
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment submitted! Waiting for approval.',
            'comment' => [
                'id' => $comment->id,
                'name' => $comment->name,
                'comment' => $comment->comment,
                'time_ago' => $comment->time_ago,
                'status' => $comment->status
            ]
        ]);
    }

    public function index(Gallery $gallery)
    {
        $comments = $gallery->approvedComments()
                           ->latest()
                           ->get()
                           ->map(function($comment) {
                               return [
                                   'id' => $comment->id,
                                   'name' => $comment->name,
                                   'comment' => $comment->comment,
                                   'avatar' => $comment->avatar,
                                   'time_ago' => $comment->time_ago,
                                   'created_at' => $comment->created_at->format('M d, Y H:i')
                               ];
                           });

        return response()->json([
            'success' => true,
            'comments' => $comments,
            'count' => $comments->count()
        ]);
    }

    public function destroy(Comment $comment)
    {
        // Only allow delete from same IP
        if ($comment->ip_address !== request()->ip()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted'
        ]);
    }
}