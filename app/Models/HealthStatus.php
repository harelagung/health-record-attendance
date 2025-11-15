<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HealthStatus extends Model
{
    use HasFactory;

    protected $table = "health_status";
    protected $primaryKey = "id";

    protected $fillable = ["id_karyawan", "date", "status", "description"];

    // Timestamps
    public $timestamps = true;

    // Relasi ke tabel karyawan
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, "id_karyawan", "id_karyawan");
    }
}
