<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Blog::with(['category', 'subcategory'])
            ->where('is_published', true);

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by subcategory
        if ($request->has('subcategory_id')) {
            $query->where('subcategory_id', $request->subcategory_id);
        }

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Featured blogs
        if ($request->has('featured')) {
            $query->where('is_featured', true);
        }

        $blogs = $query->orderBy('published_at', 'desc')
            ->paginate($request->per_page ?? 12);

        return response()->json([
            'success' => true,
            'data' => $blogs
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|string',
            'gallery' => 'nullable|array',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'author' => 'nullable|string',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'tags' => 'nullable|array',
            'published_at' => 'nullable|date'
        ]);

        $blog = Blog::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'featured_image' => $request->featured_image,
            'gallery' => $request->gallery,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'author' => $request->author ?? 'Admin',
            'is_published' => $request->is_published ?? false,
            'is_featured' => $request->is_featured ?? false,
            'tags' => $request->tags,
            'published_at' => $request->is_published ? ($request->published_at ?? now()) : null
        ]);

        return response()->json([
            'success' => true,
            'data' => $blog->load(['category', 'subcategory']),
            'message' => 'Blog created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $blog = Blog::with(['category', 'subcategory'])->find($id);
        
        if (!$blog) {
            return response()->json([
                'success' => false,
                'message' => 'Blog not found'
            ], 404);
        }

        // Increment view count
        $blog->increment('views');

        return response()->json([
            'success' => true,
            'data' => $blog
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $blog = Blog::find($id);
        
        if (!$blog) {
            return response()->json([
                'success' => false,
                'message' => 'Blog not found'
            ], 404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|string',
            'gallery' => 'nullable|array',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'author' => 'nullable|string',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'tags' => 'nullable|array',
            'published_at' => 'nullable|date'
        ]);

        $blog->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'featured_image' => $request->featured_image,
            'gallery' => $request->gallery,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'author' => $request->author ?? $blog->author,
            'is_published' => $request->is_published ?? $blog->is_published,
            'is_featured' => $request->is_featured ?? $blog->is_featured,
            'tags' => $request->tags,
            'published_at' => $request->is_published ? ($request->published_at ?? $blog->published_at ?? now()) : null
        ]);

        return response()->json([
            'success' => true,
            'data' => $blog->load(['category', 'subcategory']),
            'message' => 'Blog updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $blog = Blog::find($id);
        
        if (!$blog) {
            return response()->json([
                'success' => false,
                'message' => 'Blog not found'
            ], 404);
        }

        $blog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog deleted successfully'
        ]);
    }
}
