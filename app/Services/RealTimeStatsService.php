<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RealTimeStatsService
{
    /**
     * Get real-time statistics with caching.
     */
    public function getStats(): array
    {
        return Cache::remember('real_time_stats', 60, function () {
            return [
                'users' => $this->getUserStats(),
                'shops' => $this->getShopStats(),
                'products' => $this->getProductStats(),
                'categories' => $this->getCategoryStats(),
                'recent_activity' => $this->getRecentActivity(),
            ];
        });
    }

    /**
     * Get user statistics.
     */
    private function getUserStats(): array
    {
        return [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'merchants' => User::where('role', 'merchant')->count(),
            'customers' => User::where('role', 'customer')->count(),
            'new_today' => User::whereDate('created_at', today())->count(),
            'new_this_week' => User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'new_this_month' => User::whereMonth('created_at', now()->month)->count(),
        ];
    }

    /**
     * Get shop statistics.
     */
    private function getShopStats(): array
    {
        return [
            'total' => Shop::count(),
            'active' => Shop::where('is_active', true)->count(),
            'inactive' => Shop::where('is_active', false)->count(),
            'new_today' => Shop::whereDate('created_at', today())->count(),
            'new_this_week' => Shop::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'new_this_month' => Shop::whereMonth('created_at', now()->month)->count(),
            'top_rated' => Shop::orderBy('rating', 'desc')->limit(5)->get(['id', 'name', 'rating']),
        ];
    }

    /**
     * Get product statistics.
     */
    private function getProductStats(): array
    {
        return [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'inactive' => Product::where('is_active', false)->count(),
            'new_today' => Product::whereDate('created_at', today())->count(),
            'new_this_week' => Product::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'new_this_month' => Product::whereMonth('created_at', now()->month)->count(),
            'with_discount' => Product::where('discount', '>', 0)->count(),
            'low_stock' => Product::where('stock', '<=', 5)->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
            'featured' => Product::where('is_new', true)
                ->orWhere('is_promotion', true)
                ->orWhere('discount', '>', 0)
                ->count(),
        ];
    }

    /**
     * Get category statistics.
     */
    private function getCategoryStats(): array
    {
        return [
            'total' => Category::count(),
            'active' => Category::where('is_active', true)->count(),
            'inactive' => Category::where('is_active', false)->count(),
            'with_products' => Category::whereHas('products')->count(),
            'top_categories' => Category::withCount('products')
                ->orderBy('products_count', 'desc')
                ->limit(5)
                ->get(['id', 'name', 'products_count']),
        ];
    }

    /**
     * Get recent activity.
     */
    private function getRecentActivity(): array
    {
        $activities = collect();

        // Recent users
        $recentUsers = User::latest()->limit(3)->get(['id', 'name', 'role', 'created_at']);
        foreach ($recentUsers as $user) {
            $activities->push([
                'type' => 'user_registered',
                'message' => "Nouvel utilisateur: {$user->name}",
                'created_at' => $user->created_at,
                'data' => ['user_id' => $user->id, 'role' => $user->role],
            ]);
        }

        // Recent shops
        $recentShops = Shop::with('user')->latest()->limit(3)->get(['id', 'name', 'user_id', 'created_at']);
        foreach ($recentShops as $shop) {
            $activities->push([
                'type' => 'shop_created',
                'message' => "Nouvelle boutique: {$shop->name}",
                'created_at' => $shop->created_at,
                'data' => ['shop_id' => $shop->id, 'owner' => $shop->user->name],
            ]);
        }

        // Recent products
        $recentProducts = Product::with(['shop', 'category'])->latest()->limit(4)->get(['id', 'name', 'shop_id', 'category_id', 'created_at']);
        foreach ($recentProducts as $product) {
            $activities->push([
                'type' => 'product_created',
                'message' => "Nouveau produit: {$product->name}",
                'created_at' => $product->created_at,
                'data' => [
                    'product_id' => $product->id,
                    'shop' => $product->shop->name,
                    'category' => $product->category->name,
                ],
            ]);
        }

        return $activities->sortByDesc('created_at')->take(10)->values()->toArray();
    }

    /**
     * Get growth data for charts.
     */
    public function getGrowthData(int $days = 30): array
    {
        $cacheKey = "growth_data_{$days}";
        
        return Cache::remember($cacheKey, 300, function () use ($days) {
            $startDate = now()->subDays($days);
            
            return [
                'users' => $this->getGrowthDataForModel(User::class, $startDate),
                'shops' => $this->getGrowthDataForModel(Shop::class, $startDate),
                'products' => $this->getGrowthDataForModel(Product::class, $startDate),
            ];
        });
    }

    /**
     * Get growth data for a specific model.
     */
    private function getGrowthDataForModel(string $model, $startDate): array
    {
        return $model::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'count' => $item->count,
                ];
            })
            ->toArray();
    }

    /**
     * Get dashboard summary.
     */
    public function getDashboardSummary(): array
    {
        return Cache::remember('dashboard_summary', 60, function () {
            return [
                'stats' => $this->getStats(),
                'growth' => $this->getGrowthData(7),
                'last_updated' => now()->toISOString(),
            ];
        });
    }

    /**
     * Clear all caches.
     */
    public function clearCache(): void
    {
        Cache::forget('real_time_stats');
        Cache::forget('dashboard_summary');
        Cache::forget('growth_data_7');
        Cache::forget('growth_data_30');
    }

    /**
     * Get shop statistics for a specific shop.
     */
    public function getShopStats(int $shopId): array
    {
        $cacheKey = "shop_stats_{$shopId}";
        
        return Cache::remember($cacheKey, 300, function () use ($shopId) {
            $shop = Shop::findOrFail($shopId);
            
            return [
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
                    'out_of_stock' => $shop->products()->where('stock', 0)->count(),
                ],
                'categories' => $this->getShopCategoryStats($shopId),
            ];
        });
    }

    /**
     * Get category statistics for a shop.
     */
    private function getShopCategoryStats(int $shopId): array
    {
        return DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.shop_id', $shopId)
            ->select('categories.name', DB::raw('COUNT(products.id) as count'))
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('count', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->name,
                    'count' => $item->count,
                ];
            })
            ->toArray();
    }
}
