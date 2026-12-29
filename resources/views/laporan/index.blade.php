@extends('layouts.app')

@section('title', 'Laporan Pemasukan & Transaksi')

@section('content')
<div style="padding:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:12px;flex-wrap:wrap;">
        <h2 style="margin:0;">Laporan Pemasukan Klinik DSM UNISA</h2>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('laporan.cetak', request()->query()) }}" target="_blank" style="padding:8px 14px;background:#1f2937;color:#fff;text-decoration:none;border-radius:6px;">
                Cetak Laporan
            </a>
            <a href="{{ route('laporan.export', request()->query()) }}" style="padding:8px 14px;background:#0f5132;color:#fff;text-decoration:none;border-radius:6px;">
                Export CSV
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('laporan.index') }}" style="background:#fff;padding:14px;border-radius:8px;margin-bottom:16px;display:flex;gap:10px;flex-wrap:wrap;align-items:end;">
        <div>
            <label style="font-size:12px;">Periode</label><br>
            <select name="periode" style="padding:7px;">
                <option value="harian" @selected($periode === 'harian')>Harian</option>
                <option value="mingguan" @selected($periode === 'mingguan')>Mingguan</option>
                <option value="bulanan" @selected($periode === 'bulanan')>Bulanan</option>
                <option value="triwulan" @selected($periode === 'triwulan')>Triwulan</option>
                <option value="custom" @selected($periode === 'custom')>Custom</option>
            </select>
        </div>
        <div>
            <label style="font-size:12px;">Dari</label><br>
            <input type="date" name="dari" value="{{ $dari }}" style="padding:7px;">
        </div>
        <div>
            <label style="font-size:12px;">Sampai</label><br>
            <input type="date" name="sampai" value="{{ $sampai }}" style="padding:7px;">
        </div>
        <div>
            <label style="font-size:12px;">Status</label><br>
            <select name="status" style="padding:7px;">
                <option value="">Semua</option>
                <option value="lunas" @selected($status === 'lunas')>Lunas</option>
                <option value="dibayar_sebagian" @selected($status === 'dibayar_sebagian')>Dibayar Sebagian</option>
                <option value="belum_dibayar" @selected($status === 'belum_dibayar')>Belum Dibayar</option>
            </select>
        </div>
        <div>
            <label style="font-size:12px;">Metode</label><br>
            <select name="metode_id" style="padding:7px;">
                <option value="">Semua</option>
                @foreach($metodeList as $m)
                    <option value="{{ $m->id }}" @selected((string) $metodeId === (string) $m->id)>{{ $m->nama_metode }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="font-size:12px;">Jenis Item</label><br>
            <select name="jenis_layanan" style="padding:7px;">
                <option value="">Semua</option>
                <option value="konsultasi" @selected($jenisLayanan === 'konsultasi')>Konsultasi</option>
                <option value="tindakan" @selected($jenisLayanan === 'tindakan')>Tindakan</option>
                <option value="obat" @selected($jenisLayanan === 'obat')>Obat</option>
                <option value="sks" @selected($jenisLayanan === 'sks')>SKS</option>
            </select>
        </div>
        <button type="submit" style="padding:8px 14px;background:#0f5132;color:#fff;border:none;border-radius:6px;cursor:pointer;">Terapkan</button>
        <a href="{{ route('laporan.index') }}" style="padding:8px 10px;text-decoration:none;">Reset</a>
    </form>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:18px;">
        <div style="background:#fff;padding:14px;border-radius:8px;border-left:4px solid #0f5132;">
            <div style="font-size:12px;color:#64748b;">Pemasukan Terverifikasi</div>
            <div style="font-size:20px;font-weight:bold;">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        </div>
        <div style="background:#fff;padding:14px;border-radius:8px;border-left:4px solid #1d4ed8;">
            <div style="font-size:12px;color:#64748b;">Total Tagihan</div>
            <div style="font-size:20px;font-weight:bold;">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div>
        </div>
        <div style="background:#fff;padding:14px;border-radius:8px;border-left:4px solid #d97706;">
            <div style="font-size:12px;color:#64748b;">Total Diskon</div>
            <div style="font-size:20px;font-weight:bold;">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</div>
        </div>
        <div style="background:#fff;padding:14px;border-radius:8px;border-left:4px solid #b91c1c;">
            <div style="font-size:12px;color:#64748b;">Total Tunggakan</div>
            <div style="font-size:20px;font-weight:bold;">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:14px;margin-bottom:18px;">
        <div style="background:#fff;padding:14px;border-radius:8px;">
            <h3 style="margin-top:0;">Rekap Metode Pembayaran</h3>
            <table border="1" cellpadding="6" cellspacing="0" width="100%" style="border-collapse:collapse;">
                <thead>
                    <tr style="background:#f1f5f9;text-align:left;">
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapMetode as $namaMetode => $info)
                        <tr>
                            <td>{{ $namaMetode }}</td>
                            <td>{{ $info['jumlah'] }}</td>
                            <td>Rp {{ number_format($info['total'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align:center;">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="background:#fff;padding:14px;border-radius:8px;">
            <h3 style="margin-top:0;">Rekap Jenis Item</h3>
            <table border="1" cellpadding="6" cellspacing="0" width="100%" style="border-collapse:collapse;">
                <thead>
                    <tr style="background:#f1f5f9;text-align:left;">
                        <th>Jenis</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapJenis as $jenisLabel => $info)
                        <tr>
                            <td>{{ $jenisLabel }}</td>
                            <td>{{ $info['qty'] }}</td>
                            <td>Rp {{ number_format($info['subtotal'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align:center;">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="background:#fff;padding:14px;border-radius:8px;margin-bottom:18px;">
        <h3 style="margin-top:0;">Daftar Transaksi ({{ $dari }} s.d. {{ $sampai }})</h3>
        <div style="overflow-x:auto;">
            <table border="1" cellpadding="7" cellspacing="0" width="100%" style="border-collapse:collapse;">
                <thead>
                    <tr style="background:#f1f5f9;text-align:left;">
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th>Subtotal</th>
                        <th>Diskon</th>
                        <th>Total</th>
                        <th>Dibayar</th>
                        <th>Sisa</th>
                        <th>Status</th>
                        <th>Kasir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $trx)
                        <tr>
                            <td>{{ $trx->kode_transaksi }}</td>
                            <td>{{ $trx->tanggal_transaksi->format('Y-m-d H:i') }}</td>
                            <td>{{ $trx->pasien?->nama_pasien ?? '-' }} ({{ $trx->pasien?->no_rm ?? '-' }})</td>
                            <td>Rp {{ number_format($trx->subtotal_biaya, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($trx->nominal_diskon, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($trx->total_dibayar, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($trx->sisa_tunggakan, 0, ',', '.') }}</td>
                            <td>{{ $trx->status_label }}</td>
                            <td>{{ $trx->kasir?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="10" style="text-align:center;">Belum ada transaksi pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection