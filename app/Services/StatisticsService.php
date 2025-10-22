<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatisticsService
{
    /**
     * Get general statistics.
     */
    public function getGeneralStats(): array
    {
        return [
            'users' => [
                'total' => User::count(),
                'admins' => User::where('role', 'admin')->count(),
                'merchants' => User::where('role', 'merchant')->count(),
                'customers' => User::where('role', 'customer')->count(),
                'new_this_month' => User::whereMonth('created_at', now()->month)->count(),
                'new_this_week' => User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            ],
            'shops' => [
                'total' => Shop::count(),
                'active' => Shop::where('is_active', true)->count(),
                'inactive' => Shop::where('is_active', false)->count(),
                'new_this_month' => Shop::whereMonth('created_at', now()->month)->count(),
                'new_this_week' => Shop::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            ],
            'products' => [
                'total' => Product::count(),
                'active' => Product::where('is_active', true)->count(),
                'inactive' => Product::where('is_active', false)->count(),
                'new_this_month' => Product::whereMonth('created_at', now()->month)->count(),
                'new_this_week' => Product::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'with_discount' => Product::where('discount', '>', 0)->count(),
                'low_stock' => Product::where('stock', '<=', 5)->count(),
            ],
            'categories' => [
                'total' => Category::count(),
                'active' => Category::where('is_active', true)->count(),
                'inactive' => Category::where('is_active', false)->count(),
            ],
        ];
    }

    /**
     * Get growth statistics for a period.
     */
    public function getGrowthStats(int $days = 30): array
    {
        $startDate = now()->subDays($days);
        
        return [
            'users_growth' => $this->getGrowthData(User::class, $startDate),
            'shops_growth' => $this->getGrowthData(Shop::class, $startDate),
            'products_growth' => $this->getGrowthData(Product::class, $startDate),
        ];
    }

    /**
     * Get shop statistics for a specific shop.
     */
    public function getShopStats(int $shopId): array
    {
        $shop = Shop::findOrFail($shopId);
        
        return [
            'shop' => [
                'id' => $shop->id,
                'name' => $shop->name,
                'is_active' => $shop->is_active,
                'rating' => $shop->rating,
                'products_count' => $shop->products_count,
                'created_at' => $shop->created_at,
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
            'recent_products' => $shop->products()
                ->with(['category', 'images'])
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Get category statistics.
     */
    public function getCategoryStats(): array
    {
        return Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'products_count' => $category->products_count,
                    'is_active' => $category->is_active,
                ];
            });
    }

    /**
     * Get top performing shops.
     */
    public function getTopShops(int $limit = 10): array
    {
        return Shop::withCount('products')
            ->with('user')
            ->orderBy('products_count', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($shop) {
                return [
                    'id' => $shop->id,
                    'name' => $shop->name,
                    'owner' => $shop->user->name,
                    'products_count' => $shop->products_count,
                    'rating' => $shop->rating,
                    'is_active' => $shop->is_active,
                ];
            });
    }

    /**
     * Get recent activity.
     */
    public function getRecentActivity(int $limit = 10): array
    {
        $activities = collect();
        
        // Recent users
        $recentUsers = User::latest()->limit(3)->get()->map(function ($user) {
            return [
                'type' => 'user_registered',
                'message' => "Nouvel utilisateur: {$user->name}",
                'created_at' => $user->created_at,
                'data' => ['user_id' => $user->id, 'role' => $user->role],
            ];
        });
        
        // Recent shops
        $recentShops = Shop::with('user')->latest()->limit(3)->get()->map(function ($shop) {
            return [
                'type' => 'shop_created',
                'message' => "Nouvelle boutique: {$shop->name}",
                'created_at' => $shop->created_at,
                'data' => ['shop_id' => $shop->id, 'owner' => $shop->user->name],
            ];
        });
        
        // Recent products
        $recentProducts = Product::with(['shop', 'category'])->latest()->limit(4)->get()->map(function ($product) {
            return [
                'type' => 'product_created',
                'message' => "Nouveau produit: {$product->name}",
                'created_at' => $product->created_at,
                'data' => [
                    'product_id' => $product->id,
                    'shop' => $product->shop->name,
                    'category' => $product->category->name,
                ],
            ];
        });
        
        $activities = $activities
            ->merge($recentUsers)
            ->merge($recentShops)
            ->merge($recentProducts)
            ->sortByDesc('created_at')
            ->take($limit);
        
        return $activities->values()->toArray();
    }

    /**
     * Get growth data for a model.
     */
    private function getGrowthData(string $model, Carbon $startDate): array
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
            });
    }

    /**
     * Get shop category statistics.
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
            });
    }

    /**
     * Get dashboard summary.
     */
    public function getDashboardSummary(): array
    {
        $stats = $this->getGeneralStats();
        $growth = $this->getGrowthStats(7); // Last 7 days
        $recentActivity = $this->getRecentActivity(5);
        
        return [
            'summary' => $stats,
            'growth' => $growth,
            'recent_activity' => $recentActivity,
            'last_updated' => now()->toISOString(),
        ];
    }
}
