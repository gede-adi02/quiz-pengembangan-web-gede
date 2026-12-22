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
        Schema::create('prodi', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('nama_prodi');
            $table->string('jenjang', 10)->default('S1');
            $table->string('gelar', 20);
            $table->string('fakultas');
            $table->text('deskripsi')->nullable();
            $table->text('visi')->nullable();
            $table->text('kompetensi')->nullable();
            $table->string('website')->nullable();
            $table->string('periode_akreditasi', 20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prodi');
    }
};