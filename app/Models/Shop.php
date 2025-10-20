<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'banner',
        'avatar',
        'location',
        'user_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'rating',
        'products_count',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($shop) {
            $shop->slug = $shop->slug ?? Str::slug($shop->name);
        });

        static::updating(function ($shop) {
            if ($shop->isDirty('name') && !$shop->isDirty('slug')) {
                $shop->slug = Str::slug($shop->name);
            }
        });
    }

    /**
     * Get the user that owns the shop.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the products for the shop.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the reviews for the shop.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(ShopReview::class);
    }

    /**
     * Get the rating attribute.
     */
    public function getRatingAttribute(): float
    {
        $reviews = $this->reviews;
        
        if ($reviews->isEmpty()) {
            return 0;
        }
        
        return round($reviews->avg('rating'), 1);
    }

    /**
     * Get products count attribute.
     */
    public function getProductsCountAttribute(): int
    {
        return $this->products()->count();
    }
}
