<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'foto_profil')) {
                $table->string('foto_profil')->nullable()->after('no_identitas');
            }
        });

        Schema::table('stores', function (Blueprint $table) {
            if (! Schema::hasColumn('stores', 'latitude')) {
                $table->decimal('latitude', 10, 7)->default(-6.9740000)->after('alamat_koordinat');
            }
            if (! Schema::hasColumn('stores', 'longitude')) {
                $table->decimal('longitude', 10, 7)->default(107.6308000)->after('latitude');
            }
            if (! Schema::hasColumn('stores', 'jam_buka')) {
                $table->string('jam_buka', 10)->default('07:00')->after('is_buka');
            }
            if (! Schema::hasColumn('stores', 'jam_tutup')) {
                $table->string('jam_tutup', 10)->default('22:00')->after('jam_buka');
            }
            if (! Schema::hasColumn('stores', 'hari_operasional')) {
                $table->string('hari_operasional', 100)->default('Senin - Minggu')->after('jam_tutup');
            }
        });

        // Aktifkan seluruh akun yang sudah terdaftar & isi koordinat akurat area Telkom University Bojongsoang
        DB::table('users')->where('status_verifikasi', 'pending')->update(['status_verifikasi' => 'approved']);

        DB::table('stores')->where('id', 1)->update([
            'latitude' => -6.9740000,
            'longitude' => 107.6308000,
            'jam_buka' => '06:30',
            'jam_tutup' => '22:00',
            'hari_operasional' => 'Senin - Minggu',
        ]);

        DB::table('stores')->where('id', 2)->update([
            'latitude' => -6.9712000,
            'longitude' => 107.6338000,
            'jam_buka' => '07:00',
            'jam_tutup' => '21:30',
            'hari_operasional' => 'Senin - Sabtu',
        ]);

        DB::table('stores')->where('id', 3)->update([
            'latitude' => -6.9776000,
            'longitude' => 107.6272000,
            'jam_buka' => '07:30',
            'jam_tutup' => '22:30',
            'hari_operasional' => 'Senin - Minggu',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'jam_buka', 'jam_tutup', 'hari_operasional']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('foto_profil');
        });
    }
};
