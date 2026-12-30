<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumpulan_dokumen', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengumpulan', 200);
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai')->index();
            $table->date('tanggal_akhir')->index();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->index();
            $table->enum('target_mode', ['semua', 'tertentu'])->default('semua');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('persyaratan_dokumen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengumpulan_dokumen_id')
                ->constrained('pengumpulan_dokumen')
                ->cascadeOnDelete();
            $table->string('nama_dokumen', 200);
            $table->text('deskripsi')->nullable();
            $table->boolean('wajib')->default(true);
            $table->string('format_file', 100)->default('pdf,jpg,jpeg,png');
            $table->unsignedInteger('maksimal_ukuran')->default(2048); // dalam KB
            $table->timestamps();
        });

        Schema::create('target_pengumpulan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengumpulan_dokumen_id')
                ->constrained('pengumpulan_dokumen')
                ->cascadeOnDelete();
            $table->foreignId('guru_id')
                ->constrained('guru')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['pengumpulan_dokumen_id', 'guru_id'], 'target_pengumpulan_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_pengumpulan');
        Schema::dropIfExists('persyaratan_dokumen');
        Schema::dropIfExists('pengumpulan_dokumen');
    }
};
