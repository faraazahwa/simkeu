<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('populasi_ayam', function (Blueprint $table) {
        $table->id();

        $table->foreignId('periode_id')
            ->constrained('periodes')
            ->onDelete('cascade');

        $table->date('tanggal_mulai');
        $table->date('tanggal_panen')->nullable();

        $table->integer('ayam_masuk');
        $table->integer('ayam_mati')->default(0);
        $table->integer('ayam_terjual')->default(0);

        $table->bigInteger('total_pembayaran')->nullable();

        $table->enum('status', ['aktif', 'selesai'])->default('aktif');

        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('populasi_ayam');
    }

};
