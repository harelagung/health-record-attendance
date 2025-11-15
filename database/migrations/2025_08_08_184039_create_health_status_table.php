<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */

    // Di file migration:
    public function up()
    {
        Schema::create("health_status", function (Blueprint $table) {
            $table->id();
            $table->integer("id_karyawan");
            $table->date("date");
            $table->enum("status", ["sehat", "sakit"]);
            $table->text("description")->nullable();
            $table->timestamps();

            $table->unique(["id_karyawan", "date"]);
            $table->foreign("id_karyawan")->references("id_karyawan")->on("karyawan");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("health_status");
    }
};
