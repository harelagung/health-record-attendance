<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command("inspire", function () {
    $this->comment(Inspiring::quote());
})
    ->purpose("Display an inspiring quote")
    ->hourly();

// Tambahkan scheduler untuk auto absent
// Schedule::command("health:auto-absent")
//     ->dailyAt("23:59")
//     ->appendOutputTo(storage_path("logs/auto-absent.log"))
//     ->onSuccess(function () {
//         // Optional: Log success
//         Log::info("Auto absent command completed successfully");
//     })
//     ->onFailure(function () {
//         // Optional: Log failure atau kirim notifikasi
//         Log::error("Auto absent command failed");

//         // Kirim email notification (optional)
//         // Mail::to('admin@example.com')->send(new AutoAbsentFailedMail());
//     });
