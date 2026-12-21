<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Halaman konversi hanya menghitung; hasilnya tidak lagi disimpan. */
    public function up(): void
    {
        Schema::dropIfExists('konversi');
    }

    /** Hanya mengembalikan struktur tabel, bukan isinya. */
    public function down(): void
    {
        Schema::create('konversi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komoditas_id')->nullable()->constrained('komoditas')->nullOnDelete();
            $table->foreignId('satuan_lokal_id')->nullable()->constrained('satuan_lokal')->nullOnDelete();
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
};
