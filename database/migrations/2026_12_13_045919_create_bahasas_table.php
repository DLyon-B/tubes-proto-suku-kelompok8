<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahasas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('suku_id')->constrained('sukus')->cascadeOnDelete();
            $table->string('nama_bahasa');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahasas');
    }
};