<?php

use App\Services\ReservationExpirationService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('warlok:expire-reservations', function (ReservationExpirationService $expiration) {
    $count = $expiration->expireOverdue();
    $this->info("Expired overdue reservations: {$count}");
})->purpose('Membatalkan reservasi kedaluwarsa dan mengembalikan stok secara berkala');

Schedule::command('warlok:expire-reservations')->everyMinute();
