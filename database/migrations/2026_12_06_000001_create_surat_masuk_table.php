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
        Schema::create('surat_masuk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nomor_surat', 100)->index();
            $table->string('perihal', 255);
            $table->string('pengirim', 150);
            $table->date('tanggal_surat')->index();
            $table->date('tanggal_diterima')->index();
            $table->string('jenis_surat', 100)->index();
            $table->enum('sifat_surat', ['Biasa', 'Penting', 'Rahasia'])->default('Biasa');
            $table->string('status', 50)->default('Diterima');
            $table->text('keterangan')->nullable();
            $table->string('file_surat', 255);
            $table->string('original_filename', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_masuk');
    }
};
