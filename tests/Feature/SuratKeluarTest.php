<?php

namespace Tests\Feature;

use App\Models\SuratKeluar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuratKeluarTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_upload_download_and_delete_surat_keluar(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $docx = UploadedFile::fake()->create(
            'surat_tugas.docx',
            150,
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        );

        $this->actingAs($user)->post(route('surat-keluar.store'), [
            'nomor_surat' => '421.2/005/SDN/2026',
            'perihal' => 'Surat Tugas Lomba Siswa',
            'tujuan' => 'Guru Pembimbing',
            'tanggal_surat' => '2026-12-03',
            'jenis_surat' => 'Surat Tugas',
            'sifat_surat' => 'Biasa',
            'keterangan' => 'Dibuat manual di Word',
            'file_surat' => $docx,
        ])->assertRedirect(route('surat-keluar.index'));

        $surat = SuratKeluar::firstOrFail();
        $firstPath = $surat->file_surat;
        Storage::disk('local')->assertExists($firstPath);

        $this->actingAs($user)->get(route('surat-keluar.show', $surat))
            ->assertOk()
            ->assertSee('421.2/005/SDN/2026');

        $this->actingAs($user)->get(route('surat-keluar.download', $surat))
            ->assertOk()
            ->assertHeader('content-disposition', 'attachment; filename=surat_tugas.docx');

        // Replace with PDF
        $pdf = UploadedFile::fake()->create('surat_tugas_final.pdf', 180, 'application/pdf');
        $this->actingAs($user)->put(route('surat-keluar.update', $surat), [
            'nomor_surat' => '421.2/005/SDN/2026',
            'perihal' => 'Surat Tugas Lomba Siswa Final',
            'tujuan' => 'Guru Pembimbing & Siswa',
            'tanggal_surat' => '2026-12-04',
            'jenis_surat' => 'Surat Tugas',
            'sifat_surat' => 'Penting',
            'file_surat' => $pdf,
        ])->assertRedirect(route('surat-keluar.index'));

        $surat->refresh();
        Storage::disk('local')->assertMissing($firstPath);
        Storage::disk('local')->assertExists($surat->file_surat);

        $this->actingAs($user)->get(route('surat-keluar.preview', $surat))->assertOk();

        // Delete
        $secondPath = $surat->file_surat;
        $this->actingAs($user)->delete(route('surat-keluar.destroy', $surat))
            ->assertRedirect(route('surat-keluar.index'));

        $this->assertDatabaseMissing('surat_keluar', ['id' => $surat->id]);
        Storage::disk('local')->assertMissing($secondPath);
    }

    public function test_search_and_filter_surat_keluar(): void
    {
        $user = User::factory()->create();

        SuratKeluar::create([
            'user_id' => $user->id,
            'nomor_surat' => '001/SK/2026',
            'perihal' => 'Edaran Libur Semester',
            'tujuan' => 'Wali Murid',
            'tanggal_surat' => '2026-12-05',
            'jenis_surat' => 'Surat Edaran',
            'sifat_surat' => 'Biasa',
            'file_surat' => 'surat_keluar/a.pdf',
        ]);

        SuratKeluar::create([
            'user_id' => $user->id,
            'nomor_surat' => '002/SK/2026',
            'perihal' => 'Permohonan Bantuan',
            'tujuan' => 'Komite Sekolah',
            'tanggal_surat' => '2026-10-15',
            'jenis_surat' => 'Surat Dinas',
            'sifat_surat' => 'Penting',
            'file_surat' => 'surat_keluar/b.pdf',
        ]);

        $this->actingAs($user)->get(route('surat-keluar.index', ['q' => 'Komite']))
            ->assertOk()
            ->assertSee('002/SK/2026')
            ->assertDontSee('001/SK/2026');

        $this->actingAs($user)->get(route('surat-keluar.index', [
            'jenis_surat' => 'Surat Edaran',
            'tanggal_dari' => '2026-12-01',
            'tanggal_sampai' => '2026-12-31',
        ]))
            ->assertOk()
            ->assertSee('001/SK/2026')
            ->assertDontSee('002/SK/2026');
    }
}
