<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('instruktur')) {
            return;
        }

        Schema::create('instruktur', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 120);
            $table->string('nomor_lisensi', 50)->unique();
            $table->string('cabang_olahraga', 120);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instruktur');
    }
};
