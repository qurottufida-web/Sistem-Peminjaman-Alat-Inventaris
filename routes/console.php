<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Cek peminjaman terlambat tiap pagi. Butuh cron: * * * * * php artisan schedule:run
// (kalau cron belum aktif, notifikasi tetap dibuat saat dashboard dibuka)
Schedule::command('peminjaman:cek-terlambat')->dailyAt('07:00');
