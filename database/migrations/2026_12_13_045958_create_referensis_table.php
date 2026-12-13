<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('suku_id')->constrained('sukus')->cascadeOnDelete();
            $table->string('judul_sumber');
            $table->string('tahun', 10)->nullable();
            $table->string('tautan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referensis');
    }
};