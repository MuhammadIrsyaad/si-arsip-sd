<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\PengumpulanDokumen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPengumpulanTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_edit_toggle_and_delete_pengumpulan_with_dynamic_persyaratan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $guruUser1 = User::factory()->guru()->create();
        $guru1 = Guru::create(['user_id' => $guruUser1->id, 'nama' => 'Guru Satu', 'nip' => '111']);
        $guruUser2 = User::factory()->guru()->create();
        $guru2 = Guru::create(['user_id' => $guruUser2->id, 'nama' => 'Guru Dua', 'nip' => '222']);

        // Store with 2 requirements and target guru tertentu
        $this->actingAs($admin)->post(route('admin.pengumpulan.store'), [
            'nama_pengumpulan' => 'Pengumpulan Dokumen 2027',
            'deskripsi' => 'Lengkapi dokumen administrasi.',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_akhir' => '2026-12-31',
            'status' => 'aktif',
            'target_mode' => 'tertentu',
            'guru_ids' => [$guru1->id],
            'persyaratan' => [
                [
                    'nama_dokumen' => 'Ijazah Terakhir',
                    'deskripsi' => 'Scan asli',
                    'wajib' => '1',
                    'formats' => ['pdf', 'jpg'],
                    'maksimal_ukuran' => 2048,
                ],
                [
                    'nama_dokumen' => 'Sertifikat Pendidik',
                    'deskripsi' => 'Jika ada',
                    'wajib' => '0',
                    'formats' => ['pdf'],
                    'maksimal_ukuran' => 5120,
                ],
            ],
        ])->assertRedirect(route('admin.pengumpulan.index'));

        $pengumpulan = PengumpulanDokumen::with('persyaratan', 'targetGuru')->firstOrFail();
        $this->assertCount(2, $pengumpulan->persyaratan);
        $this->assertTrue($pengumpulan->isTargetedFor($guru1));
        $this->assertFalse($pengumpulan->isTargetedFor($guru2));

        // Update: keep first requirement, remove second, add third, switch target to semua
        $firstReqId = $pengumpulan->persyaratan->first()->id;
        $this->actingAs($admin)->put(route('admin.pengumpulan.update', $pengumpulan), [
            'nama_pengumpulan' => 'Pengumpulan Dokumen 2027 Revisi',
            'deskripsi' => 'Updated',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_akhir' => '2027-01-15',
            'status' => 'aktif',
            'target_mode' => 'semua',
            'persyaratan' => [
                [
                    'id' => $firstReqId,
                    'nama_dokumen' => 'Ijazah S1',
                    'deskripsi' => 'Legalisir',
                    'wajib' => '1',
                    'formats' => ['pdf'],
                    'maksimal_ukuran' => 5120,
                ],
                [
                    'nama_dokumen' => 'KTP',
                    'deskripsi' => 'Jelas terbaca',
                    'wajib' => '1',
                    'formats' => ['jpg', 'jpeg', 'png'],
                    'maksimal_ukuran' => 1024,
                ],
            ],
        ])->assertRedirect(route('admin.pengumpulan.index'));

        $pengumpulan->refresh();
        $this->assertEquals('Pengumpulan Dokumen 2027 Revisi', $pengumpulan->nama_pengumpulan);
        $this->assertCount(2, $pengumpulan->persyaratan);
        $this->assertEquals('Ijazah S1', $pengumpulan->persyaratan->first()->nama_dokumen);
        $this->assertTrue($pengumpulan->isTargetedFor($guru2));

        // Toggle status
        $this->actingAs($admin)->patch(route('admin.pengumpulan.toggle-status', $pengumpulan))
            ->assertRedirect(route('admin.pengumpulan.index'));
        $this->assertEquals('nonaktif', $pengumpulan->fresh()->status);

        // Delete
        $this->actingAs($admin)->delete(route('admin.pengumpulan.destroy', $pengumpulan))
            ->assertRedirect(route('admin.pengumpulan.index'));
        $this->assertDatabaseMissing('pengumpulan_dokumen', ['id' => $pengumpulan->id]);
    }

    public function test_guru_cannot_access_admin_pengumpulan_routes(): void
    {
        $guruUser = User::factory()->guru()->create();

        $this->actingAs($guruUser)->get(route('admin.pengumpulan.index'))->assertForbidden();
        $this->actingAs($guruUser)->get(route('admin.pengumpulan.create'))->assertForbidden();
    }
}
