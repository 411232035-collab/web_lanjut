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
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('no_hp')->unique();
            $table->text('alamat');
            $table->date('tanggal_lahir');
            $table->enum('status_vaksin', ['belum', 'dosis1', 'dosis2', 'dosis3', 'lengkap'])->default('belum');
            $table->string('status_kesehatan')->default('sehat'); // sehat, sakit, isolasi, pulih
            $table->timestamp('terdaftar_pada')->useCurrent();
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
        Schema::dropIfExists('anggota');
    }
};
