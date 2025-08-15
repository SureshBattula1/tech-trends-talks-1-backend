<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SubcategoryController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\ImageController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Blog API Routes
Route::prefix('v1')->group(function () {
    // Public routes
    // Categories
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{category}', [CategoryController::class, 'show']);
    
    // Subcategories
    Route::get('subcategories', [SubcategoryController::class, 'index']);
    Route::get('subcategories/{subcategory}', [SubcategoryController::class, 'show']);
    
    // Blogs
    Route::get('blogs', [BlogController::class, 'index']);
    Route::get('blogs/{blog}', [BlogController::class, 'show']);
    
    // Admin routes (for creating/editing)
    Route::prefix('admin')->group(function () {
        // Categories CRUD
        Route::post('categories', [CategoryController::class, 'store']);
        Route::put('categories/{category}', [CategoryController::class, 'update']);
        Route::delete('categories/{category}', [CategoryController::class, 'destroy']);
        
        // Subcategories CRUD
        Route::post('subcategories', [SubcategoryController::class, 'store']);
        Route::put('subcategories/{subcategory}', [SubcategoryController::class, 'update']);
        Route::delete('subcategories/{subcategory}', [SubcategoryController::class, 'destroy']);
        
        // Blogs CRUD
        Route::post('blogs', [BlogController::class, 'store']);
        Route::put('blogs/{blog}', [BlogController::class, 'update']);
        Route::delete('blogs/{blog}', [BlogController::class, 'destroy']);
        
        // Image uploads
        Route::post('upload-image', [ImageController::class, 'upload']);
        Route::delete('delete-image', [ImageController::class, 'delete']);
        Route::post('upload-editor-image', [ImageController::class, 'uploadForEditor']);
    });
    
    // Additional routes for filtering
    Route::get('categories/{category}/subcategories', function ($categoryId) {
        return response()->json([
            'success' => true,
            'data' => \App\Models\Subcategory::where('category_id', $categoryId)
                ->where('is_active', true)
                ->get()
        ]);
    });
    
    Route::get('categories/{category}/blogs', function ($categoryId) {
        return response()->json([
            'success' => true,
            'data' => \App\Models\Blog::with(['category', 'subcategory'])
                ->where('category_id', $categoryId)
                ->where('is_published', true)
                ->orderBy('published_at', 'desc')
                ->get()
        ]);
    });
    
    Route::get('subcategories/{subcategory}/blogs', function ($subcategoryId) {
        return response()->json([
            'success' => true,
            'data' => \App\Models\Blog::with(['category', 'subcategory'])
                ->where('subcategory_id', $subcategoryId)
                ->where('is_published', true)
                ->orderBy('published_at', 'desc')
                ->get()
        ]);
    });
});
