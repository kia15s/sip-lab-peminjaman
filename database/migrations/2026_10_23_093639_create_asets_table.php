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
        Schema::create('asets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perangkat');
            $table->string('kode_aset')->unique();
            $table->string('kategori');
            $table->text('spesifikasi')->nullable();
            $table->string('lokasi')->nullable();
            $table->integer('durasi_maksimal')->default(3);
            $table->string('foto')->nullable();
            $table->string('kondisi')->default('Baik');
            $table->enum('status', ['Tersedia', 'Dipinjam', 'Pemeliharaan'])->default('Tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asets');
    }
};