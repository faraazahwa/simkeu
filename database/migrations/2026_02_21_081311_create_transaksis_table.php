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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('jenis', ['pemasukan', 'pengeluaran']);
            $table->integer('jumlah');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->foreignId('periode_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }

    public function periode()
    {
        return $this->belongsTo(\App\Models\PopulasiAyam::class, 'periode_id');
    }

};
