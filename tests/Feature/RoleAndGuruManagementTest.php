<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAndGuruManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_cannot_access_admin_surat_or_guru_management_routes(): void
    {
        $guruUser = User::factory()->guru()->create();
        Guru::create([
            'user_id' => $guruUser->id,
            'nama' => $guruUser->name,
            'nip' => '198001012010011001',
        ]);

        $this->actingAs($guruUser)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Guru');

        $this->actingAs($guruUser)->get(route('surat-masuk.index'))->assertForbidden();
        $this->actingAs($guruUser)->get(route('surat-keluar.index'))->assertForbidden();
        $this->actingAs($guruUser)->get(route('laporan.index'))->assertForbidden();
        $this->actingAs($guruUser)->get(route('admin.guru.index'))->assertForbidden();
    }

    public function test_inactive_guru_cannot_login_and_is_logged_out_on_middleware(): void
    {
        $guruUser = User::factory()->guru()->inactive()->create([
            'email' => 'nonaktif@sekolah.sch.id',
            'password' => Hash::make('password123'),
        ]);
        Guru::create([
            'user_id' => $guruUser->id,
            'nama' => 'Guru Nonaktif',
        ]);

        $this->post('/login', [
            'email' => 'nonaktif@sekolah.sch.id',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($guruUser)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_can_crud_toggle_status_and_reset_password_for_guru(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Store
        $this->actingAs($admin)->post(route('admin.guru.store'), [
            'nama' => 'Siti Aminah, S.Pd.',
            'nip' => '198902022015022001',
            'email' => 'siti@sekolah.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_active' => '1',
        ])->assertRedirect(route('admin.guru.index'));

        $guru = Guru::where('nip', '198902022015022001')->firstOrFail();
        $this->assertEquals('guru', $guru->user->role);
        $this->assertTrue($guru->user->is_active);

        // Update
        $this->actingAs($admin)->put(route('admin.guru.update', $guru), [
            'nama' => 'Siti Aminah, M.Pd.',
            'nip' => '198902022015022001',
            'email' => 'siti.aminah@sekolah.sch.id',
            'is_active' => '1',
        ])->assertRedirect(route('admin.guru.index'));

        $guru->refresh();
        $this->assertEquals('Siti Aminah, M.Pd.', $guru->nama);
        $this->assertEquals('siti.aminah@sekolah.sch.id', $guru->user->email);

        // Toggle status
        $this->actingAs($admin)->patch(route('admin.guru.toggle-status', $guru))
            ->assertRedirect(route('admin.guru.index'));
        $this->assertFalse($guru->user->fresh()->is_active);

        // Reset password
        $this->actingAs($admin)->patch(route('admin.guru.reset-password', $guru), [
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertRedirect(route('admin.guru.index'));
        $this->assertTrue(Hash::check('baru12345', $guru->user->fresh()->password));

        // Delete
        $userId = $guru->user_id;
        $this->actingAs($admin)->delete(route('admin.guru.destroy', $guru))
            ->assertRedirect(route('admin.guru.index'));
        $this->assertDatabaseMissing('guru', ['id' => $guru->id]);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }
}
