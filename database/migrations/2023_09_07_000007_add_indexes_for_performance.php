<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Indexes pour la table users
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->index('email');
            $table->index('created_at');
        });

        // Indexes pour la table shops
        Schema::table('shops', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('is_active');
            $table->index('slug');
            $table->index('created_at');
            $table->index(['is_active', 'created_at']);
        });

        // Indexes pour la table categories
        Schema::table('categories', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('slug');
            $table->index('created_at');
        });

        // Indexes pour la table products
        Schema::table('products', function (Blueprint $table) {
            $table->index('shop_id');
            $table->index('category_id');
            $table->index('is_active');
            $table->index('is_new');
            $table->index('is_promotion');
            $table->index('slug');
            $table->index('price');
            $table->index('created_at');
            $table->index(['is_active', 'created_at']);
            $table->index(['category_id', 'is_active']);
            $table->index(['shop_id', 'is_active']);
            $table->index(['price', 'is_active']);
            $table->index(['is_new', 'is_active']);
            $table->index(['is_promotion', 'is_active']);
        });

        // Indexes pour la table product_images
        Schema::table('product_images', function (Blueprint $table) {
            $table->index('product_id');
            $table->index('is_primary');
            $table->index('order');
        });

        // Indexes pour la table product_specifications
        Schema::table('product_specifications', function (Blueprint $table) {
            $table->index('product_id');
        });

        // Indexes pour la table shop_reviews
        Schema::table('shop_reviews', function (Blueprint $table) {
            $table->index('shop_id');
            $table->index('user_id');
            $table->index('rating');
            $table->index('created_at');
            $table->index(['shop_id', 'rating']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer les index de la table users
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['email']);
            $table->dropIndex(['created_at']);
        });

        // Supprimer les index de la table shops
        Schema::table('shops', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['slug']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['is_active', 'created_at']);
        });

        // Supprimer les index de la table categories
        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['slug']);
            $table->dropIndex(['created_at']);
        });

        // Supprimer les index de la table products
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['shop_id']);
            $table->dropIndex(['category_id']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['is_new']);
            $table->dropIndex(['is_promotion']);
            $table->dropIndex(['slug']);
            $table->dropIndex(['price']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['is_active', 'created_at']);
            $table->dropIndex(['category_id', 'is_active']);
            $table->dropIndex(['shop_id', 'is_active']);
            $table->dropIndex(['price', 'is_active']);
            $table->dropIndex(['is_new', 'is_active']);
            $table->dropIndex(['is_promotion', 'is_active']);
        });

        // Supprimer les index de la table product_images
        Schema::table('product_images', function (Blueprint $table) {
            $table->dropIndex(['product_id']);
            $table->dropIndex(['is_primary']);
            $table->dropIndex(['order']);
        });

        // Supprimer les index de la table product_specifications
        Schema::table('product_specifications', function (Blueprint $table) {
            $table->dropIndex(['product_id']);
        });

        // Supprimer les index de la table shop_reviews
        Schema::table('shop_reviews', function (Blueprint $table) {
            $table->dropIndex(['shop_id']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['rating']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['shop_id', 'rating']);
        });
    }
};
