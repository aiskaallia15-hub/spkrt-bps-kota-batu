<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komoditas', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('foto')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('satuan_lokal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komoditas_id')->constrained('komoditas')->cascadeOnDelete();
            $table->string('nama');
            // Berat 1 satuan lokal, dinyatakan dalam satuan standar (gram / ml)
            $table->decimal('berat', 12, 3);
            $table->string('satuan_standar', 20)->default('gram');
            $table->timestamps();

            $table->unique(['komoditas_id', 'nama']);
        });

        Schema::create('konversi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komoditas_id')->nullable()->constrained('komoditas')->nullOnDelete();
            $table->foreignId('satuan_lokal_id')->nullable()->constrained('satuan_lokal')->nullOnDelete();
            // Salinan nilai saat konversi dilakukan, agar riwayat tetap utuh walau master data berubah
            $table->string('nama_komoditas');
            $table->string('satuan_lokal');
            $table->decimal('volume', 12, 3);
            $table->decimal('berat_satuan', 12, 3);
            $table->decimal('hasil', 15, 3);
            $table->string('satuan_standar', 20);
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konversi');
        Schema::dropIfExists('satuan_lokal');
        Schema::dropIfExists('komoditas');
    }
};
