<?php

namespace Tests\Feature;

use App\Models\DokumenGuru;
use App\Models\Guru;
use App\Models\PengumpulanDokumen;
use App\Models\PersyaratanDokumen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GuruUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_upload_replace_view_own_document_and_cannot_access_other_guru_document(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $guruUser1 = User::factory()->guru()->create(['name' => 'Guru Satu']);
        $guru1 = Guru::create(['user_id' => $guruUser1->id, 'nama' => 'Guru Satu', 'nip' => '1001']);

        $guruUser2 = User::factory()->guru()->create(['name' => 'Guru Dua']);
        $guru2 = Guru::create(['user_id' => $guruUser2->id, 'nama' => 'Guru Dua', 'nip' => '1002']);

        $pengumpulan = PengumpulanDokumen::create([
            'nama_pengumpulan' => 'Administrasi 2027',
            'deskripsi' => 'Lengkapi berkas',
            'tanggal_mulai' => now()->subDay()->toDateString(),
            'tanggal_akhir' => now()->addDays(10)->toDateString(),
            'status' => 'aktif',
            'target_mode' => 'tertentu',
            'created_by' => $admin->id,
        ]);
        $pengumpulan->targetGuru()->attach([$guru1->id]);

        $reqPdfOnly = PersyaratanDokumen::create([
            'pengumpulan_dokumen_id' => $pengumpulan->id,
            'nama_dokumen' => 'Ijazah Terakhir',
            'wajib' => true,
            'format_file' => 'pdf',
            'maksimal_ukuran' => 1024,
        ]);

        // Guru 2 is NOT targeted -> 403
        $this->actingAs($guruUser2)
            ->get(route('guru.pengumpulan.show', $pengumpulan))
            ->assertForbidden();

        // Guru 1 uploads wrong file format (jpg instead of pdf)
        $wrongFile = UploadedFile::fake()->image('ijazah.jpg');
        $this->actingAs($guruUser1)
            ->post(route('guru.pengumpulan.upload', [$pengumpulan, $reqPdfOnly]), [
                'file' => $wrongFile,
            ])
            ->assertSessionHasErrors('file');

        // Guru 1 uploads valid PDF
        $pdf1 = UploadedFile::fake()->create('ijazah_asli.pdf', 300, 'application/pdf');
        $this->actingAs($guruUser1)
            ->post(route('guru.pengumpulan.upload', [$pengumpulan, $reqPdfOnly]), [
                'file' => $pdf1,
            ])
            ->assertRedirect(route('guru.pengumpulan.show', $pengumpulan));

        $dokumen = DokumenGuru::firstOrFail();
        $firstPath = $dokumen->file_path;
        $this->assertEquals('menunggu', $dokumen->status);
        $this->assertEquals('ijazah_asli.pdf', $dokumen->nama_file_asli);
        Storage::disk('local')->assertExists($firstPath);
        Storage::disk('public')->assertMissing($firstPath);

        // Guru 1 can view/download own document; Guru 2 CANNOT
        $this->actingAs($guruUser1)->get(route('guru.dokumen.preview', $dokumen))->assertOk();
        $this->actingAs($guruUser1)->get(route('guru.dokumen.download', $dokumen))->assertOk();
        $this->actingAs($guruUser2)->get(route('guru.dokumen.preview', $dokumen))->assertForbidden();
        $this->actingAs($guruUser2)->get(route('guru.dokumen.download', $dokumen))->assertForbidden();

        // Simulate rejection -> Guru 1 replaces document -> old file deleted, status reset to menunggu
        $dokumen->update([
            'status' => 'ditolak',
            'catatan_admin' => 'Scan buram',
        ]);

        $pdf2 = UploadedFile::fake()->create('ijazah_jelas.pdf', 400, 'application/pdf');
        $this->actingAs($guruUser1)
            ->post(route('guru.pengumpulan.upload', [$pengumpulan, $reqPdfOnly]), [
                'file' => $pdf2,
            ])
            ->assertRedirect(route('guru.pengumpulan.show', $pengumpulan));

        $dokumen->refresh();
        $this->assertEquals('menunggu', $dokumen->status);
        $this->assertNull($dokumen->catatan_admin);
        Storage::disk('local')->assertMissing($firstPath);
        Storage::disk('local')->assertExists($dokumen->file_path);

        // Simulate approval -> Guru 1 CANNOT replace approved document
        $dokumen->update(['status' => 'disetujui']);
        $pdf3 = UploadedFile::fake()->create('ijazah_lain.pdf', 200, 'application/pdf');
        $this->actingAs($guruUser1)
            ->post(route('guru.pengumpulan.upload', [$pengumpulan, $reqPdfOnly]), [
                'file' => $pdf3,
            ])
            ->assertForbidden();

        // Dashboard, Riwayat, and Profil render cleanly
        $this->actingAs($guruUser1)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Guru Satu')
            ->assertSee('100%');

        $this->actingAs($guruUser1)->get(route('guru.riwayat'))
            ->assertOk()
            ->assertSee('ijazah_jelas.pdf');

        $this->actingAs($guruUser1)->put(route('guru.profil.update'), [
            'nama' => 'Guru Satu, S.Pd.',
            'email' => $guruUser1->email,
        ])->assertRedirect(route('guru.profil.edit'));
        $this->assertEquals('Guru Satu, S.Pd.', $guru1->fresh()->nama);
    }
}
