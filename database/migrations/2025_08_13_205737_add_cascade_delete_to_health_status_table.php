<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table("health_status", function (Blueprint $table) {
            // Drop foreign key yang ada
            $table->dropForeign(["id_karyawan"]);

            // Tambahkan kembali dengan cascade delete
            $table->foreign("id_karyawan")->references("id_karyawan")->on("karyawan")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("health_status", function (Blueprint $table) {
            //
        });
    }
};
