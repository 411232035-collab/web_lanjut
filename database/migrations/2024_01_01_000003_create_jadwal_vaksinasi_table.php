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
        Schema::create('jadwal_vaksinasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->onDelete('cascade');
            $table->enum('dosis', ['dosis1', 'dosis2', 'dosis3', 'booster'])->default('dosis1');
            $table->date('tanggal_jadwal');
            $table->string('lokasi_vaksin');
            $table->string('jenis_vaksin')->nullable(); // Moderna, Pfizer, Sinovac, etc
            $table->enum('status', ['terjadwal', 'selesai', 'dibatalkan'])->default('terjadwal');
            $table->date('tanggal_selesai')->nullable();
            $table->string('petugas_vaksin')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_vaksinasi');
    }
};
