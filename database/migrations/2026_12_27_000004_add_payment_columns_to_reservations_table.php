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
        Schema::table('reservations', function (Blueprint $table) {
            if (! Schema::hasColumn('reservations', 'payment_status')) {
                $table->string('payment_status', 30)->default('unpaid')->after('metode_bayar');
            }
            if (! Schema::hasColumn('reservations', 'midtrans_order_id')) {
                $table->string('midtrans_order_id', 100)->nullable()->index()->after('payment_status');
            }
            if (! Schema::hasColumn('reservations', 'snap_token')) {
                $table->string('snap_token')->nullable()->after('midtrans_order_id');
            }
            if (! Schema::hasColumn('reservations', 'payment_type')) {
                $table->string('payment_type', 50)->nullable()->after('snap_token');
            }
            if (! Schema::hasColumn('reservations', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $cols = array_filter(
                ['payment_status', 'midtrans_order_id', 'snap_token', 'payment_type', 'paid_at'],
                fn (string $col) => Schema::hasColumn('reservations', $col)
            );
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
