<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = BlogPost::published()->with('author:id,name,avatar');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('content', 'like', "%{$request->search}%");
            });
        }

        $posts = $query->orderBy('published_at', 'desc')->paginate(10);

        return response()->json($posts);
    }

    public function show(string $slug): JsonResponse
    {
        $post = BlogPost::published()
            ->with(['author:id,name,avatar', 'comments.user:id,name,avatar'])
            ->where('slug', $slug)
            ->firstOrFail();

        $post->increment('views');

        return response()->json($post);
    }

    public function comment(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'comment' => 'required|string|max:5000',
            'parent_id' => 'nullable|exists:blog_comments,id',
        ]);

        $post = BlogPost::findOrFail($id);

        $comment = BlogComment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
            'parent_id' => $request->parent_id,
            'status' => 'pending',
        ]);

        return response()->json($comment->load('user:id,name,avatar'), 201);
    }
}
