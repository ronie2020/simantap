<?php

namespace App\Services;

class PoinCalculator
{
    public const TINGKAT_LIST = [
        'Sekolah',
        'Kecamatan',
        'Kabupaten',
        'Provinsi',
        'Nasional',
        'Internasional',
    ];

    public const CAPAIAN_LIST = [
        'Juara 1',
        'Juara 2',
        'Juara 3',
        'Harapan 1',
        'Harapan 2',
        'Harapan 3',
        'Medali Emas',
        'Medali Perak',
        'Medali Perunggu',
        'Finalis',
        'Peserta',
    ];

    public const BIDANG_LIST = [
        'Sains',
        'Seni',
        'Olahraga',
        'Lainnya',
    ];

    private const TINGKAT_BOBOT = [
        'Sekolah' => 10,
        'Kecamatan' => 20,
        'Kabupaten' => 35,
        'Provinsi' => 60,
        'Nasional' => 100,
        'Internasional' => 150,
    ];

    private const CAPAIAN_MULTIPLIER = [
        'Juara 1' => 1.5,
        'Medali Emas' => 1.5,
        'Juara 2' => 1.25,
        'Medali Perak' => 1.25,
        'Juara 3' => 1.0,
        'Medali Perunggu' => 1.0,
        'Harapan 1' => 0.8,
        'Harapan 2' => 0.7,
        'Harapan 3' => 0.6,
        'Finalis' => 0.4,
        'Peserta' => 0.2,
    ];

    public static function hitung(string $tingkat, string $capaian): int
    {
        $base = self::TINGKAT_BOBOT[$tingkat] ?? 10;
        $multiplier = self::CAPAIAN_MULTIPLIER[$capaian] ?? 0.2;

        return (int) round($base * $multiplier);
    }

    public static function matrix(): array
    {
        $rows = [];
        foreach (self::TINGKAT_LIST as $tingkat) {
            $rows[$tingkat] = [];
            foreach (self::CAPAIAN_LIST as $capaian) {
                $rows[$tingkat][$capaian] = self::hitung($tingkat, $capaian);
            }
        }

        return $rows;
    }
}
