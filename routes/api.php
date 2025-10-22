<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\ShopController;
use App\Http\Controllers\API\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// Public routes
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'environment' => app()->environment(),
        'database' => 'connected'
    ]);
});

Route::get('/test-cors', function () {
    return response()->json([
        'cors' => 'ok',
        'origin' => request()->headers->get('origin'),
        'timestamp' => now()->toISOString()
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Categories
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category:slug}', [CategoryController::class, 'show']);

// Shops
Route::get('/shops', [ShopController::class, 'index']);
Route::get('/shops/{shop:slug}', [ShopController::class, 'show']);
Route::get('/shops/{shop:slug}/reviews', [ShopController::class, 'reviews']);

// Products
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/featured', [ProductController::class, 'featured']);
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/{product:slug}', [ProductController::class, 'show']);
Route::get('/products/{product:slug}/similar', [ProductController::class, 'similar']);
Route::get('/categories/{category:slug}/products', [ProductController::class, 'getByCategory']);
Route::get('/shops/{shop:slug}/products', [ProductController::class, 'getByShop']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    
    // Categories (admin only)
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{category:slug}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category:slug}', [CategoryController::class, 'destroy']);
    
    // Shops
    Route::post('/shops', [ShopController::class, 'store']);
    Route::put('/shops/{shop:slug}', [ShopController::class, 'update']);
    Route::delete('/shops/{shop:slug}', [ShopController::class, 'destroy']);
    Route::post('/shops/{shop:slug}/reviews', [ShopController::class, 'storeReview']);
    
    // Products
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product:slug}', [ProductController::class, 'update']);
    Route::delete('/products/{product:slug}', [ProductController::class, 'destroy']);
    
    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'adminStats']);
    Route::get('/dashboard/merchant-stats', [DashboardController::class, 'merchantStats']);
    Route::get('/dashboard/customer-stats', [DashboardController::class, 'customerStats']);
    Route::get('/dashboard/analytics', [DashboardController::class, 'analytics']);
});
