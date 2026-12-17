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
        $this->get('/klasemen')
            ->assertOk()
            ->assertSee('Klasemen Perolehan Medali')
            ->assertSee('Sebaran Prestasi per Tahun')
            ->assertSee('Tahun 2026')
            ->assertDontSee('Peringkat Poin Talenta Siswa')
            ->assertDontSee('Sebaran Prestasi per Jenjang Kelas');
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
            'rumpun_talenta' => 'Sains, Riset, dan Inovasi',
            'kategori_kurasi' => 'Terkurasi Sekolah',
            'jenis_ajang' => 'Ajang Kompetisi',
            'tingkat_prestasi' => 'Kabupaten',
            'pembagian_lomba' => 'Murid / Peserta Didik / Siswa',
            'capaian' => 'Juara 1',
            'kepesertaan' => 'Individu',
            'tanggal_sertifikat' => now()->format('Y-m-d'),
            'file_sertifikat' => UploadedFile::fake()->create('sertifikat.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $prestasi = PengajuanPrestasi::where('cabang_lomba', 'IPA Terpadu')->firstOrFail();
        $this->assertEquals(PengajuanPrestasi::STATUS_MENUNGGU_PEMBINA, $prestasi->status_kurasi);
        $this->assertEquals(PengajuanPrestasi::KURASI_SEKOLAH, $prestasi->kategori_kurasi);

        // 2. Proteksi Policy & Route Berkas: siswa lain tidak bisa melihat, mengubah, atau mengunduh berkas pengajuan ini
        $this->actingAs($siswaLain)->get("/siswa/prestasi/{$prestasi->id}")->assertForbidden();
        $this->actingAs($siswaLain)->get("/siswa/prestasi/{$prestasi->id}/edit")->assertForbidden();
        $this->actingAs($siswaLain)->get("/berkas/{$prestasi->id}/sertifikat")->assertForbidden();

        // Pemilik dan Admin bisa mengakses route berkas
        $this->actingAs($siswa)->get("/berkas/{$prestasi->id}/sertifikat")->assertOk();
        $this->actingAs($admin)->get("/berkas/{$prestasi->id}/sertifikat")->assertOk();

        // Pembina menerima notifikasi pengajuan baru
        $this->assertGreaterThan(0, $pembina->unreadNotifications()->count());

        // 3. Admin / Pembina dapat membuka halaman Periksa (/verifikasi/{id}) dan meneruskan ke kurator
        $this->actingAs($admin)->get("/verifikasi/{$prestasi->id}")
            ->assertOk()
            ->assertSee('Pemeriksaan Berkas');

        $this->actingAs($pembina)->post("/verifikasi/{$prestasi->id}/proses", [
            'aksi' => 'teruskan_kurator',
            'catatan' => 'Berkas lengkap.',
        ])->assertRedirect();

        $this->assertEquals(PengajuanPrestasi::STATUS_MENUNGGU_KURATOR, $prestasi->fresh()->status_kurasi);
        $this->assertGreaterThan(0, $kurator->unreadNotifications()->count());

        // 4. Kurator menyetujui (terkurasi)
        $this->actingAs($kurator)->post("/verifikasi/{$prestasi->id}/proses", [
            'aksi' => 'terkurasi',
            'catatan' => 'Disetujui kurator.',
        ])->assertRedirect();

        $this->assertEquals(PengajuanPrestasi::STATUS_TERKURASI, $prestasi->fresh()->status_kurasi);
        $this->assertGreaterThan(0, $siswa->unreadNotifications()->count());

        // Siswa dapat menandai notifikasi telah dibaca
        $notif = $siswa->unreadNotifications()->firstOrFail();
        $this->actingAs($siswa)->get("/notifikasi/{$notif->id}/baca")->assertRedirect();
        $this->assertNotNull($notif->fresh()->read_at);

        // 5. Muncul di pencarian publik (termasuk filter pembagian & rumpun) & halaman verifikasi QR Code
        $this->get('/?q=IPA+Terpadu')->assertOk()->assertSee('IPA Terpadu');
        $this->get('/?bidang='.urlencode('Sains, Riset, dan Inovasi').'&pembagian='.urlencode('Murid / Peserta Didik / Siswa'))
            ->assertOk()
            ->assertSee('IPA Terpadu');
        $this->get('/klasemen?pembagian='.urlencode('Murid / Peserta Didik / Siswa'))
            ->assertOk()
            ->assertSee('Aulia Rahman');
        $this->get("/verifikasi/{$prestasi->kode_tiket}")->assertOk()->assertSee('SERTIFIKAT ASLI & TERKURASI', false);

        // 6. Cetak CV PDF berhasil
        $this->actingAs($siswa)->get('/siswa/prestasi/cetak-cv')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // 7. Operator menandai sinkron SIMT -> kategori_kurasi otomatis menjadi Terkurasi Puspresnas
        $this->actingAs($admin)->post("/admin/simt/{$prestasi->id}", [
            'nomor_registrasi_kr' => 'KR-2026-9999',
            'status_nasional' => 'terdaftar',
        ])->assertRedirect();

        $this->assertDatabaseHas('sinkron_simt', [
            'pengajuan_id' => $prestasi->id,
            'nomor_registrasi_kr' => 'KR-2026-9999',
            'status_nasional' => 'terdaftar',
        ]);
        $this->assertEquals(PengajuanPrestasi::KURASI_PUSPRESNAS, $prestasi->fresh()->kategori_kurasi);
    }

    public function test_siswa_can_submit_team_prestasi_with_all_new_fields(): void
    {
        Storage::fake('public');

        $siswa = User::where('nomor_induk', '0091234567')->firstOrFail();
        $ajang = MasterAjang::firstOrFail();

        $this->actingAs($siswa)->get('/siswa/prestasi/ajukan')
            ->assertOk()
            ->assertSee('Sains, Riset, dan Inovasi')
            ->assertSee('Olahraga dan Ketangkasan')
            ->assertSee('Seni Budaya')
            ->assertSee('Bahasa dan Sastra')
            ->assertSee('Keagamaan')
            ->assertSee('Ajang Talenta Kemendikdasmen')
            ->assertSee('Terkurasi Puspresnas')
            ->assertSee('Terkurasi Sekolah')
            ->assertSee('Kecamatan/Komisariat')
            ->assertSee('Regional')
            ->assertSee('Juara Harapan / Penghargaan Khusus / Honorable Mention')
            ->assertSee('Semi Finalis')
            ->assertSee('Kualifikasi')
            ->assertSee('Kepala Sekolah')
            ->assertSee('Tenaga Pendidik / Tenaga Kependidikan');

        // Validasi: Beregu/Tim wajib mengisi ketua_tim
        $this->actingAs($siswa)->post('/siswa/prestasi', [
            'ajang_mode' => 'pilih',
            'ajang_id' => $ajang->id,
            'cabang_lomba' => 'Cerdas Cermat',
            'rumpun_talenta' => 'Bahasa dan Sastra',
            'kategori_kurasi' => 'Terkurasi Sekolah',
            'jenis_ajang' => 'Non Kompetisi',
            'tingkat_prestasi' => 'Regional',
            'pembagian_lomba' => 'Murid / Peserta Didik / Siswa',
            'capaian' => 'Juara Harapan / Penghargaan Khusus / Honorable Mention',
            'capaian_khusus' => 'Honorable Mention',
            'kepesertaan' => 'Beregu/Tim',
            'ketua_tim' => '',
            'tanggal_sertifikat' => now()->format('Y-m-d'),
            'file_sertifikat' => UploadedFile::fake()->create('sertifikat.pdf', 120, 'application/pdf'),
        ])->assertSessionHasErrors('ketua_tim');

        // Submit lengkap dengan ketua tim & anggota tim
        $this->actingAs($siswa)->post('/siswa/prestasi', [
            'ajang_mode' => 'pilih',
            'ajang_id' => $ajang->id,
            'cabang_lomba' => 'Cerdas Cermat Tim',
            'rumpun_talenta' => 'Bahasa dan Sastra',
            'kategori_kurasi' => 'Terkurasi Sekolah',
            'jenis_ajang' => 'Non Kompetisi',
            'tingkat_prestasi' => 'Regional',
            'pembagian_lomba' => 'Murid / Peserta Didik / Siswa',
            'capaian' => 'Juara Harapan / Penghargaan Khusus / Honorable Mention',
            'capaian_khusus' => 'Honorable Mention',
            'kepesertaan' => 'Beregu/Tim',
            'ketua_tim' => 'Aulia Rahman',
            'anggota_tim' => ['Budi Santoso', 'Citra Dewi', ''],
            'tanggal_sertifikat' => now()->format('Y-m-d'),
            'file_sertifikat' => UploadedFile::fake()->create('sertifikat-tim.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $prestasi = PengajuanPrestasi::where('cabang_lomba', 'Cerdas Cermat Tim')->firstOrFail();

        $this->assertEquals('Beregu/Tim', $prestasi->kepesertaan);
        $this->assertEquals('Aulia Rahman', $prestasi->ketua_tim);
        $this->assertEquals(['Budi Santoso', 'Citra Dewi'], $prestasi->anggota_tim);
        $this->assertEquals('Bahasa dan Sastra', $prestasi->rumpun_talenta);
        $this->assertEquals('Terkurasi Sekolah', $prestasi->kategori_kurasi);
        $this->assertEquals('Non Kompetisi', $prestasi->jenis_ajang);
        $this->assertEquals('Regional', $prestasi->tingkat_prestasi);
        $this->assertEquals('Murid / Peserta Didik / Siswa', $prestasi->pembagian_lomba);
        $this->assertEquals('Honorable Mention', $prestasi->capaian);
    }

    public function test_team_member_auto_linking_and_admin_user_management_and_delete(): void
    {
        Storage::fake('public');

        $siswa = User::where('nomor_induk', '0091234567')->firstOrFail();
        $anggotaSiswa = User::where('nomor_induk', '0091234568')->firstOrFail();
        $kurator = User::where('nomor_induk', '197805122003121002')->firstOrFail();
        $admin = User::where('nomor_induk', '198001012005011001')->firstOrFail();
        $ajang = MasterAjang::firstOrFail();

        // Submit tim dengan nama anggota terdaftar (Nabila Putri Maharani)
        $this->actingAs($siswa)->post('/siswa/prestasi', [
            'ajang_mode' => 'pilih',
            'ajang_id' => $ajang->id,
            'cabang_lomba' => 'Robotika Tim',
            'rumpun_talenta' => 'Sains, Riset, dan Inovasi',
            'kategori_kurasi' => 'Terkurasi Sekolah',
            'jenis_ajang' => 'Ajang Kompetisi',
            'tingkat_prestasi' => 'Nasional',
            'pembagian_lomba' => 'Murid / Peserta Didik / Siswa',
            'capaian' => 'Juara 1',
            'kepesertaan' => 'Beregu/Tim',
            'ketua_tim' => $siswa->nama_lengkap,
            'anggota_tim' => [$anggotaSiswa->nama_lengkap],
            'tanggal_sertifikat' => now()->format('Y-m-d'),
            'file_sertifikat' => UploadedFile::fake()->create('sertifikat-robotika.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $prestasi = PengajuanPrestasi::where('cabang_lomba', 'Robotika Tim')->firstOrFail();

        // Anggota tim otomatis tertaut & dapat mengakses detail serta berkas
        $this->assertTrue($prestasi->anggotaUsers()->where('users.id', $anggotaSiswa->id)->exists());
        $this->actingAs($anggotaSiswa)->get("/siswa/prestasi/{$prestasi->id}")->assertOk();
        $this->actingAs($anggotaSiswa)->get("/berkas/{$prestasi->id}/sertifikat")->assertOk();

        // Kurator menyetujui -> anggota tim juga menerima notifikasi & masuk CV anggota
        $this->actingAs($kurator)->post("/verifikasi/{$prestasi->id}/proses", [
            'aksi' => 'terkurasi',
        ])->assertRedirect();
        $this->assertGreaterThan(0, $anggotaSiswa->unreadNotifications()->count());

        $this->actingAs($anggotaSiswa)->get('/siswa/prestasi/cetak-cv')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Siswa dapat menghapus pengajuan yang belum terkurasi
        $this->actingAs($siswa)->post('/siswa/prestasi', [
            'ajang_mode' => 'pilih',
            'ajang_id' => $ajang->id,
            'cabang_lomba' => 'Draft Hapus',
            'rumpun_talenta' => 'Keagamaan',
            'kategori_kurasi' => 'Terkurasi Sekolah',
            'jenis_ajang' => 'Non Ajang',
            'tingkat_prestasi' => 'Kecamatan/Komisariat',
            'pembagian_lomba' => 'Murid / Peserta Didik / Siswa',
            'capaian' => 'Finalis',
            'kepesertaan' => 'Individu',
            'tanggal_sertifikat' => now()->format('Y-m-d'),
            'file_sertifikat' => UploadedFile::fake()->create('draft.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $draft = PengajuanPrestasi::where('cabang_lomba', 'Draft Hapus')->firstOrFail();
        $this->actingAs($siswa)->delete("/siswa/prestasi/{$draft->id}")->assertRedirect('/siswa/prestasi');
        $this->assertDatabaseMissing('pengajuan_prestasi', ['id' => $draft->id]);

        // Admin CRUD akun (Guru/Pembina)
        $this->actingAs($admin)->post('/admin/users', [
            'nomor_induk' => '199101012020011009',
            'nama_lengkap' => 'Guru Baru, S.Pd.',
            'role' => 'pembina',
            'kelas' => 'Pembina Bahasa',
            'bidang_minat' => 'Bahasa dan Sastra',
        ])->assertRedirect();

        $guru = User::where('nomor_induk', '199101012020011009')->firstOrFail();
        $this->assertTrue($guru->hasRole('pembina'));

        $this->actingAs($admin)->put("/admin/users/{$guru->id}", [
            'nomor_induk' => '199101012020011009',
            'nama_lengkap' => 'Guru Baru Update, M.Pd.',
            'role' => 'kurator',
            'kelas' => 'Wakasek',
        ])->assertRedirect();

        $this->assertTrue($guru->fresh()->hasRole('kurator'));
        $this->assertSame('Guru Baru Update, M.Pd.', $guru->fresh()->nama_lengkap);

        $this->actingAs($admin)->delete("/admin/users/{$guru->id}")->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $guru->id]);
    }
}
