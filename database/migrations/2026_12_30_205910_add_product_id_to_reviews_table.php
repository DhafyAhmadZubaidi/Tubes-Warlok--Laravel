<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('reviews', 'product_id')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->foreignId('product_id')->nullable()->after('store_id')->constrained('products')->nullOnDelete();
            });
        }

        if (! Schema::hasIndex('reviews', 'reviews_user_store_product_unique')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->unique(['user_id', 'store_id', 'product_id'], 'reviews_user_store_product_unique');
            });
        }

        if (Schema::hasIndex('reviews', 'reviews_user_id_store_id_unique')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropUnique('reviews_user_id_store_id_unique');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasIndex('reviews', 'reviews_user_id_store_id_unique')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->unique(['user_id', 'store_id'], 'reviews_user_id_store_id_unique');
            });
        }

        if (Schema::hasIndex('reviews', 'reviews_user_store_product_unique')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropUnique('reviews_user_store_product_unique');
            });
        }

        if (Schema::hasColumn('reviews', 'product_id')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropConstrainedForeignId('product_id');
            });
        }
    }
};
