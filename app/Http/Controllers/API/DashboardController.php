<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Shop;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get admin dashboard statistics.
     */
    public function adminStats()
    {
        $this->authorize('viewAny', User::class);

        $stats = [
            'users' => [
                'total' => User::count(),
                'admins' => User::where('role', 'admin')->count(),
                'merchants' => User::where('role', 'merchant')->count(),
                'customers' => User::where('role', 'customer')->count(),
                'new_this_month' => User::whereMonth('created_at', now()->month)->count(),
            ],
            'shops' => [
                'total' => Shop::count(),
                'active' => Shop::where('is_active', true)->count(),
                'inactive' => Shop::where('is_active', false)->count(),
                'new_this_month' => Shop::whereMonth('created_at', now()->month)->count(),
            ],
            'products' => [
                'total' => Product::count(),
                'active' => Product::where('is_active', true)->count(),
                'inactive' => Product::where('is_active', false)->count(),
                'new_this_month' => Product::whereMonth('created_at', now()->month)->count(),
                'with_discount' => Product::where('discount', '>', 0)->count(),
            ],
            'categories' => [
                'total' => Category::count(),
                'active' => Category::where('is_active', true)->count(),
            ],
            'recent_activity' => [
                'new_users' => User::latest()->limit(5)->get(),
                'new_shops' => Shop::with('user')->latest()->limit(5)->get(),
                'new_products' => Product::with(['shop', 'category'])->latest()->limit(5)->get(),
            ]
        ];

        return response()->json($stats);
    }

    /**
     * Get merchant dashboard statistics.
     */
    public function merchantStats()
    {
        $user = auth()->user();
        $this->authorize('viewAny', Shop::class);

        if (!$user->shop) {
            return response()->json([
                'message' => 'Aucune boutique trouvée pour cet utilisateur.'
            ], 404);
        }

        $shop = $user->shop;

        $stats = [
            'shop' => [
                'id' => $shop->id,
                'name' => $shop->name,
                'is_active' => $shop->is_active,
                'rating' => $shop->rating,
                'products_count' => $shop->products_count,
            ],
            'products' => [
                'total' => $shop->products()->count(),
                'active' => $shop->products()->where('is_active', true)->count(),
                'inactive' => $shop->products()->where('is_active', false)->count(),
                'new_this_month' => $shop->products()->whereMonth('created_at', now()->month)->count(),
                'with_discount' => $shop->products()->where('discount', '>', 0)->count(),
                'low_stock' => $shop->products()->where('stock', '<=', 5)->count(),
            ],
            'recent_products' => $shop->products()
                ->with(['category', 'images'])
                ->latest()
                ->limit(5)
                ->get(),
            'top_categories' => $shop->products()
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->select('categories.name', DB::raw('COUNT(products.id) as count'))
                ->groupBy('categories.id', 'categories.name')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get(),
        ];

        return response()->json($stats);
    }

    /**
     * Get customer dashboard statistics.
     */
    public function customerStats()
    {
        $user = auth()->user();

        $stats = [
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'member_since' => $user->created_at->format('Y-m-d'),
            ],
            'favorites' => [
                'shops' => 0, // TODO: Implement favorites system
                'products' => 0, // TODO: Implement favorites system
            ],
            'recent_activity' => [
                'recent_shops' => Shop::where('is_active', true)
                    ->latest()
                    ->limit(5)
                    ->get(),
                'featured_products' => Product::where('is_active', true)
                    ->where(function ($query) {
                        $query->where('is_new', true)
                              ->orWhere('is_promotion', true)
                              ->orWhere('discount', '>', 0);
                    })
                    ->with(['shop', 'category', 'images'])
                    ->latest()
                    ->limit(5)
                    ->get(),
            ]
        ];

        return response()->json($stats);
    }

    /**
     * Get analytics data for charts.
     */
    public function analytics(Request $request)
    {
        $user = auth()->user();
        $period = $request->input('period', '30'); // days

        if ($user->isAdmin()) {
            return $this->adminAnalytics($period);
        } elseif ($user->isMerchant()) {
            return $this->merchantAnalytics($period);
        }

        return response()->json(['message' => 'Accès non autorisé.'], 403);
    }

    /**
     * Admin analytics.
     */
    private function adminAnalytics($period)
    {
        $startDate = now()->subDays($period);

        $analytics = [
            'users_growth' => User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->where('created_at', '>=', $startDate)
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'shops_growth' => Shop::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->where('created_at', '>=', $startDate)
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'products_growth' => Product::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->where('created_at', '>=', $startDate)
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
        ];

        return response()->json($analytics);
    }

    /**
     * Merchant analytics.
     */
    private function merchantAnalytics($period)
    {
        $user = auth()->user();
        $shop = $user->shop;
        $startDate = now()->subDays($period);

        if (!$shop) {
            return response()->json(['message' => 'Aucune boutique trouvée.'], 404);
        }

        $analytics = [
            'products_growth' => $shop->products()
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->where('created_at', '>=', $startDate)
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'category_distribution' => $shop->products()
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->select('categories.name', DB::raw('COUNT(products.id) as count'))
                ->groupBy('categories.id', 'categories.name')
                ->get(),
        ];

        return response()->json($analytics);
    }
}
