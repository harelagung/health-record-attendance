<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SetAutoAbsent extends Command
{
    /**
     * The name and signature of the console command.
     * PASTIKAN SIGNATURE INI BENAR!
     */
    protected $signature = "health:auto-absent {--date= : Specific date to process (Y-m-d format)}";

    /**
     * The console command description.
     */
    protected $description = "Automatically set absent status for employees who did not fill health form";

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            // Ambil option date dengan cara yang benar
            $dateOption = $this->option("date");

            // Debug: tampilkan option yang diterima
            $this->info("Date option received: " . ($dateOption ?? "null"));

            // Ambil tanggal yang akan diproses
            $targetDate = $dateOption
                ? Carbon::createFromFormat("Y-m-d", $dateOption)->format("Y-m-d")
                : Carbon::yesterday()->format("Y-m-d");

            $this->info("Processing date: {$targetDate}");

            // Validasi format tanggal jika ada input
            if ($dateOption) {
                try {
                    Carbon::createFromFormat("Y-m-d", $dateOption);
                } catch (\Exception $e) {
                    $this->error("Invalid date format. Please use Y-m-d format (example: 2025-01-15)");
                    return Command::FAILURE;
                }
            }

            // Cek apakah sudah ada yang diproses untuk tanggal ini
            $alreadyProcessed = DB::table("health_status")
                ->where("date", $targetDate)
                ->where("status", "belum_absen")
                ->exists();

            if ($alreadyProcessed && !$dateOption) {
                $this->warn("Date {$targetDate} already processed. Use --date option to force reprocess.");
                return Command::SUCCESS;
            }

            // Progress bar setup
            $this->info("Fetching employees who have not filled health form...");

            // Ambil semua karyawan yang belum mengisi status kesehatan di tanggal target
            $karyawanBelumIsi = DB::table("karyawan as k")
                ->leftJoin("health_status as hs", function ($join) use ($targetDate) {
                    $join->on("k.id_karyawan", "=", "hs.id_karyawan")->where("hs.date", "=", $targetDate);
                })
                ->whereNull("hs.id_karyawan") // Belum ada record health_status
                ->select("k.id_karyawan", "k.nama")
                ->get();

            if ($karyawanBelumIsi->isEmpty()) {
                $this->info("All employees have filled their health form for {$targetDate}");
                return Command::SUCCESS;
            }

            $this->info("Found " . count($karyawanBelumIsi) . " employees who haven't filled health form");

            // Progress bar
            $bar = $this->output->createProgressBar(count($karyawanBelumIsi));
            $bar->start();

            $successCount = 0;
            $errors = [];

            // Insert record "tidak hadir" untuk setiap karyawan yang belum mengisi
            foreach ($karyawanBelumIsi as $karyawan) {
                try {
                    DB::table("health_status")->insert([
                        "id_karyawan" => $karyawan->id_karyawan,
                        "date" => $targetDate,
                        "kehadiran" => "tidak hadir",
                        "status" => "belum_absen",
                        "description" =>
                            "Otomatis terisi karena tidak mengisi form kesehatan pada " .
                            Carbon::createFromFormat("Y-m-d", $targetDate)->format("d/m/Y"),
                        "created_at" => now(),
                        "updated_at" => now(),
                    ]);

                    $successCount++;
                    $bar->advance();
                } catch (\Exception $e) {
                    $errors[] = "Error for {$karyawan->nama} (ID: {$karyawan->id_karyawan}): " . $e->getMessage();
                    $bar->advance();
                }
            }

            $bar->finish();
            $this->newLine(2);

            // Tampilkan hasil
            $this->info("✅ Successfully processed {$successCount} employees");

            if (!empty($errors)) {
                $this->error("❌ Errors occurred:");
                foreach ($errors as $error) {
                    $this->error("   " . $error);
                }
            }

            // Log untuk monitoring
            Log::info("Auto absent command completed", [
                "date" => $targetDate,
                "processed" => $successCount,
                "errors" => count($errors),
                "total_employees" => count($karyawanBelumIsi),
            ]);

            // Tampilkan summary
            $this->table(
                ["Metric", "Value"],
                [
                    ["Target Date", $targetDate],
                    ["Employees Processed", $successCount],
                    ["Errors", count($errors)],
                    ["Total Found", count($karyawanBelumIsi)],
                ],
            );

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Fatal error: " . $e->getMessage());
            Log::error("Auto absent command failed", [
                "error" => $e->getMessage(),
                "trace" => $e->getTraceAsString(),
            ]);
            return Command::FAILURE;
        }
    }
}
