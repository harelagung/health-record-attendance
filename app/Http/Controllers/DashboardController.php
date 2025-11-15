<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $hariini = date("Y-m-d");
        $bulanini = date("m") * 1;
        $tahunini = date("Y");
        $id_karyawan = Auth::user("karyawan")->id_karyawan;

        $presensihariini = DB::table("presensi")
            ->where("id_karyawan", $id_karyawan)
            ->where("tgl_presensi", $hariini)
            ->first();

        // Ambil status kesehatan hari ini
        $healthstatustoday = DB::table("health_status")
            ->where("id_karyawan", $id_karyawan)
            ->where("date", $hariini)
            ->first();

        // Hitung rekap status kesehatan bulan ini dengan kehadiran
        $rekapkesehatan = DB::table("health_status")
            ->selectRaw(
                '
            SUM(IF(status="sehat" AND kehadiran="hadir", 1, 0)) as jmlsehat,
            SUM(IF(status="sakit" AND kehadiran="hadir", 1, 0)) as jmlsakit,
            SUM(IF(kehadiran="tidak hadir" OR status="belum_absen", 1, 0)) as jmltidakhadir,
            SUM(IF(status="pulang_cepat", 1, 0)) as jmlpulang,
            COUNT(*) as total_laporan
        ',
            )
            ->where("id_karyawan", $id_karyawan)
            ->whereRaw('MONTH(date)="' . $bulanini . '"')
            ->whereRaw('YEAR(date)="' . $tahunini . '"')
            ->first();

        // Ambil riwayat kesehatan bulan ini
        $riwayatkesehatan = DB::table("health_status")
            ->where("id_karyawan", $id_karyawan)
            ->whereRaw('MONTH(date)="' . $bulanini . '"')
            ->whereRaw('YEAR(date)="' . $tahunini . '"')
            ->orderBy("date", "desc")
            ->get();

        $historybulanini = DB::table("presensi")
            ->where("id_karyawan", $id_karyawan)
            ->whereRaw('MONTH(tgl_presensi)="' . $bulanini . '"')
            ->whereRaw('YEAR(tgl_presensi)="' . $tahunini . '"')
            ->orderBy("tgl_presensi")
            ->get();

        // Ambil informasi department user yang login
        $userInfo = DB::table("karyawan")->where("id_karyawan", $id_karyawan)->first();
        $userDepartment = $userInfo ? $userInfo->department : "";

        $rekappresensi = DB::table("presensi")
            ->selectRaw(
                '
            COUNT(id_karyawan) as jmlhadir,
            SUM(
                CASE
                    WHEN shift = 1 AND jam_in > "07:00:00" THEN 1
                    WHEN shift = 2 AND jam_in > "19:00:00" THEN 1
                    ELSE 0
                END
            ) as jmlterlambat
        ',
            )
            ->where("id_karyawan", $id_karyawan)
            ->whereRaw('MONTH(tgl_presensi)="' . $bulanini . '"')
            ->whereRaw('YEAR(tgl_presensi)="' . $tahunini . '"')
            ->first();

        $leaderboard = DB::table("presensi")
            ->join("karyawan", "presensi.id_karyawan", "=", "karyawan.id_karyawan")
            ->where("tgl_presensi", $hariini)
            ->where("karyawan.department", $userDepartment)
            ->select("karyawan.nama", "karyawan.foto", "presensi.jam_in", "presensi.shift")
            ->orderBy("jam_in")
            ->get();

        // Member yang record status kesehatan hari ini
        $memberhariini = DB::table("health_status")
            ->join("karyawan", "health_status.id_karyawan", "=", "karyawan.id_karyawan")
            ->leftJoin("presensi", function ($join) use ($hariini) {
                $join
                    ->on("health_status.id_karyawan", "=", "presensi.id_karyawan")
                    ->where("presensi.tgl_presensi", "=", $hariini);
            })
            ->where("health_status.date", $hariini)
            ->where("karyawan.department", $userDepartment)
            ->select(
                "karyawan.nama",
                "karyawan.foto",
                "health_status.status as health_status",
                "health_status.description",
                "health_status.kehadiran",
                "health_status.created_at as record_time",
                "presensi.jam_in",
                "presensi.jam_out",
                "presensi.shift",
            )
            ->orderBy("health_status.updated_at", "asc")
            ->get();

        $namabulan = [
            "",
            "Januari",
            "Februari",
            "Maret",
            "April",
            "Mei",
            "Juni",
            "Juli",
            "Agustus",
            "September",
            "Oktober",
            "November",
            "Desember",
        ];

        $datarekap = DB::table("formulir")
            ->selectRaw('SUM(IF(status="Ijin",1,0)) as jmlijin, SUM(IF(status="Cuti",1,0)) as jmlcuti')
            ->where("id_karyawan", $id_karyawan)
            ->whereRaw('MONTH(tgl_formulir)="' . $bulanini . '"')
            ->whereRaw('YEAR(tgl_formulir)="' . $tahunini . '"')
            ->where("status_approved", 1)
            ->first();

        // ============= LOGIKA MODAL KESEHATAN (PERBAIKAN) =============
        $user = Auth::user();
        $now = now();
        $tampilkan_modal = false;

        if (is_null($user->last_health_modal_shown)) {
            // Belum pernah isi form kesehatan
            $tampilkan_modal = true;
        } else {
            // Cek apakah sudah 12 jam sejak terakhir isi form
            $last_check = $user->last_health_modal_shown;
            $diff_hours = $now->diffInHours($last_check);

            if ($diff_hours >= 12) {
                $tampilkan_modal = true;
            }
        }

        // Cek apakah perlu tampilkan modal
        // if (!$healthstatustoday) {
        //     // Jika belum ada status kesehatan hari ini
        //     $last_shown = $userInfo->last_health_modal_shown;

        //     if (!$last_shown) {
        //         // Belum pernah tampil sama sekali
        //         $tampilkan_modal = true;
        //     } else {
        //         // Cek sudah lewat 12 jam atau belum
        //         $last_shown_time = \Carbon\Carbon::parse($last_shown);
        //         if (\Carbon\Carbon::now()->diffInHours($last_shown_time) >= 12) {
        //             $tampilkan_modal = true;
        //         }
        //     }
        // }

        return view(
            "dashboard.dashboard",
            compact(
                "presensihariini",
                "historybulanini",
                "namabulan",
                "bulanini",
                "tahunini",
                "rekappresensi",
                "leaderboard",
                "userDepartment",
                "datarekap",
                "tampilkan_modal",
                "healthstatustoday",
                "rekapkesehatan",
                "riwayatkesehatan",
                "memberhariini",
            ),
        );
    }

    public function dashboardadmin(Request $request)
    {
        $hariini = date("Y-m-d");

        // Tambahan untuk ambil nama hari dan tanggal
        $namahari = ["", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];
        $namabulan = [
            "",
            "Januari",
            "Februari",
            "Maret",
            "April",
            "Mei",
            "Juni",
            "Juli",
            "Agustus",
            "September",
            "Oktober",
            "November",
            "Desember",
        ];

        $hari = $namahari[date("N")]; // date('N') = 1 (Senin) sampai 7 (Minggu)
        $tanggal = date("d");
        $bulan = $namabulan[(int) date("m")];
        $tahun = date("Y");

        $judul = "$hari, $tanggal $bulan $tahun";

        $rekappresensi = DB::table("presensi")
            ->selectRaw(
                '
        COUNT(id_karyawan) as jmlhadir, 
        SUM(
            CASE 
                WHEN shift = 1 AND jam_in > "07:00:00" THEN 1
                WHEN shift = 2 AND jam_in > "19:00:00" THEN 1
                ELSE 0
            END
        ) as jmlterlambat
        ',
            )
            ->where("tgl_presensi", $hariini)
            ->first();

        $data_rekap_approved = DB::table("formulir")
            ->selectRaw('SUM(IF(status="Ijin",1,0)) as jmlijin_acc, SUM(IF(status="Cuti",1,0)) as jmlcuti_acc')
            ->where("tgl_formulir", $hariini)
            ->where("status_approved", 1)
            ->first();

        $data_rekap_pending = DB::table("formulir")
            ->selectRaw('SUM(IF(status="Ijin",1,0)) as jmlijin_pdg, SUM(IF(status="Cuti",1,0)) as jmlcuti_pdg')
            ->where("tgl_formulir", $hariini)
            ->where("status_approved", 0)
            ->first();

        $rekapkesehatan = DB::table("health_status")
            ->selectRaw(
                '
            SUM(IF(status="sehat", 1, 0)) as jmlsehat,
            SUM(IF(status="sakit", 1, 0)) as jmlsakit,
            SUM(IF(status="belum_absen", 1, 0)) as jmlabsen,
            COUNT(*) as total_laporan
        ',
            )
            ->where("date", $hariini)
            ->first();

        $totalkaryawan = DB::table("karyawan")->count();

        // Query untuk 7 hari terakhir dengan Carbon
        $weeklyData = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $dayData = DB::table("health_status")
                ->selectRaw(
                    '
                SUM(IF(status="sehat", 1, 0)) as jmlsehat,
                SUM(IF(status="sakit", 1, 0)) as jmlsakit,
                SUM(IF(status="belum_absen", 1, 0)) as jmlabsen,
                COUNT(*) as total_laporan
            ',
                )
                ->whereDate("date", $date->format("Y-m-d"))
                ->first();

            $weeklyData->push(
                (object) [
                    "date" => $date->format("Y-m-d"),
                    "date_label" => $date->locale("id")->dayName, // Nama hari bahasa Indonesia
                    "jmlsehat" => $dayData->jmlsehat ?? 0,
                    "jmlsakit" => $dayData->jmlsakit ?? 0,
                    "jmlabsen" => $dayData->jmlabsen ?? 0,
                    "total_laporan" => $dayData->total_laporan ?? 0,
                ],
            );
        }

        return view(
            "/dashboard/dashboardadmin",
            compact(
                "rekappresensi",
                "data_rekap_approved",
                "data_rekap_pending",
                "totalkaryawan",
                "judul",
                "rekapkesehatan",
                "weeklyData",
            ),
        );
    }

    // Tambahkan method ini di HealthStatusController atau DashboardController
    public function submitHealthStatus(Request $request)
    {
        try {
            $request->validate([
                "status" => "required|in:sehat,sakit",
                "description" => "nullable|string|max:500",
                "date" => "required|date",
            ]);

            $id_karyawan = Auth::user()->id_karyawan;
            $today = $request->date;

            $existingRecord = DB::table("health_status")
                ->where("id_karyawan", $id_karyawan)
                ->where("date", $today)
                ->first();

            $isUpdate = false;

            if ($existingRecord) {
                // Update existing record
                DB::table("health_status")
                    ->where("id_karyawan", $id_karyawan)
                    ->where("date", $today)
                    ->update([
                        "kehadiran" => "hadir",
                        "status" => $request->status,
                        "description" => $request->description,
                        "updated_at" => now(),
                    ]);
                $isUpdate = true;
            } else {
                // Create new record
                DB::table("health_status")->insert([
                    "id_karyawan" => $id_karyawan,
                    "date" => $today,
                    "kehadiran" => "hadir",
                    "status" => $request->status,
                    "description" => $request->description,
                    "created_at" => now(),
                    "updated_at" => now(),
                ]);
            }

            // ===== PERBAIKAN: Update timestamp modal ditampilkan =====
            DB::table("karyawan")
                ->where("id_karyawan", $id_karyawan)
                ->update(["last_health_modal_shown" => now()]);

            $message = $isUpdate ? "Status kesehatan berhasil diperbarui!" : "Status kesehatan berhasil disimpan!";

            return response()->json([
                "success" => true,
                "message" => $message,
                "is_update" => $isUpdate,
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Terjadi kesalahan: " . $e->getMessage(),
                ],
                500,
            );
        }
    }

    // Method untuk set otomatis "tidak hadir" di akhir hari
    public function setAbsentForNotFilledHealthStatus()
    {
        try {
            $yesterday = date("Y-m-d", strtotime("-1 day"));

            // Ambil semua karyawan yang belum mengisi status kesehatan kemarin
            $karyawanBelumIsi = DB::table("karyawan as k")
                ->leftJoin("health_status as hs", function ($join) use ($yesterday) {
                    $join->on("k.id_karyawan", "=", "hs.id_karyawan")->where("hs.date", "=", $yesterday);
                })
                ->whereNull("hs.id_karyawan") // Belum ada record health_status
                ->select("k.id_karyawan")
                ->get();

            // Insert record "tidak hadir" untuk karyawan yang belum mengisi
            foreach ($karyawanBelumIsi as $karyawan) {
                DB::table("health_status")->insert([
                    "id_karyawan" => $karyawan->id_karyawan,
                    "date" => $yesterday,
                    "kehadiran" => "tidak hadir",
                    "status" => "belum_absen",
                    "description" => "Otomatis terisi karena tidak mengisi form kesehatan",
                    "created_at" => now(),
                    "updated_at" => now(),
                ]);
            }

            Log::info("Auto set absent completed for " . count($karyawanBelumIsi) . " employees");
        } catch (\Exception $e) {
            Log::error("Error in setAbsentForNotFilledHealthStatus: " . $e->getMessage());
        }
    }

    public function healthHistory()
    {
        $namabulan = [
            "",
            "Januari",
            "Februari",
            "Maret",
            "April",
            "Mei",
            "Juni",
            "Juli",
            "Agustus",
            "September",
            "Oktober",
            "November",
            "Desember",
        ];
        return view("presensi.health_history", compact("namabulan"));
    }

    // Method untuk mengambil data health history berdasarkan bulan dan tahun
    public function getHealthHistory(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $id_karyawan = Auth::user()->id_karyawan;

        $healthHistory = DB::table("health_status")
            ->whereRaw('MONTH(date)="' . $bulan . '"')
            ->whereRaw('YEAR(date)="' . $tahun . '"')
            ->where("id_karyawan", $id_karyawan)
            ->orderBy("date", "DESC")
            ->get();

        return view("presensi.get_health_history", compact("healthHistory"));
    }
}
