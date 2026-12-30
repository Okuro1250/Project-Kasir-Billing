<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Klinik {{ $dari }} - {{ $sampai }}</title>
    <style>
        body { margin: 24px; color: #111827; font: 12px Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 7px; border: 1px solid #9ca3af; text-align: left; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <button class="no-print" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    <h1>Laporan Klinik UNISA</h1>
    <p>Periode {{ $dari }} sampai {{ $sampai }}</p>
    <p>Pemasukan terverifikasi: Rp {{ number_format($totalPemasukan, 0, ',', '.') }} |
        Total tagihan: Rp {{ number_format($totalTagihan, 0, ',', '.') }} |
        Diskon: Rp {{ number_format($totalDiskon, 0, ',', '.') }} |
        Tunggakan: Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</p>
    <table>
        <thead><tr><th>Kode</th><th>Tanggal</th><th>No. RM</th><th>Pasien</th><th>Total</th><th>Dibayar</th><th>Sisa</th><th>Status</th></tr></thead>
        <tbody>
            @foreach ($transaksi as $trx)
                <tr>
                    <td>{{ $trx->kode_transaksi }}</td><td>{{ $trx->tanggal_transaksi->format('d-m-Y H:i') }}</td>
                    <td>{{ $trx->pasien?->no_rm ?? '-' }}</td><td>{{ $trx->pasien?->nama_pasien ?? '-' }}</td>
                    <td>{{ number_format((float) $trx->total_biaya, 0, ',', '.') }}</td>
                    <td>{{ number_format((float) $trx->total_dibayar, 0, ',', '.') }}</td>
                    <td>{{ number_format((float) $trx->sisa_tunggakan, 0, ',', '.') }}</td><td>{{ $trx->status_label }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
