<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    /**
     * List all posts
     */
    public function index(Request $request): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('viewAny', Post::class);

        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);

        $query = Post::with('user:id,name')
                    ->latest();

        // Search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->get('user_id'));
        }

        $posts = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $posts
        ]);
    }

    /**
     * Create a new post
     */
    public function store(Request $request): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('create', Post::class);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ], [
            'title.required' => 'Title is required.',
            'title.max' => 'Title cannot exceed 255 characters.',
            'content.required' => 'Content is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => $request->user()->id,
        ]);

        $post->load('user:id,name');

        return response()->json([
            'success' => true,
            'data' => $post,
            'message' => 'Post created successfully'
        ], 201);
    }

    /**
     * Show a specific post
     */
    public function show(Post $post): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('view', $post);

        $post->load('user:id,name');
        
        return response()->json([
            'success' => true,
            'data' => $post
        ]);
    }

    /**
     * Update a post completely (PUT)
     */
    public function update(Request $request, Post $post): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('update', $post);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ], [
            'title.required' => 'Title is required.',
            'title.max' => 'Title cannot exceed 255 characters.',
            'content.required' => 'Content is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $post->update($request->only(['title', 'content']));
        $post->load('user:id,name');

        return response()->json([
            'success' => true,
            'data' => $post,
            'message' => 'Post updated successfully'
        ]);
    }

    /**
     * Partially update a post (PATCH)
     */
    public function partialUpdate(Request $request, Post $post): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('update', $post);

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
        ], [
            'title.required' => 'Title cannot be empty.',
            'title.max' => 'Title cannot exceed 255 characters.',
            'content.required' => 'Content cannot be empty.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Check that at least one field was sent
        if (!$request->hasAny(['title', 'content'])) {
            return response()->json([
                'success' => false,
                'message' => 'You must provide at least one field to update.'
            ], 422);
        }

        $updateData = [];
        
        if ($request->has('title')) {
            $updateData['title'] = $request->title;
        }
        
        if ($request->has('content')) {
            $updateData['content'] = $request->content;
        }

        if (!empty($updateData)) {
            $post->update($updateData);
        }

        $post->load('user:id,name');

        return response()->json([
            'success' => true,
            'data' => $post,
            'message' => 'Post partially updated successfully'
        ]);
    }

    /**
     * Delete a post
     */
    public function destroy(Post $post): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('delete', $post);

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully'
        ]);
    }

    /**
     * Get authenticated user's posts
     */
    public function myPosts(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);

        $posts = Post::with('user:id,name')
                    ->where('user_id', $request->user()->id)
                    ->latest()
                    ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $posts
        ]);
    }
}