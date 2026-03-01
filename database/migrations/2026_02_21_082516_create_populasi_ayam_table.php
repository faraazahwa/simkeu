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
        Schema::create('populasi_ayam', function (Blueprint $table) {
            $table->id();
            $table->string('periode');
            $table->date('tanggal_mulai');
            $table->date('tanggal_panen')->nullable();

            $table->integer('ayam_masuk');
            $table->integer('ayam_mati')->default(0);
            $table->integer('ayam_terjual')->default(0);

            $table->bigInteger('total_pembayaran')->nullable();

            $table->enum('status', ['berjalan', 'selesai'])->default('berjalan');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('populasi_ayam');
    }
};
