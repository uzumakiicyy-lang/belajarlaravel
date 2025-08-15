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
        Schema::create('_b_u_k_u', function (Blueprint $table) {
            $table->id();
            $table->text('judul', 16);
            $table->string('penulis', 32)->unllable();
            $table->string('cover')->nullable();
            $table->string('jumlah_halaman')->nullable();
            $table->string('penerbit', 64)->nullable();
            $table->date('tahun_terbit')->nullable();
            $table->string('sinopsis', 128)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_b_u_k_u');
    }
};
