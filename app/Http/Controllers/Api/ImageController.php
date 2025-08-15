<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageController extends Controller
{
    /**
     * Upload image for blogs, categories, etc.
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
            'type' => 'nullable|string|in:blog,category,subcategory'
        ]);

        try {
            $image = $request->file('image');
            $type = $request->type ?? 'blog';
            
            // Generate unique filename
            $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            // Store in appropriate directory
            $path = $image->storeAs("public/images/{$type}", $filename);
            
            // Get the public URL
            $url = Storage::url($path);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'filename' => $filename,
                    'path' => $path,
                    'url' => $url,
                    'full_url' => asset($url)
                ],
                'message' => 'Image uploaded successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete uploaded image
     */
    public function delete(Request $request): JsonResponse
    {
        $request->validate([
            'path' => 'required|string'
        ]);

        try {
            if (Storage::exists($request->path)) {
                Storage::delete($request->path);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Image deleted successfully'
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Image not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload image for CKEditor
     */
    public function uploadForEditor(Request $request): JsonResponse
    {
        $request->validate([
            'upload' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120' // 5MB for editor
        ]);

        try {
            $image = $request->file('upload');
            
            // Generate unique filename
            $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            // Store in editor directory
            $path = $image->storeAs('public/images/editor', $filename);
            
            // Get the public URL
            $url = Storage::url($path);
            $fullUrl = asset($url);
            
            // CKEditor expects this specific response format
            return response()->json([
                'uploaded' => true,
                'url' => $fullUrl
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'uploaded' => false,
                'error' => [
                    'message' => 'Failed to upload image: ' . $e->getMessage()
                ]
            ], 500);
        }
    }
}