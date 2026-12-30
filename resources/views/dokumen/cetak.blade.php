<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $dokumen->nomor_dokumen }}</title>
    <style>
        body { max-width: 760px; margin: 30px auto; padding: 20px; color: #111827; font: 15px/1.6 Arial, sans-serif; }
        h1, h2, .center { text-align: center; }
        .line { border-top: 2px solid #111827; margin: 16px 0 28px; }
        .signature { margin-top: 60px; text-align: right; }
        @media print { .no-print { display: none; } body { margin: 0 auto; } }
    </style>
</head>
<body>
    <button class="no-print" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    <h1>KLINIK UNISA</h1>
    <div class="line"></div>
    <h2>{{ str_replace('_', ' ', strtoupper($dokumen->jenis_dokumen)) }}</h2>
    <p class="center">Nomor: {{ $dokumen->nomor_dokumen }}</p>
    <p>Yang bertanda tangan menerangkan bahwa:</p>
    <p>Nama: <strong>{{ $dokumen->pasien->nama_pasien }}</strong><br>
        Nomor rekam medis: {{ $dokumen->pasien->no_rm }}<br>
        Tanggal lahir: {{ $dokumen->pasien->tanggal_lahir?->format('d-m-Y') ?? '-' }}</p>
    @if ($dokumen->rekamMedis)
        <p>Kunjungan: {{ $dokumen->rekamMedis->no_kunjungan }} — {{ $dokumen->rekamMedis->tanggal_periksa->format('d-m-Y') }}</p>
    @endif
    @if ($dokumen->keperluan)<p>Keperluan: {{ $dokumen->keperluan }}</p>@endif
    @if ($dokumen->diagnosis)<p>Diagnosis: {{ $dokumen->diagnosis }}</p>@endif
    @if ($dokumen->tujuan_rujukan)<p>Dirujuk ke: {{ $dokumen->tujuan_rujukan }}</p>@endif
    @if ($dokumen->isi_dokumen)<p>{!! nl2br(e($dokumen->isi_dokumen)) !!}</p>@endif
    @if ($dokumen->rekomendasi)<p>Rekomendasi: {!! nl2br(e($dokumen->rekomendasi)) !!}</p>@endif
    <div class="signature">
        <p>{{ $dokumen->tanggal_terbit->format('d F Y') }}</p>
        <p>Petugas penerbit,</p>
        <br><br>
        <p>{{ $dokumen->penerbit?->name ?? 'Petugas Klinik' }}</p>
    </div>
</body>
</html>
