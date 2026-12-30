<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $transaksi->kode_transaksi }}</title>
    <style>
        body { max-width: 720px; margin: 24px auto; padding: 16px; color: #111827; font: 14px Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 4px; border-bottom: 1px solid #d1d5db; text-align: left; }
        .right { text-align: right; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <button class="no-print" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    <h1>Klinik UNISA</h1>
    <p>Struk pembayaran — {{ $transaksi->kode_transaksi }}</p>
    <p>Pasien: {{ $transaksi->pasien?->nama_pasien ?? '-' }} ({{ $transaksi->pasien?->no_rm ?? '-' }})</p>
    <p>Tanggal: {{ $transaksi->tanggal_transaksi?->format('d-m-Y H:i') }}</p>
    <table>
        <thead><tr><th>Item</th><th>Qty</th><th class="right">Jumlah</th></tr></thead>
        <tbody>
            @foreach ($transaksi->detailTransaksi as $detail)
                <tr><td>{{ $detail->nama_item }}</td><td>{{ $detail->jumlah }}</td><td class="right">Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td></tr>
            @endforeach
        </tbody>
    </table>
    <p class="right">Subtotal: Rp {{ number_format((float) $transaksi->subtotal_biaya, 0, ',', '.') }}</p>
    <p class="right">Diskon: Rp {{ number_format((float) $transaksi->nominal_diskon, 0, ',', '.') }}</p>
    <h2 class="right">Tagihan: Rp {{ number_format((float) $transaksi->total_biaya, 0, ',', '.') }}</h2>
    <p class="right">Dibayar: Rp {{ number_format((float) $transaksi->total_dibayar, 0, ',', '.') }} | Sisa: Rp {{ number_format((float) $transaksi->sisa_tunggakan, 0, ',', '.') }}</p>
    <h3>Riwayat pembayaran</h3>
    @forelse ($transaksi->pembayaran as $pembayaran)
        <p>{{ $pembayaran->tanggal_pembayaran?->format('d-m-Y H:i') }} — {{ $pembayaran->metodePembayaran?->nama_metode }} — Rp {{ number_format((float) $pembayaran->nominal_diterapkan, 0, ',', '.') }} — {{ $pembayaran->kode_pembayaran }}</p>
    @empty
        <p>Belum ada pembayaran.</p>
    @endforelse
    <p>Kasir: {{ $transaksi->kasir?->name ?? '-' }}</p>
</body>
</html>
