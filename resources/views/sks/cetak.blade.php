<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $sks->nomor_surat }}</title>
    <style>
        body { max-width: 760px; margin: 30px auto; padding: 20px; color: #111827; font: 15px/1.6 Arial, sans-serif; }
        h1, h2 { text-align: center; }
        .line { border-top: 2px solid #111827; margin: 16px 0 28px; }
        .signature { margin-top: 60px; text-align: right; }
        @media print { .no-print { display: none; } body { margin: 0 auto; } }
    </style>
</head>
<body>
    <button class="no-print" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    <h1>KLINIK UNISA</h1>
    <div class="line"></div>
    <h2>SURAT KETERANGAN SEHAT</h2>
    <p>Nomor: {{ $sks->nomor_surat }}</p>
    <p>Dengan ini menerangkan bahwa:</p>
    <p>Nama: <strong>{{ $sks->pasien->nama_pasien }}</strong><br>
        Nomor rekam medis: {{ $sks->pasien->no_rm }}<br>
        Jenis kelamin: {{ $sks->pasien->jenis_kelamin }}<br>
        Keperluan: {{ $sks->keperluan }}</p>
    <p>Hasil pemeriksaan: {{ $sks->hasil_pemeriksaan }}</p>
    <p>Berat badan: {{ $sks->berat_badan ?? '-' }} | Tinggi badan: {{ $sks->tinggi_badan ?? '-' }}<br>
        Tekanan darah: {{ $sks->tekanan_darah ?? '-' }} | Golongan darah: {{ $sks->golongan_darah ?? '-' }}</p>
    @if ($sks->keterangan)<p>Keterangan: {{ $sks->keterangan }}</p>@endif
    <div class="signature">
        <p>{{ $sks->tanggal_terbit->format('d F Y') }}</p>
        <p>Petugas klinik,</p><br><br>
        <p>{{ $sks->validator?->name ?? 'Petugas Klinik' }}</p>
    </div>
</body>
</html>
