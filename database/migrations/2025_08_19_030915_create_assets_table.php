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
         Schema::create('assets', function (Blueprint $table) {
        $table->id();
        $table->string('tipe');
        $table->string('jenisAset');
        $table->string('pic');
        $table->string('merk');
        $table->string('nomorSn')->unique();
        $table->string('project');
        $table->string('lokasi');
        $table->year('tahunBeli');
        $table->bigInteger('hargaBeli');
        $table->bigInteger('hargaSewa');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
