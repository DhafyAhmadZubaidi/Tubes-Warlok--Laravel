<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product_votes')) {
            Schema::create('product_votes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->string('tipe', 10);
                $table->timestamps();
                $table->unique(['user_id', 'product_id']);
            });
        }

        Schema::table('reservations', function (Blueprint $table) {
            if (! Schema::hasColumn('reservations', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('paid_at');
            }
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->unique('user_id', 'stores_user_id_unique');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->unique(['user_id', 'store_id'], 'reviews_user_id_store_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropUnique('reviews_user_id_store_id_unique');
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->dropUnique('stores_user_id_unique');
        });

        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'completed_at')) {
                $table->dropColumn('completed_at');
            }
        });

        Schema::dropIfExists('product_votes');
    }
};
