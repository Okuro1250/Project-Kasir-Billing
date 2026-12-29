<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Klinik DSM UNISA</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; margin: 20px; }
        h2 { margin: 0 0 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background: #f1f5f9; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:12px;">
        <button onclick="window.print()">Print / Simpan PDF</button>
    </div>

    <h2>LAPORAN KEUANGAN & TRANSAKSI KLINIK DSM UNISA</h2>
    <div>Periode: {{ $dari }} s.d. {{ $sampai }}</div>
    <div>Total Pemasukan Terverifikasi: <strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong></div>
    <div>Total Tunggakan: <strong>Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</strong></div>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Pasien</th>
                <th>Total</th>
                <th>Dibayar</th>
                <th>Sisa</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $trx)
                <tr>
                    <td>{{ $trx->kode_transaksi }}</td>
                    <td>{{ $trx->tanggal_transaksi->format('Y-m-d H:i') }}</td>
                    <td>{{ $trx->pasien?->nama_pasien ?? '-' }}</td>
                    <td>Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($trx->total_dibayar, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($trx->sisa_tunggakan, 0, ',', '.') }}</td>
                    <td>{{ $trx->status_label }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;">Tidak ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>