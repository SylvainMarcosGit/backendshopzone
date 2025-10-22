<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::query()
            ->with(['category', 'shop', 'images'])
            ->when($request->input('shop_id'), function ($query, $shopId) {
                $query->where('shop_id', $shopId);
            })
            ->when($request->input('category_id'), function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($request->has('active'), function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->has('new'), function ($query) {
                $query->where('is_new', true);
            })
            ->when($request->has('promotion'), function ($query) {
                $query->where('is_promotion', true);
            })
            ->when($request->input('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($request->input('min_price'), function ($query, $minPrice) {
                $query->where('price', '>=', $minPrice);
            })
            ->when($request->input('max_price'), function ($query, $maxPrice) {
                $query->where('price', '<=', $maxPrice);
            })
            ->when($request->input('sort'), function ($query, $sort) {
                match ($sort) {
                    'price_asc' => $query->orderBy('price', 'asc'),
                    'price_desc' => $query->orderBy('price', 'desc'),
                    'newest' => $query->orderBy('created_at', 'desc'),
                    'oldest' => $query->orderBy('created_at', 'asc'),
                    default => $query->orderBy('name', 'asc'),
                };
            }, function ($query) {
                $query->orderBy('created_at', 'desc');
            })
            ->paginate(12);

        return ProductResource::collection($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'integer', 'min:0', 'max:99'],
            'category_id' => ['required', 'exists:categories,id'],
            'shop_id' => ['required', 'exists:shops,id'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'is_new' => ['boolean'],
            'is_promotion' => ['boolean'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'max:2048'],
            'specifications' => ['array'],
            'specifications.*.name' => ['required', 'string', 'max:255'],
            'specifications.*.value' => ['required', 'string', 'max:255'],
        ]);

        // Ensure the shop belongs to the authenticated user (for merchants)
        if (auth()->user()->isMerchant()) {
            $shop = auth()->user()->shop;
            if (!$shop || $shop->id != $validated['shop_id']) {
                return response()->json([
                    'message' => 'Vous ne pouvez ajouter des produits qu\'à votre propre boutique.'
                ], 403);
            }
        }

        $validated['slug'] = Str::slug($validated['name']);

        DB::beginTransaction();

        try {
            // Create product
            $product = Product::create($validated);

            // Upload and store images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $path,
                        'is_primary' => $index === 0,
                        'order' => $index + 1,
                    ]);
                }
            }

            // Store specifications
            if (isset($validated['specifications'])) {
                foreach ($validated['specifications'] as $spec) {
                    ProductSpecification::create([
                        'product_id' => $product->id,
                        'name' => $spec['name'],
                        'value' => $spec['value'],
                    ]);
                }
            }

            DB::commit();

            return new ProductResource($product->load(['category', 'shop', 'images', 'specifications']));
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Une erreur est survenue lors de la création du produit.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return new ProductResource($product->load(['category', 'shop', 'images', 'specifications']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'integer', 'min:0', 'max:99'],
            'category_id' => ['sometimes', 'required', 'exists:categories,id'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'is_new' => ['boolean'],
            'is_promotion' => ['boolean'],
            'images' => ['array'],
            'images.*' => ['image', 'max:2048'],
            'specifications' => ['array'],
            'specifications.*.id' => ['sometimes', 'integer', 'exists:product_specifications,id'],
            'specifications.*.name' => ['required', 'string', 'max:255'],
            'specifications.*.value' => ['required', 'string', 'max:255'],
            'removed_images' => ['array'],
            'removed_images.*' => ['integer', 'exists:product_images,id'],
            'removed_specifications' => ['array'],
            'removed_specifications.*' => ['integer', 'exists:product_specifications,id'],
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        DB::beginTransaction();

        try {
            // Update product
            $product->update($validated);

            // Handle removed images
            if (isset($validated['removed_images'])) {
                $imagesToDelete = ProductImage::whereIn('id', $validated['removed_images'])
                    ->where('product_id', $product->id)
                    ->get();

                foreach ($imagesToDelete as $image) {
                    if (Storage::disk('public')->exists($image->image)) {
                        Storage::disk('public')->delete($image->image);
                    }
                    $image->delete();
                }
            }

            // Upload and store new images
            if ($request->hasFile('images')) {
                $lastOrder = $product->images()->max('order') ?? 0;
                
                foreach ($request->file('images') as $image) {
                    $path = $image->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $path,
                        'is_primary' => $lastOrder === 0,
                        'order' => ++$lastOrder,
                    ]);
                }
            }

            // Handle removed specifications
            if (isset($validated['removed_specifications'])) {
                ProductSpecification::whereIn('id', $validated['removed_specifications'])
                    ->where('product_id', $product->id)
                    ->delete();
            }

            // Update or create specifications
            if (isset($validated['specifications'])) {
                foreach ($validated['specifications'] as $spec) {
                    if (isset($spec['id'])) {
                        ProductSpecification::where('id', $spec['id'])
                            ->where('product_id', $product->id)
                            ->update([
                                'name' => $spec['name'],
                                'value' => $spec['value'],
                            ]);
                    } else {
                        ProductSpecification::create([
                            'product_id' => $product->id,
                            'name' => $spec['name'],
                            'value' => $spec['value'],
                        ]);
                    }
                }
            }

            DB::commit();

            return new ProductResource($product->load(['category', 'shop', 'images', 'specifications']));
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Une erreur est survenue lors de la mise à jour du produit.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        DB::beginTransaction();

        try {
            // Delete product images
            foreach ($product->images as $image) {
                if (Storage::disk('public')->exists($image->image)) {
                    Storage::disk('public')->delete($image->image);
                }
            }

            // Delete the product (will cascade delete images and specifications)
            $product->delete();

            DB::commit();

            return response()->json([
                'message' => 'Produit supprimé avec succès.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Une erreur est survenue lors de la suppression du produit.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get products by category.
     */
    public function getByCategory(Request $request, $categorySlug)
    {
        $category = \App\Models\Category::where('slug', $categorySlug)->firstOrFail();
        
        $products = Product::query()
            ->with(['category', 'shop', 'images'])
            ->where('category_id', $category->id)
            ->when($request->has('active'), function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->input('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($request->input('min_price'), function ($query, $minPrice) {
                $query->where('price', '>=', $minPrice);
            })
            ->when($request->input('max_price'), function ($query, $maxPrice) {
                $query->where('price', '<=', $maxPrice);
            })
            ->when($request->input('sort'), function ($query, $sort) {
                match ($sort) {
                    'price_asc' => $query->orderBy('price', 'asc'),
                    'price_desc' => $query->orderBy('price', 'desc'),
                    'newest' => $query->orderBy('created_at', 'desc'),
                    'oldest' => $query->orderBy('created_at', 'asc'),
                    default => $query->orderBy('name', 'asc'),
                };
            }, function ($query) {
                $query->orderBy('created_at', 'desc');
            })
            ->paginate(12);

        return ProductResource::collection($products);
    }

    /**
     * Get products by shop.
     */
    public function getByShop(Request $request, $shopSlug)
    {
        $shop = \App\Models\Shop::where('slug', $shopSlug)->firstOrFail();
        
        $products = Product::query()
            ->with(['category', 'shop', 'images'])
            ->where('shop_id', $shop->id)
            ->when($request->has('active'), function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->input('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($request->input('min_price'), function ($query, $minPrice) {
                $query->where('price', '>=', $minPrice);
            })
            ->when($request->input('max_price'), function ($query, $maxPrice) {
                $query->where('price', '<=', $maxPrice);
            })
            ->when($request->input('sort'), function ($query, $sort) {
                match ($sort) {
                    'price_asc' => $query->orderBy('price', 'asc'),
                    'price_desc' => $query->orderBy('price', 'desc'),
                    'newest' => $query->orderBy('created_at', 'desc'),
                    'oldest' => $query->orderBy('created_at', 'asc'),
                    default => $query->orderBy('name', 'asc'),
                };
            }, function ($query) {
                $query->orderBy('created_at', 'desc');
            })
            ->paginate(12);

        return ProductResource::collection($products);
    }

    /**
     * Search products.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        if (!$query || strlen($query) < 2) {
            return response()->json([
                'message' => 'La recherche doit contenir au moins 2 caractères.'
            ], 400);
        }

        $products = Product::query()
            ->with(['category', 'shop', 'images'])
            ->where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhereHas('category', function ($categoryQuery) use ($query) {
                      $categoryQuery->where('name', 'like', "%{$query}%");
                  })
                  ->orWhereHas('shop', function ($shopQuery) use ($query) {
                      $shopQuery->where('name', 'like', "%{$query}%");
                  });
            })
            ->when($request->input('min_price'), function ($query, $minPrice) {
                $query->where('price', '>=', $minPrice);
            })
            ->when($request->input('max_price'), function ($query, $maxPrice) {
                $query->where('price', '<=', $maxPrice);
            })
            ->when($request->input('sort'), function ($query, $sort) {
                match ($sort) {
                    'price_asc' => $query->orderBy('price', 'asc'),
                    'price_desc' => $query->orderBy('price', 'desc'),
                    'newest' => $query->orderBy('created_at', 'desc'),
                    'oldest' => $query->orderBy('created_at', 'asc'),
                    default => $query->orderBy('name', 'asc'),
                };
            }, function ($query) {
                $query->orderBy('created_at', 'desc');
            })
            ->paginate(12);

        return ProductResource::collection($products);
    }

    /**
     * Get featured products.
     */
    public function featured()
    {
        $products = Product::query()
            ->with(['category', 'shop', 'images'])
            ->where('is_active', true)
            ->where(function ($query) {
                $query->where('is_new', true)
                      ->orWhere('is_promotion', true)
                      ->orWhere('discount', '>', 0);
            })
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        return ProductResource::collection($products);
    }

    /**
     * Get similar products.
     */
    public function similar(Product $product)
    {
        $similarProducts = Product::query()
            ->with(['category', 'shop', 'images'])
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        return ProductResource::collection($similarProducts);
    }
}
