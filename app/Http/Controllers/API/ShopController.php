<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\ShopResource;
use App\Http\Resources\ShopReviewResource;
use App\Models\Shop;
use App\Models\ShopReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ShopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $shops = Shop::query()
            ->when($request->has('active'), function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->input('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10);

        return ShopResource::collection($shops);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Shop::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'banner' => ['nullable', 'image', 'max:2048'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['user_id'] = auth()->id();

        // Upload banner if provided
        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')->store('shops/banners', 'public');
        }

        // Upload avatar if provided
        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('shops/avatars', 'public');
        }

        $shop = Shop::create($validated);

        return new ShopResource($shop);
    }

    /**
     * Display the specified resource.
     */
    public function show(Shop $shop)
    {
        return new ShopResource($shop->load('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Shop $shop)
    {
        $this->authorize('update', $shop);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'banner' => ['nullable', 'image', 'max:2048'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['boolean'],
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Upload banner if provided
        if ($request->hasFile('banner')) {
            // Delete old banner
            if ($shop->banner && Storage::disk('public')->exists($shop->banner)) {
                Storage::disk('public')->delete($shop->banner);
            }
            $validated['banner'] = $request->file('banner')->store('shops/banners', 'public');
        }

        // Upload avatar if provided
        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($shop->avatar && Storage::disk('public')->exists($shop->avatar)) {
                Storage::disk('public')->delete($shop->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('shops/avatars', 'public');
        }

        $shop->update($validated);

        return new ShopResource($shop);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Shop $shop)
    {
        $this->authorize('delete', $shop);

        if ($shop->products()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer cette boutique car elle contient des produits.'
            ], 409);
        }

        // Delete shop images
        if ($shop->banner && Storage::disk('public')->exists($shop->banner)) {
            Storage::disk('public')->delete($shop->banner);
        }
        if ($shop->avatar && Storage::disk('public')->exists($shop->avatar)) {
            Storage::disk('public')->delete($shop->avatar);
        }

        $shop->delete();

        return response()->json([
            'message' => 'Boutique supprimée avec succès.'
        ]);
    }

    /**
     * Get reviews for a shop.
     */
    public function reviews(Shop $shop)
    {
        $reviews = $shop->reviews()->with('user')->latest()->paginate(10);
        
        return ShopReviewResource::collection($reviews);
    }

    /**
     * Store a new review for a shop.
     */
    public function storeReview(Request $request, Shop $shop)
    {
        // User can't review their own shop
        if (auth()->id() === $shop->user_id) {
            return response()->json([
                'message' => 'Vous ne pouvez pas évaluer votre propre boutique.'
            ], 403);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string'],
        ]);

        // Check if user already reviewed this shop
        $existingReview = ShopReview::where('shop_id', $shop->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingReview) {
            $existingReview->update($validated);
            $review = $existingReview;
        } else {
            $validated['user_id'] = auth()->id();
            $validated['shop_id'] = $shop->id;
            $review = ShopReview::create($validated);
        }

        return new ShopReviewResource($review->load('user'));
    }
}
