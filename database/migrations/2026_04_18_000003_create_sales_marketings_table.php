<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sales_marketings', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('tipe', ['sales', 'marketing']);
            $table->string('pelanggan')->nullable();
            $table->string('kampanye')->nullable();
            $table->string('target')->nullable();
            $table->decimal('budget', 15, 2)->nullable();
            $table->decimal('hasil', 15, 2)->nullable();
            $table->enum('status', ['active', 'inactive', 'completed', 'pending'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales_marketings');
    }
};
