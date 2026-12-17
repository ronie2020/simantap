<?php

namespace Database\Seeders;

use App\Models\LogKurasi;
use App\Models\MasterAjang;
use App\Models\PengajuanPrestasi;
use App\Models\SinkronSimt;
use App\Models\User;
use App\Services\PoinCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = ['siswa', 'pembina', 'kurator', 'admin'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Akun Admin / Operator SIMT
        $admin = User::firstOrCreate(
            ['nomor_induk' => '198001012005011001'],
            [
                'nama_lengkap' => 'Operator SIMT SMPN 3 Lakbok',
                'email' => 'admin@simantap.smpn3lakbok.sch.id',
                'password' => Hash::make('password'),
                'bidang_minat' => null,
            ]
        );
        $admin->syncRoles(['admin']);

        // Akun Kurator (Wakasek Kesiswaan)
        $kurator = User::firstOrCreate(
            ['nomor_induk' => '197805122003121002'],
            [
                'nama_lengkap' => 'Drs. H. Ahmad Suryadi (Wakasek Kesiswaan)',
                'email' => 'kurator@simantap.smpn3lakbok.sch.id',
                'password' => Hash::make('password'),
            ]
        );
        $kurator->syncRoles(['kurator']);

        // Akun Guru Pembina
        $pembinaList = [
            [
                'nomor_induk' => '198503152010012003',
                'nama_lengkap' => 'Siti Aminah, S.Pd. (Pembina Sains)',
                'email' => 'pembina.sains@simantap.smpn3lakbok.sch.id',
                'bidang_minat' => 'Sains',
            ],
            [
                'nomor_induk' => '198709212011011004',
                'nama_lengkap' => 'Budi Santoso, S.Sn. (Pembina Seni)',
                'email' => 'pembina.seni@simantap.smpn3lakbok.sch.id',
                'bidang_minat' => 'Seni',
            ],
            [
                'nomor_induk' => '199002102014021005',
                'nama_lengkap' => 'Rizki Pratama, S.Pd. (Pembina Olahraga)',
                'email' => 'pembina.olahraga@simantap.smpn3lakbok.sch.id',
                'bidang_minat' => 'Olahraga',
            ],
        ];

        $pembinaUsers = [];
        foreach ($pembinaList as $data) {
            $u = User::firstOrCreate(
                ['nomor_induk' => $data['nomor_induk']],
                array_merge($data, ['password' => Hash::make('password')])
            );
            $u->syncRoles(['pembina']);
            $pembinaUsers[] = $u;
        }

        // Akun Siswa Demo
        $siswaList = [
            [
                'nomor_induk' => '0091234567',
                'nama_lengkap' => 'Aulia Rahman',
                'email' => 'aulia@siswa.smpn3lakbok.sch.id',
                'kelas' => '8A',
                'bidang_minat' => 'Sains',
            ],
            [
                'nomor_induk' => '0091234568',
                'nama_lengkap' => 'Nabila Putri Maharani',
                'email' => 'nabila@siswa.smpn3lakbok.sch.id',
                'kelas' => '9B',
                'bidang_minat' => 'Seni',
            ],
            [
                'nomor_induk' => '0091234569',
                'nama_lengkap' => 'Fajar Nugroho',
                'email' => 'fajar@siswa.smpn3lakbok.sch.id',
                'kelas' => '8C',
                'bidang_minat' => 'Olahraga',
            ],
        ];

        $siswaUsers = [];
        foreach ($siswaList as $data) {
            $u = User::firstOrCreate(
                ['nomor_induk' => $data['nomor_induk']],
                array_merge($data, ['password' => Hash::make('password')])
            );
            $u->syncRoles(['siswa']);
            $siswaUsers[] = $u;
        }

        // Master Ajang Resmi Dasar (OSN, O2SN, FLS2N, GSI)
        $ajangList = [
            [
                'nama_ajang' => 'Olimpiade Sains Nasional (OSN)',
                'penyelenggara' => 'Puspresnas / BPTI Kemendikdasmen',
                'bidang' => 'Sains, Riset, dan Inovasi',
                'tingkat' => 'Kabupaten',
                'is_verified' => true,
            ],
            [
                'nama_ajang' => 'Olimpiade Sains Nasional (OSN) Tingkat Provinsi',
                'penyelenggara' => 'Puspresnas / BPTI Kemendikdasmen',
                'bidang' => 'Sains, Riset, dan Inovasi',
                'tingkat' => 'Provinsi',
                'is_verified' => true,
            ],
            [
                'nama_ajang' => 'Festival dan Lomba Seni Siswa Nasional (FLS2N)',
                'penyelenggara' => 'Puspresnas / BPTI Kemendikdasmen',
                'bidang' => 'Seni Budaya',
                'tingkat' => 'Kabupaten',
                'is_verified' => true,
            ],
            [
                'nama_ajang' => 'Olimpiade Olahraga Siswa Nasional (O2SN)',
                'penyelenggara' => 'Puspresnas / BPTI Kemendikdasmen',
                'bidang' => 'Olahraga dan Ketangkasan',
                'tingkat' => 'Provinsi',
                'is_verified' => true,
            ],
            [
                'nama_ajang' => 'Gala Siswa Indonesia (GSI)',
                'penyelenggara' => 'Puspresnas / BPTI Kemendikdasmen',
                'bidang' => 'Olahraga dan Ketangkasan',
                'tingkat' => 'Kecamatan/Komisariat',
                'is_verified' => true,
            ],
        ];

        $ajangModels = [];
        foreach ($ajangList as $a) {
            $ajangModels[] = MasterAjang::firstOrCreate(
                ['nama_ajang' => $a['nama_ajang'], 'tingkat' => $a['tingkat']],
                array_merge($a, ['created_by' => $admin->id])
            );
        }

        // Data contoh prestasi terkurasi untuk demonstrasi halaman publik & QR Code
        if (PengajuanPrestasi::count() === 0) {
            $p1 = PengajuanPrestasi::create([
                'kode_tiket' => 'SIM-2026-DEMO01',
                'user_id' => $siswaUsers[0]->id,
                'ajang_id' => $ajangModels[1]->id,
                'cabang_lomba' => 'Matematika',
                'rumpun_talenta' => 'Sains, Riset, dan Inovasi',
                'kategori_kurasi' => PengajuanPrestasi::KURASI_PUSPRESNAS,
                'jenis_ajang' => 'Ajang Kompetisi',
                'tingkat_prestasi' => $ajangModels[1]->tingkat,
                'pembagian_lomba' => 'Murid / Peserta Didik / Siswa',
                'capaian' => 'Juara 1',
                'kepesertaan' => 'Individu',
                'tanggal_sertifikat' => '2026-08-18',
                'file_sertifikat' => 'sertifikat/demo-osn.pdf',
                'poin' => PoinCalculator::hitung($ajangModels[1]->tingkat, 'Juara 1'),
                'status_kurasi' => PengajuanPrestasi::STATUS_TERKURASI,
            ]);

            LogKurasi::create([
                'pengajuan_id' => $p1->id,
                'kurator_id' => $pembinaUsers[0]->id,
                'status_aksi' => 'diteruskan_kurator',
                'catatan' => 'Sertifikat sesuai data asli.',
            ]);
            LogKurasi::create([
                'pengajuan_id' => $p1->id,
                'kurator_id' => $kurator->id,
                'status_aksi' => 'terkurasi',
                'catatan' => 'Disetujui dan masuk portofolio resmi sekolah.',
            ]);
            SinkronSimt::create([
                'pengajuan_id' => $p1->id,
                'nomor_registrasi_kr' => 'KR-2026-0041',
                'status_nasional' => 'terdaftar',
                'tanggal_sinkron' => now(),
                'operator_id' => $admin->id,
                'catatan' => 'Sudah dilaporkan ke portal SIMT.',
            ]);

            $p2 = PengajuanPrestasi::create([
                'kode_tiket' => 'SIM-2026-DEMO02',
                'user_id' => $siswaUsers[1]->id,
                'ajang_id' => $ajangModels[2]->id,
                'cabang_lomba' => 'Menyanyi Solo',
                'rumpun_talenta' => 'Seni Budaya',
                'kategori_kurasi' => PengajuanPrestasi::KURASI_SEKOLAH,
                'jenis_ajang' => 'Ajang Kompetisi',
                'tingkat_prestasi' => $ajangModels[2]->tingkat,
                'pembagian_lomba' => 'Murid / Peserta Didik / Siswa',
                'capaian' => 'Juara 2',
                'kepesertaan' => 'Individu',
                'tanggal_sertifikat' => '2026-07-12',
                'file_sertifikat' => 'sertifikat/demo-fls2n.pdf',
                'poin' => PoinCalculator::hitung($ajangModels[2]->tingkat, 'Juara 2'),
                'status_kurasi' => PengajuanPrestasi::STATUS_TERKURASI,
            ]);
            LogKurasi::create([
                'pengajuan_id' => $p2->id,
                'kurator_id' => $kurator->id,
                'status_aksi' => 'terkurasi',
                'catatan' => 'Terkurasi.',
            ]);
            SinkronSimt::create([
                'pengajuan_id' => $p2->id,
                'status_nasional' => 'belum_sinkron',
            ]);
        }
    }
}
