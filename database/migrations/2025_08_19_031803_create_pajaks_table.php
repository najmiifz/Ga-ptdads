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
       Schema::create('pajaks', function (Blueprint $table) {
        $table->id();
        // Foreign key ke tabel assets
        $table->foreignId('asset_id')->constrained()->onDelete('cascade');
        $table->date('tanggal');
        $table->integer('jumlah');
        $table->enum('status', ['Lunas', 'Belum Lunas']);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pajaks');
    }
};
