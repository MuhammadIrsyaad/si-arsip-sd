<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_guru', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengumpulan_dokumen_id')
                ->constrained('pengumpulan_dokumen')
                ->cascadeOnDelete();
            $table->foreignId('persyaratan_dokumen_id')
                ->constrained('persyaratan_dokumen')
                ->cascadeOnDelete();
            $table->foreignId('guru_id')
                ->constrained('guru')
                ->cascadeOnDelete();
            $table->string('file_path', 255);
            $table->string('nama_file_asli', 255);
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu')->index();
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diperiksa_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diperiksa_pada')->nullable();
            $table->timestamps();

            $table->unique(
                ['pengumpulan_dokumen_id', 'persyaratan_dokumen_id', 'guru_id'],
                'dokumen_guru_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_guru');
    }
};
