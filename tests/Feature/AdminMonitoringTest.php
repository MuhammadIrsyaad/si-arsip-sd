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

class AdminMonitoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_monitoring_filters_sorts_and_verifies_documents(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'admin']);
        $guruUserA = User::factory()->guru()->create(['name' => 'Andi Wijaya']);
        $guruA = Guru::create(['user_id' => $guruUserA->id, 'nama' => 'Andi Wijaya', 'nip' => '1001']);

        $guruUserB = User::factory()->guru()->create(['name' => 'Budi Santoso']);
        $guruB = Guru::create(['user_id' => $guruUserB->id, 'nama' => 'Budi Santoso', 'nip' => '1002']);

        $pengumpulan = PengumpulanDokumen::create([
            'nama_pengumpulan' => 'Administrasi Guru 2027',
            'tanggal_mulai' => now()->subDay()->toDateString(),
            'tanggal_akhir' => now()->addDays(10)->toDateString(),
            'status' => 'aktif',
            'target_mode' => 'semua',
            'created_by' => $admin->id,
        ]);

        $req1 = PersyaratanDokumen::create([
            'pengumpulan_dokumen_id' => $pengumpulan->id,
            'nama_dokumen' => 'Ijazah Terakhir',
            'wajib' => true,
            'format_file' => 'pdf',
            'maksimal_ukuran' => 2048,
        ]);

        $req2 = PersyaratanDokumen::create([
            'pengumpulan_dokumen_id' => $pengumpulan->id,
            'nama_dokumen' => 'KTP',
            'wajib' => true,
            'format_file' => 'pdf,jpg,jpeg,png',
            'maksimal_ukuran' => 2048,
        ]);

        // Guru A uploads both (100%)
        $this->actingAs($guruUserA)->post(route('guru.pengumpulan.upload', [$pengumpulan, $req1]), [
            'file' => UploadedFile::fake()->create('andi_ijazah.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $this->actingAs($guruUserA)->post(route('guru.pengumpulan.upload', [$pengumpulan, $req2]), [
            'file' => UploadedFile::fake()->image('andi_ktp.jpg'),
        ])->assertRedirect();

        // Guru B uploads 0 (0%)

        // Monitoring index shows both teachers and percentages
        $this->actingAs($admin)->get(route('admin.monitoring.index', ['pengumpulan_id' => $pengumpulan->id]))
            ->assertOk()
            ->assertSee('Andi Wijaya')
            ->assertSee('100%')
            ->assertSee('Budi Santoso')
            ->assertSee('0%');

        // Filter: lengkap -> only Andi
        $this->actingAs($admin)->get(route('admin.monitoring.index', [
            'pengumpulan_id' => $pengumpulan->id,
            'status_pengumpulan' => 'lengkap',
        ]))
            ->assertOk()
            ->assertSee('Andi Wijaya')
            ->assertDontSee('Budi Santoso');

        // Search: Budi -> only Budi
        $this->actingAs($admin)->get(route('admin.monitoring.index', [
            'pengumpulan_id' => $pengumpulan->id,
            'q' => 'Budi',
        ]))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Andi Wijaya');

        $doc1 = DokumenGuru::where('guru_id', $guruA->id)->where('persyaratan_dokumen_id', $req1->id)->firstOrFail();
        $doc2 = DokumenGuru::where('guru_id', $guruA->id)->where('persyaratan_dokumen_id', $req2->id)->firstOrFail();

        // Admin detail, preview, download
        $this->actingAs($admin)->get(route('admin.monitoring.show', [$pengumpulan, $guruA]))
            ->assertOk()
            ->assertSee('andi_ijazah.pdf');
        $this->actingAs($admin)->get(route('admin.monitoring.dokumen.preview', $doc1))->assertOk();
        $this->actingAs($admin)->get(route('admin.monitoring.dokumen.download', $doc1))->assertOk();

        // Reject without reason fails validation
        $this->actingAs($admin)->patch(route('admin.monitoring.dokumen.verify', $doc2), [
            'status' => 'ditolak',
            'catatan_admin' => '',
        ])->assertSessionHasErrors('catatan_admin');

        // Reject with reason succeeds
        $this->actingAs($admin)->patch(route('admin.monitoring.dokumen.verify', $doc2), [
            'status' => 'ditolak',
            'catatan_admin' => 'Foto KTP terpotong di bagian sudut',
        ])->assertRedirect(route('admin.monitoring.show', [$pengumpulan, $guruA]));

        $doc2->refresh();
        $this->assertEquals('ditolak', $doc2->status);
        $this->assertEquals('Foto KTP terpotong di bagian sudut', $doc2->catatan_admin);
        $this->assertEquals($admin->id, $doc2->diperiksa_oleh);

        // Teacher sees rejection reason and replaces file
        $this->actingAs($guruUserA)->get(route('guru.pengumpulan.show', $pengumpulan))
            ->assertOk()
            ->assertSee('Foto KTP terpotong di bagian sudut');

        $this->actingAs($guruUserA)->post(route('guru.pengumpulan.upload', [$pengumpulan, $req2]), [
            'file' => UploadedFile::fake()->image('andi_ktp_baru.jpg'),
        ])->assertRedirect();

        $this->assertEquals('menunggu', $doc2->fresh()->status);

        // Admin approves both
        $this->actingAs($admin)->patch(route('admin.monitoring.dokumen.verify', $doc1), ['status' => 'disetujui'])->assertRedirect();
        $this->actingAs($admin)->patch(route('admin.monitoring.dokumen.verify', $doc2), ['status' => 'disetujui'])->assertRedirect();

        $this->assertEquals('disetujui', $doc1->fresh()->status);
        $this->assertEquals('disetujui', $doc2->fresh()->status);

        // Guru cannot access admin monitoring routes
        $this->actingAs($guruUserA)->get(route('admin.monitoring.index'))->assertForbidden();
        $this->actingAs($guruUserA)->get(route('admin.monitoring.dokumen.download', $doc1))->assertForbidden();
    }
}
