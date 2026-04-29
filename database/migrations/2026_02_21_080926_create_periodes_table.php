<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodes', function (Blueprint $table) {
            $table->id();
            $table->string('periode');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable(); 
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');  
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodes');
    }
};