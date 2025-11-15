<?php

namespace App\Http\Controllers;

use App\Models\Formulir;
use App\Models\HealthStatus;
use Illuminate\Http\Request;

class HealthController extends Controller
{
    public function record(Request $request)
    {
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

        $hari = $namahari[date("N")];
        $tanggal = date("d");
        $bulan = $namabulan[(int) date("m")];
        $tahun = date("Y");
        $judul = "$hari, $tanggal $bulan $tahun";

        $query = HealthStatus::query();
        $query->select(
            "health_status.id",
            "health_status.id_karyawan",
            "karyawan.nama",
            "karyawan.department",
            "health_status.date",
            "health_status.status",
            "health_status.description",
            "health_status.created_at",
            "health_status.updated_at",
        );
        $query->join("karyawan", "health_status.id_karyawan", "=", "karyawan.id_karyawan");

        // Filter berdasarkan tanggal
        if (!empty($request->dari) && !empty($request->sampai)) {
            $query->whereBetween("health_status.date", [$request->dari, $request->sampai]);
        }

        // Filter berdasarkan NIK
        if (!empty($request->id_karyawan)) {
            $query->where("health_status.id_karyawan", $request->id_karyawan);
        }

        // Filter berdasarkan nama
        if (!empty($request->nama)) {
            $query->where("karyawan.nama", "like", "%" . $request->nama . "%");
        }

        // Filter berdasarkan status kesehatan
        if (!empty($request->status)) {
            $query->where("health_status.status", $request->status);
        }

        $query->orderBy("health_status.date", "desc");
        $healthstatus = $query->paginate(50);
        $healthstatus->appends($request->all());

        return view("health.record", compact("judul", "healthstatus"));
    }

    public function updaterecord(Request $request)
    {
        // Validasi input
        $request->validate([
            "id" => "required|exists:health_status,id",
            "status" => "required|in:sehat,sakit,pulang_cepat,belum_absen",
            "description" => "nullable|string|max:255",
        ]);

        try {
            // Update data health status
            $healthStatus = HealthStatus::findOrFail($request->id);
            $healthStatus->status = $request->status;
            $healthStatus->description = $request->description;
            $healthStatus->updated_at = now();
            $healthStatus->save();

            return redirect()->route("record")->with("success", "Data health status berhasil diupdate!");
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with("error", "Gagal mengupdate data health status: " . $e->getMessage());
        }
    }

    public function monitoring(Request $request)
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

        $hari = $namahari[date("N")];
        $tanggal = date("d");
        $bulan = $namabulan[(int) date("m")];
        $tahun = date("Y");

        $judul = "$hari, $tanggal $bulan $tahun";

        return view("health.monitoring", compact("judul"));
    }

    public function gethealthstatus(Request $request)
    {
        $tanggal = $request->tanggal;
        $healthstatus = HealthStatus::select("health_status.*", "nama", "department")
            ->join("karyawan", "health_status.id_karyawan", "=", "karyawan.id_karyawan")
            ->where("date", $tanggal)
            ->get();

        return view("health.gethealthstatus", compact("healthstatus"));
    }

    public function getHealthStatusBulanan(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = substr($bulan, 0, 4);
        $bulan = substr($bulan, 5, 2);

        $healthstatus = HealthStatus::select("health_status.*", "nama", "department")
            ->join("karyawan", "health_status.id_karyawan", "=", "karyawan.id_karyawan")
            ->whereRaw("MONTH(date) = ?", [$bulan])
            ->whereRaw("YEAR(date) = ?", [$tahun])
            ->orderBy("health_status.date", "asc")
            ->orderBy("karyawan.nama", "asc")
            ->get();

        return view("health.gethealthstatusbulanan", compact("healthstatus"));
    }

    public function cariHealthStatus(Request $request)
    {
        $keyword = $request->cari;
        $filterType = $request->filter_type;

        $query = HealthStatus::select("health_status.*", "nama", "department")->join(
            "karyawan",
            "health_status.id_karyawan",
            "=",
            "karyawan.id_karyawan",
        );

        if ($filterType === "harian" && $request->tanggal) {
            $query->where("date", $request->tanggal);
        } elseif ($filterType === "bulanan" && $request->bulan) {
            $bulan = substr($request->bulan, 5, 2);
            $tahun = substr($request->bulan, 0, 4);
            $query->whereRaw("MONTH(date) = ?", [$bulan])->whereRaw("YEAR(date) = ?", [$tahun]);
        }

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where("health_status.id_karyawan", "like", "%$keyword%")
                    ->orWhere("karyawan.nama", "like", "%$keyword%")
                    ->orWhere("health_status.status", "like", "%$keyword%")
                    ->orWhere("health_status.description", "like", "%$keyword%");
            });
        }

        $healthstatus = $query->orderBy("health_status.date", "desc")->get();

        return response()->json($healthstatus);
    }
}
