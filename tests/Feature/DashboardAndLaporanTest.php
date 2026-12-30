<?php

namespace Tests\Feature;

use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class DashboardAndLaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_accurate_statistics_and_recent_letters(): void
    {
        $user = User::factory()->create();
        $now = now();
        $lastMonth = now()->subMonthNoOverflow();

        SuratMasuk::create([
            'user_id' => $user->id,
            'nomor_surat' => 'SM-NOW-01',
            'perihal' => 'Surat Masuk Bulan Ini',
            'pengirim' => 'Dinas',
            'tanggal_surat' => $now->toDateString(),
            'tanggal_diterima' => $now->toDateString(),
            'jenis_surat' => 'Surat Dinas',
            'sifat_surat' => 'Biasa',
            'status' => 'Diterima',
            'file_surat' => 'surat_masuk/1.pdf',
        ]);

        SuratMasuk::create([
            'user_id' => $user->id,
            'nomor_surat' => 'SM-OLD-01',
            'perihal' => 'Surat Masuk Bulan Lalu',
            'pengirim' => 'Kecamatan',
            'tanggal_surat' => $lastMonth->toDateString(),
            'tanggal_diterima' => $lastMonth->toDateString(),
            'jenis_surat' => 'Surat Edaran',
            'sifat_surat' => 'Biasa',
            'status' => 'Selesai',
            'file_surat' => 'surat_masuk/2.pdf',
        ]);

        SuratKeluar::create([
            'user_id' => $user->id,
            'nomor_surat' => 'SK-NOW-01',
            'perihal' => 'Surat Keluar Bulan Ini',
            'tujuan' => 'Orang Tua',
            'tanggal_surat' => $now->toDateString(),
            'jenis_surat' => 'Surat Edaran',
            'sifat_surat' => 'Biasa',
            'file_surat' => 'surat_keluar/1.pdf',
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalSuratMasuk', 2)
            ->assertViewHas('totalSuratKeluar', 1)
            ->assertViewHas('suratMasukBulanIni', 1)
            ->assertViewHas('suratKeluarBulanIni', 1)
            ->assertSee('SM-NOW-01')
            ->assertSee('SK-NOW-01');
    }

    public function test_laporan_filters_and_exports_valid_xlsx_for_surat_masuk_and_keluar(): void
    {
        $user = User::factory()->create();

        SuratMasuk::create([
            'user_id' => $user->id,
            'nomor_surat' => 'SM-DEC-01',
            'perihal' => 'Undangan Akreditasi',
            'pengirim' => 'BAN-PDM',
            'tanggal_surat' => '2026-12-01',
            'tanggal_diterima' => '2026-12-02',
            'jenis_surat' => 'Surat Undangan',
            'sifat_surat' => 'Penting',
            'status' => 'Diproses',
            'file_surat' => 'surat_masuk/akreditasi.pdf',
            'original_filename' => 'akreditasi.pdf',
        ]);

        SuratMasuk::create([
            'user_id' => $user->id,
            'nomor_surat' => 'SM-NOV-01',
            'perihal' => 'Surat Bulan Lalu',
            'pengirim' => 'Dinas',
            'tanggal_surat' => '2026-11-10',
            'tanggal_diterima' => '2026-11-11',
            'jenis_surat' => 'Surat Dinas',
            'sifat_surat' => 'Biasa',
            'status' => 'Selesai',
            'file_surat' => 'surat_masuk/nov.pdf',
            'original_filename' => 'nov.pdf',
        ]);

        SuratKeluar::create([
            'user_id' => $user->id,
            'nomor_surat' => 'SK-DEC-01',
            'perihal' => 'Surat Keterangan Siswa',
            'tujuan' => 'Instansi Tujuan',
            'tanggal_surat' => '2026-12-05',
            'jenis_surat' => 'Surat Keterangan',
            'sifat_surat' => 'Biasa',
            'file_surat' => 'surat_keluar/sket.pdf',
            'original_filename' => 'sket.pdf',
        ]);

        // Filter laporan masuk
        $this->actingAs($user)->get(route('laporan.index', [
            'jenis_laporan' => 'masuk',
            'tanggal_awal' => '2026-12-01',
            'tanggal_akhir' => '2026-12-31',
            'jenis_surat' => 'Surat Undangan',
        ]))
            ->assertOk()
            ->assertSee('SM-DEC-01')
            ->assertDontSee('SM-NOV-01');

        // Export Surat Masuk .xlsx
        $masukExport = $this->actingAs($user)->get(route('laporan.export', [
            'jenis_laporan' => 'masuk',
            'tanggal_awal' => '2026-12-01',
            'tanggal_akhir' => '2026-12-31',
        ]));
        $masukExport->assertOk();

        $tmpMasuk = tempnam(sys_get_temp_dir(), 'xlsx_masuk_');
        file_put_contents($tmpMasuk, $masukExport->getFile()->getContent());
        $spreadsheetMasuk = IOFactory::load($tmpMasuk);
        $sheetMasuk = $spreadsheetMasuk->getActiveSheet();

        $this->assertEquals('Laporan Surat Masuk', $sheetMasuk->getTitle());
        $this->assertEquals('Nomor Surat', $sheetMasuk->getCell('B1')->getValue());
        $this->assertEquals('SM-DEC-01', $sheetMasuk->getCell('B2')->getValue());
        $this->assertNull($sheetMasuk->getCell('B3')->getValue());
        @unlink($tmpMasuk);

        // Export Surat Keluar .xlsx
        $keluarExport = $this->actingAs($user)->get(route('laporan.export', [
            'jenis_laporan' => 'keluar',
            'jenis_surat' => 'Surat Keterangan',
        ]));
        $keluarExport->assertOk();

        $tmpKeluar = tempnam(sys_get_temp_dir(), 'xlsx_keluar_');
        file_put_contents($tmpKeluar, $keluarExport->getFile()->getContent());
        $spreadsheetKeluar = IOFactory::load($tmpKeluar);
        $sheetKeluar = $spreadsheetKeluar->getActiveSheet();

        $this->assertEquals('Laporan Surat Keluar', $sheetKeluar->getTitle());
        $this->assertEquals('Tujuan', $sheetKeluar->getCell('D1')->getValue());
        $this->assertEquals('SK-DEC-01', $sheetKeluar->getCell('B2')->getValue());
        @unlink($tmpKeluar);
    }

    public function test_laporan_rejects_end_date_earlier_than_start_date(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('laporan.index', [
            'jenis_laporan' => 'masuk',
            'tanggal_awal' => '2026-12-10',
            'tanggal_akhir' => '2026-12-01',
        ]))->assertSessionHasErrors('tanggal_akhir');
    }
}
