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
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_toko');
            $table->string('alamat_koordinat');
            $table->string('nomor_legalitas');
            $table->integer('jarak_meter')->default(250);
            $table->integer('sudut_peta')->default(45);
            $table->boolean('is_buka')->default(true);
            $table->bigInteger('target_bulanan')->default(20000000);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->string('sku');
            $table->string('nama_produk');
            $table->string('kategori')->default('Bahan pokok');
            $table->string('satuan')->default('Bungkus (Satuan)');
            $table->integer('harga');
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(5);
            $table->string('gambar')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->integer('vote_sesuai')->default(0);
            $table->integer('vote_kosong')->default(0);
            $table->timestamps();
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->integer('total_harga');
            $table->integer('durasi_menit')->default(30);
            $table->string('metode_bayar')->default('Tunai / QRIS di Warung');
            $table->enum('status', ['pending', 'ready', 'completed', 'rejected', 'cancelled'])->default('pending');
            $table->timestamp('batas_ambil')->nullable();
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('status_akurasi');
            $table->text('komentar');
            $table->text('balasan_merchant')->nullable();
            $table->timestamp('dibalas_pada')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('products');
        Schema::dropIfExists('stores');
    }
};
