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
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->id();
            $table->string('penyewa', 100);
            $table->string('hp', 20);
            $table->date('tanggal_sewa');
            $table->unsignedInteger('durasi');
            $table->unsignedInteger('raket')->default(0);
            $table->unsignedInteger('cock_satuan')->default(0);
            $table->unsignedInteger('cock_slop')->default(0);
            $table->unsignedInteger('rompi')->default(0);
            $table->unsignedInteger('bola')->default(0);
            $table->unsignedBigInteger('total_biaya');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};
