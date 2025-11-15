<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateDailyHealthRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "health:create-daily {--date= : Specific date to process (Y-m-d format)}";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Create daily health records for all active employees with default absent status";

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            // Tentukan tanggal target
            $dateOption = $this->option("date");
            $targetDate = $dateOption
                ? Carbon::createFromFormat("Y-m-d", $dateOption)->format("Y-m-d")
                : Carbon::today()->format("Y-m-d");

            $this->info("Creating daily health records for: {$targetDate}");

            // Validasi format tanggal jika ada input
            if ($dateOption) {
                try {
                    Carbon::createFromFormat("Y-m-d", $dateOption);
                } catch (\Exception $e) {
                    $this->error("Invalid date format. Please use Y-m-d format (example: 2025-01-15)");
                    return Command::FAILURE;
                }
            }

            // Cek apakah sudah ada records untuk tanggal ini
            $existingRecords = DB::table("health_status")->where("date", $targetDate)->count();

            if ($existingRecords > 0) {
                $this->warn("Health records already exist for {$targetDate} ({$existingRecords} records)");
                if (!$dateOption && !$this->confirm("Do you want to continue and skip existing employees?")) {
                    return Command::SUCCESS;
                }
            }

            // Ambil semua karyawan aktif yang belum ada record di tanggal target
            $karyawanAktif = DB::table("karyawan as k")
                ->leftJoin("health_status as hs", function ($join) use ($targetDate) {
                    $join->on("k.id_karyawan", "=", "hs.id_karyawan")->where("hs.date", "=", $targetDate);
                })
                ->whereNull("hs.id_karyawan") // Belum ada record untuk tanggal ini
                ->whereNull("k.deleted_at") // Karyawan aktif (jika pakai soft delete)
                ->select("k.id_karyawan", "k.nama", "k.department")
                ->get();

            if ($karyawanAktif->isEmpty()) {
                $this->info("All active employees already have health records for {$targetDate}");
                return Command::SUCCESS;
            }

            $this->info("Found " . count($karyawanAktif) . " active employees without records");

            // Progress bar
            $bar = $this->output->createProgressBar(count($karyawanAktif));
            $bar->start();

            $successCount = 0;
            $errors = [];

            // Insert default record "tidak hadir" untuk setiap karyawan
            foreach ($karyawanAktif as $karyawan) {
                try {
                    DB::table("health_status")->insert([
                        "id_karyawan" => $karyawan->id_karyawan,
                        "date" => $targetDate,
                        "kehadiran" => "tidak hadir", // Default tidak hadir
                        "status" => "belum_absen", // Status belum mengisi form
                        "description" => "Tidak Hadir",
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
            $this->info("✅ Successfully created records for {$successCount} employees");

            if (!empty($errors)) {
                $this->error("❌ Errors occurred:");
                foreach ($errors as $error) {
                    $this->error("   " . $error);
                }
            }

            // Log untuk monitoring
            Log::info("Daily health records created", [
                "date" => $targetDate,
                "created" => $successCount,
                "errors" => count($errors),
                "total_employees" => count($karyawanAktif),
            ]);

            // Tampilkan summary
            $this->table(
                ["Metric", "Value"],
                [
                    ["Target Date", $targetDate],
                    ["Records Created", $successCount],
                    ["Errors", count($errors)],
                    ["Total Employees", count($karyawanAktif)],
                ],
            );

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Fatal error: " . $e->getMessage());
            Log::error("Daily health records creation failed", [
                "error" => $e->getMessage(),
                "trace" => $e->getTraceAsString(),
            ]);
            return Command::FAILURE;
        }
    }
}
