<?php

namespace Tests\Feature;

use App\Models\MasterAjang;
use App\Models\PengajuanPrestasi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SimantapFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_portal_and_qr_verification_are_accessible(): void
    {
        $this->get('/')->assertOk()->assertSee('SIMANTAP');
        $this->get('/tentang')->assertOk()->assertSee('5 Tahapan Alur Kerja Sistem');
        $this->get('/kurasi-ajang?tiket=SIM-2026-DEMO01')->assertOk()->assertSee('SIM-2026-DEMO01');
        $this->get('/klasemen')->assertOk()->assertSee('Klasemen');
        $this->get('/verifikasi/SIM-2026-DEMO01')
            ->assertOk()
            ->assertSee('SERTIFIKAT ASLI & TERKURASI', false)
            ->assertSee('KR-2026-0041');
    }

    public function test_user_can_login_with_nomor_induk(): void
    {
        $response = $this->post('/login', [
            'nomor_induk' => '0091234567',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_full_end_to_end_prestasi_curation_and_simt_flow(): void
    {
        Storage::fake('public');

        $siswa = User::where('nomor_induk', '0091234567')->firstOrFail();
        $siswaLain = User::where('nomor_induk', '0091234568')->firstOrFail();
        $pembina = User::where('nomor_induk', '198503152010012003')->firstOrFail();
        $kurator = User::where('nomor_induk', '197805122003121002')->firstOrFail();
        $admin = User::where('nomor_induk', '198001012005011001')->firstOrFail();
        $ajang = MasterAjang::firstOrFail();

        // 1. Siswa mengajukan prestasi + upload sertifikat
        $this->actingAs($siswa)->post('/siswa/prestasi', [
            'ajang_mode' => 'pilih',
            'ajang_id' => $ajang->id,
            'cabang_lomba' => 'IPA Terpadu',
            'capaian' => 'Juara 1',
            'kepesertaan' => 'Individu',
            'tanggal_sertifikat' => now()->format('Y-m-d'),
            'file_sertifikat' => UploadedFile::fake()->create('sertifikat.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $prestasi = PengajuanPrestasi::where('cabang_lomba', 'IPA Terpadu')->firstOrFail();
        $this->assertEquals(PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA, $prestasi->status_kurasi);

        // 2. Proteksi Policy: siswa lain tidak bisa melihat atau mengubah pengajuan ini
        $this->actingAs($siswaLain)->get("/siswa/prestasi/{$prestasi->id}")->assertForbidden();
        $this->actingAs($siswaLain)->get("/siswa/prestasi/{$prestasi->id}/edit")->assertForbidden();

        // 3. Pembina meneruskan ke kurator
        $this->actingAs($pembina)->post("/verifikasi/{$prestasi->id}/proses", [
            'aksi' => 'teruskan_kurator',
            'catatan' => 'Berkas lengkap.',
        ])->assertRedirect();

        $this->assertEquals(PengajuanPrestasi::STATUS_MENUNGGU_KURATOR, $prestasi->fresh()->status_kurasi);

        // 4. Kurator menyetujui (terkurasi)
        $this->actingAs($kurator)->post("/verifikasi/{$prestasi->id}/proses", [
            'aksi' => 'terkurasi',
            'poin' => 53,
            'catatan' => 'Disetujui kurator.',
        ])->assertRedirect();

        $this->assertEquals(PengajuanPrestasi::STATUS_TERKURASI, $prestasi->fresh()->status_kurasi);

        // 5. Muncul di pencarian publik & halaman verifikasi QR Code
        $this->get('/?q=IPA+Terpadu')->assertOk()->assertSee('IPA Terpadu');
        $this->get("/verifikasi/{$prestasi->kode_tiket}")->assertOk()->assertSee('SERTIFIKAT ASLI & TERKURASI', false);

        // 6. Cetak CV PDF berhasil
        $this->actingAs($siswa)->get('/siswa/prestasi/cetak-cv')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // 7. Operator menandai sinkron SIMT
        $this->actingAs($admin)->post("/admin/simt/{$prestasi->id}", [
            'nomor_registrasi_kr' => 'KR-2026-9999',
            'status_nasional' => 'terdaftar',
        ])->assertRedirect();

        $this->assertDatabaseHas('sinkron_simt', [
            'pengajuan_id' => $prestasi->id,
            'nomor_registrasi_kr' => 'KR-2026-9999',
            'status_nasional' => 'terdaftar',
        ]);
    }
}
