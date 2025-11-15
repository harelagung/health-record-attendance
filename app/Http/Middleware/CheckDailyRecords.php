<?php

namespace App\Http\Middleware;

use Closure;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\HttpFoundation\Response;

class CheckDailyRecords
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $today = Carbon::today()->format("Y-m-d");

        // Hitung total karyawan aktif
        $totalKaryawan = DB::table("karyawan")->whereNull("deleted_at")->count();

        // Hitung record yang sudah ada hari ini
        $existingRecords = DB::table("health_status")->where("date", $today)->count();

        // Jika record belum lengkap untuk semua karyawan, jalankan command
        if ($existingRecords < $totalKaryawan) {
            Artisan::call("health:create-daily");
        }

        return $next($request);
    }
}
