<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Services\AbsensiPertemuanService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(fn () => app(AbsensiPertemuanService::class)->tutupKedaluwarsa())
    ->everyMinute()
    ->name('tutup-absensi-pertemuan')
    ->withoutOverlapping();
