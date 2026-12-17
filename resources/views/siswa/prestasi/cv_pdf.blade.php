<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>CV Prestasi - {{ $user->nama_lengkap }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.45; }
        .header { border-bottom: 3px solid #3730a3; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 18px; color: #1e1b4b; }
        .header p { margin: 2px 0 0; font-size: 10px; color: #475569; }
        .bio-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .bio-table td { padding: 4px 6px; vertical-align: top; }
        .bio-label { width: 140px; font-weight: bold; color: #475569; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th { background: #3730a3; color: #ffffff; padding: 6px; font-size: 10px; text-align: left; border: 1px solid #3730a3; }
        .data-table td { padding: 6px; border: 1px solid #cbd5e1; font-size: 10px; }
        .summary { margin-top: 12px; padding: 8px 12px; background: #eef2ff; border: 1px solid #c7d2fe; font-weight: bold; color: #312e81; }
        .footer { margin-top: 28px; width: 100%; }
        .qr-box { border: 1px solid #cbd5e1; padding: 8px; text-align: center; width: 140px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>TRANSKRIP &amp; CV PRESTASI SISWA</h1>
        <p>SIMANTAP — SMP Negeri 3 Lakbok • simantap.smpn3lakbok.sch.id</p>
    </div>

    <table class="bio-table">
        <tr>
            <td class="bio-label">Nama Lengkap</td>
            <td>: {{ $user->nama_lengkap }}</td>
        </tr>
        <tr>
            <td class="bio-label">NISN / NIP</td>
            <td>: {{ $user->nomor_induk }}</td>
        </tr>
        <tr>
            <td class="bio-label">Kelas</td>
            <td>: {{ $user->kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td class="bio-label">Bidang Minat</td>
            <td>: {{ $user->bidang_minat ?? '-' }}</td>
        </tr>
        <tr>
            <td class="bio-label">Tanggal Cetak</td>
            <td>: {{ now()->format('d F Y H:i') }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>Kode Tiket</th>
                <th>Ajang &amp; Cabang Lomba</th>
                <th>Rumpun &amp; Tingkat</th>
                <th>Capaian</th>
                <th>Status Kurasi</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($prestasi as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->kode_tiket }}</td>
                    <td>
                        <strong>{{ $item->cabang_lomba }}</strong><br>
                        {{ $item->ajang->nama_ajang }} ({{ $item->kepesertaan }})
                    </td>
                    <td>
                        {{ $item->rumpun_label }}<br>
                        {{ $item->tingkat_label }}
                    </td>
                    <td><strong>{{ $item->capaian }}</strong></td>
                    <td>{{ $item->kategori_kurasi_label }}</td>
                    <td>{{ $item->tanggal_sertifikat->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #64748b;">Belum ada prestasi berstatus terkurasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        Total Prestasi Terkurasi: {{ $prestasi->count() }}
        &nbsp;|&nbsp; Emas: {{ $medali['emas'] }}
        &nbsp;|&nbsp; Perak: {{ $medali['perak'] }}
        &nbsp;|&nbsp; Perunggu: {{ $medali['perunggu'] }}
        &nbsp;|&nbsp; Lainnya: {{ $medali['lainnya'] }}
    </div>

    <table class="footer">
        <tr>
            <td style="vertical-align: top;">
                <div class="qr-box">
                    <img src="data:image/svg+xml;base64,{{ $qrSvg }}" width="96" height="96" alt="QR Code Verifikasi">
                    <div style="font-size: 8px; color: #475569; margin-top: 4px;">
                        Pindai untuk verifikasi keaslian
                    </div>
                </div>
            </td>
            <td style="text-align: right; vertical-align: bottom; font-size: 10px;">
                Lakbok, {{ now()->format('d F Y') }}<br>
                Kurator / Wakasek Kesiswaan<br><br><br><br>
                <strong>SMP Negeri 3 Lakbok</strong>
            </td>
        </tr>
    </table>
</body>
</html>
