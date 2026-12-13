<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lapangan', function (Blueprint $table) {
            $table->string('id_lapangan', 10)->primary();
            $table->string('nama_lapangan', 100);
            $table->enum('jenis_lantai', ['Rumput', 'Matras', 'Vinyl', 'Karet', 'Parket Kayu']);
            $table->string('ukuran', 50);
            $table->enum('status_fisik', ['Baik', 'Rusak', 'Maintenance']);
            $table->integer('tarif');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lapangan');
    }
};
