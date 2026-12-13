<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class SiswaImport implements ToModel, WithHeadingRow, WithValidation
{
    public int $imported = 0;
    public int $skipped = 0;

    public function model(array $row): ?User
    {
        $nisn = trim((string) ($row['nisn'] ?? $row['nomor_induk'] ?? ''));
        $nama = trim((string) ($row['nama_lengkap'] ?? $row['nama'] ?? ''));

        if ($nisn === '' || $nama === '') {
            $this->skipped++;
            return null;
        }

        $existing = User::where('nomor_induk', $nisn)->first();
        if ($existing) {
            $existing->update([
                'nama_lengkap' => $nama,
                'kelas' => $row['kelas'] ?? $existing->kelas,
                'bidang_minat' => $row['bidang_minat'] ?? $existing->bidang_minat,
            ]);
            $this->skipped++;
            return null;
        }

        $email = ! empty($row['email']) ? trim((string) $row['email']) : null;
        if ($email && User::where('email', $email)->exists()) {
            $email = null;
        }

        $user = User::create([
            'nomor_induk' => $nisn,
            'nama_lengkap' => $nama,
            'email' => $email,
            'password' => Hash::make($row['password'] ?? $nisn),
            'kelas' => $row['kelas'] ?? null,
            'bidang_minat' => $row['bidang_minat'] ?? null,
        ]);

        $user->assignRole('siswa');
        $this->imported++;

        return $user;
    }

    public function rules(): array
    {
        return [
            '*.nisn' => ['nullable'],
            '*.nomor_induk' => ['nullable'],
            '*.nama' => ['nullable'],
            '*.nama_lengkap' => ['nullable'],
        ];
    }
}
