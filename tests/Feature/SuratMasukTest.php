<?php

namespace Tests\Feature;

use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuratMasukTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_upload_preview_download_and_delete_surat_masuk(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        // Create
        $pdf = UploadedFile::fake()->create('undangan.pdf', 250, 'application/pdf');
        $this->actingAs($user)->post(route('surat-masuk.store'), [
            'nomor_surat' => '010/SM/2026',
            'perihal' => 'Rapat Kepala Sekolah',
            'pengirim' => 'Dinas Pendidikan',
            'tanggal_surat' => '2026-12-01',
            'tanggal_diterima' => '2026-12-02',
            'jenis_surat' => 'Surat Undangan',
            'sifat_surat' => 'Penting',
            'status' => 'Diterima',
            'keterangan' => 'Mohon hadir tepat waktu',
            'file_surat' => $pdf,
        ])->assertRedirect(route('surat-masuk.index'));

        $surat = SuratMasuk::firstOrFail();
        $firstFilePath = $surat->file_surat;
        Storage::disk('local')->assertExists($firstFilePath);

        // Show, Preview, Download
        $this->actingAs($user)->get(route('surat-masuk.show', $surat))->assertOk()->assertSee('010/SM/2026');
        $this->actingAs($user)->get(route('surat-masuk.preview', $surat))->assertOk();
        $this->actingAs($user)->get(route('surat-masuk.download', $surat))
            ->assertOk()
            ->assertHeader('content-disposition', 'attachment; filename=undangan.pdf');

        // Update without replacing file
        $this->actingAs($user)->put(route('surat-masuk.update', $surat), [
            'nomor_surat' => '010/SM/2026-REV',
            'perihal' => 'Rapat Kepala Sekolah Revisi',
            'pengirim' => 'Dinas Pendidikan',
            'tanggal_surat' => '2026-12-01',
            'tanggal_diterima' => '2026-12-02',
            'jenis_surat' => 'Surat Undangan',
            'sifat_surat' => 'Penting',
            'status' => 'Diproses',
            'keterangan' => 'Sudah diteruskan',
        ])->assertRedirect(route('surat-masuk.index'));

        $surat->refresh();
        $this->assertEquals('010/SM/2026-REV', $surat->nomor_surat);
        $this->assertEquals($firstFilePath, $surat->file_surat);
        Storage::disk('local')->assertExists($firstFilePath);

        // Update with new file deletes old file
        $newImage = UploadedFile::fake()->image('scan_revisi.png');
        $this->actingAs($user)->put(route('surat-masuk.update', $surat), [
            'nomor_surat' => '010/SM/2026-REV',
            'perihal' => 'Rapat Kepala Sekolah Revisi',
            'pengirim' => 'Dinas Pendidikan',
            'tanggal_surat' => '2026-12-01',
            'tanggal_diterima' => '2026-12-02',
            'jenis_surat' => 'Surat Undangan',
            'sifat_surat' => 'Penting',
            'status' => 'Selesai',
            'file_surat' => $newImage,
        ])->assertRedirect(route('surat-masuk.index'));

        $surat->refresh();
        Storage::disk('local')->assertMissing($firstFilePath);
        Storage::disk('local')->assertExists($surat->file_surat);

        // Delete removes DB row and file
        $secondFilePath = $surat->file_surat;
        $this->actingAs($user)->delete(route('surat-masuk.destroy', $surat))
            ->assertRedirect(route('surat-masuk.index'));

        $this->assertDatabaseMissing('surat_masuk', ['id' => $surat->id]);
        Storage::disk('local')->assertMissing($secondFilePath);
    }

    public function test_surat_masuk_rejects_invalid_file_type_and_oversized_file(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $invalidFile = UploadedFile::fake()->create('script.txt', 10, 'text/plain');
        $this->actingAs($user)->post(route('surat-masuk.store'), [
            'nomor_surat' => '011/SM/2026',
            'perihal' => 'Uji File Salah',
            'pengirim' => 'Pengirim',
            'tanggal_surat' => '2026-12-01',
            'tanggal_diterima' => '2026-12-02',
            'jenis_surat' => 'Surat Dinas',
            'sifat_surat' => 'Biasa',
            'status' => 'Diterima',
            'file_surat' => $invalidFile,
        ])->assertSessionHasErrors('file_surat');

        $oversizedFile = UploadedFile::fake()->create('besar.pdf', 6000, 'application/pdf');
        $this->actingAs($user)->post(route('surat-masuk.store'), [
            'nomor_surat' => '012/SM/2026',
            'perihal' => 'Uji File Besar',
            'pengirim' => 'Pengirim',
            'tanggal_surat' => '2026-12-01',
            'tanggal_diterima' => '2026-12-02',
            'jenis_surat' => 'Surat Dinas',
            'sifat_surat' => 'Biasa',
            'status' => 'Diterima',
            'file_surat' => $oversizedFile,
        ])->assertSessionHasErrors('file_surat');

        $this->assertDatabaseCount('surat_masuk', 0);
    }

    public function test_search_and_filter_surat_masuk(): void
    {
        $user = User::factory()->create();

        SuratMasuk::create([
            'user_id' => $user->id,
            'nomor_surat' => '111/DISDIK/2026',
            'perihal' => 'Pemberitahuan Ujian',
            'pengirim' => 'Dinas Pendidikan',
            'tanggal_surat' => '2026-11-10',
            'tanggal_diterima' => '2026-11-11',
            'jenis_surat' => 'Surat Pemberitahuan',
            'sifat_surat' => 'Penting',
            'status' => 'Diterima',
            'file_surat' => 'surat_masuk/a.pdf',
        ]);

        SuratMasuk::create([
            'user_id' => $user->id,
            'nomor_surat' => '222/PUSKESMAS/2026',
            'perihal' => 'Jadwal Imunisasi',
            'pengirim' => 'Puskesmas Kecamatan',
            'tanggal_surat' => '2026-12-01',
            'tanggal_diterima' => '2026-12-02',
            'jenis_surat' => 'Surat Edaran',
            'sifat_surat' => 'Biasa',
            'status' => 'Selesai',
            'file_surat' => 'surat_masuk/b.pdf',
        ]);

        // Search by pengirim
        $this->actingAs($user)->get(route('surat-masuk.index', ['q' => 'Puskesmas']))
            ->assertOk()
            ->assertSee('222/PUSKESMAS/2026')
            ->assertDontSee('111/DISDIK/2026');

        // Filter by jenis_surat & date range
        $this->actingAs($user)->get(route('surat-masuk.index', [
            'jenis_surat' => 'Surat Pemberitahuan',
            'tanggal_dari' => '2026-11-01',
            'tanggal_sampai' => '2026-11-30',
        ]))
            ->assertOk()
            ->assertSee('111/DISDIK/2026')
            ->assertDontSee('222/PUSKESMAS/2026');
    }
}
