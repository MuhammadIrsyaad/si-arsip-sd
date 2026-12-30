<?php

namespace Tests\Feature;

use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/surat-masuk')->assertRedirect(route('login'));
        $this->get('/surat-keluar')->assertRedirect(route('login'));
        $this->get('/laporan')->assertRedirect(route('login'));
        $this->get('/laporan/export')->assertRedirect(route('login'));
    }

    public function test_guest_cannot_preview_or_download_archived_files(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('surat_masuk/rahasia.pdf', '%PDF-1.4 content');
        Storage::disk('local')->put('surat_keluar/keluar.pdf', '%PDF-1.4 content');

        $masuk = SuratMasuk::create([
            'nomor_surat' => '001/SM/2026',
            'perihal' => 'Rahasia',
            'pengirim' => 'Dinas',
            'tanggal_surat' => '2026-12-01',
            'tanggal_diterima' => '2026-12-02',
            'jenis_surat' => 'Surat Dinas',
            'sifat_surat' => 'Rahasia',
            'status' => 'Diterima',
            'file_surat' => 'surat_masuk/rahasia.pdf',
            'original_filename' => 'rahasia.pdf',
        ]);

        $keluar = SuratKeluar::create([
            'nomor_surat' => '001/SK/2026',
            'perihal' => 'Keluar',
            'tujuan' => 'Orang Tua',
            'tanggal_surat' => '2026-12-01',
            'jenis_surat' => 'Surat Edaran',
            'sifat_surat' => 'Biasa',
            'file_surat' => 'surat_keluar/keluar.pdf',
            'original_filename' => 'keluar.pdf',
        ]);

        $this->get(route('surat-masuk.preview', $masuk))->assertRedirect(route('login'));
        $this->get(route('surat-masuk.download', $masuk))->assertRedirect(route('login'));
        $this->get(route('surat-keluar.preview', $keluar))->assertRedirect(route('login'));
        $this->get(route('surat-keluar.download', $keluar))->assertRedirect(route('login'));
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'petugas@sekolah.sch.id',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->post('/login', [
            'email' => 'petugas@sekolah.sch.id',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/login', [
            'email' => 'petugas@sekolah.sch.id',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_uploaded_file_uses_unique_name_and_is_not_stored_in_public_disk(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('dokumen_asli.pdf', 120, 'application/pdf');

        $this->actingAs($user)->post(route('surat-masuk.store'), [
            'nomor_surat' => '100/DISDIK/2026',
            'perihal' => 'Undangan Rapat',
            'pengirim' => 'Dinas Pendidikan',
            'tanggal_surat' => '2026-12-01',
            'tanggal_diterima' => '2026-12-02',
            'jenis_surat' => 'Surat Undangan',
            'sifat_surat' => 'Penting',
            'status' => 'Diterima',
            'file_surat' => $file,
        ])->assertRedirect(route('surat-masuk.index'));

        $surat = SuratMasuk::firstOrFail();
        $this->assertNotEquals('surat_masuk/dokumen_asli.pdf', $surat->file_surat);
        $this->assertEquals('dokumen_asli.pdf', $surat->original_filename);
        Storage::disk('local')->assertExists($surat->file_surat);
        Storage::disk('public')->assertMissing($surat->file_surat);
    }
}
