<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\SuratKeteranganSehat;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayStart = Carbon::today();
        $todayEnd = Carbon::today()->endOfDay();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $pemasukanHariIni = (float) Pembayaran::where('status_pembayaran', 'berhasil')
            ->whereBetween('tanggal_pembayaran', [$todayStart, $todayEnd])
            ->sum('nominal_diterapkan');

        $pemasukanBulanIni = (float) Pembayaran::where('status_pembayaran', 'berhasil')
            ->whereBetween('tanggal_pembayaran', [$monthStart, $monthEnd])
            ->sum('nominal_diterapkan');

        $transaksiHariIni = Transaksi::whereBetween('tanggal_transaksi', [$todayStart, $todayEnd])->count();
        $transaksiLunasHariIni = Transaksi::whereBetween('tanggal_transaksi', [$todayStart, $todayEnd])
            ->where('status_pembayaran', 'lunas')->count();

        $menungguCount = Transaksi::whereIn('status_pembayaran', ['belum_dibayar', 'dibayar_sebagian'])->count();
        $totalTunggakan = (float) Transaksi::whereIn('status_pembayaran', ['belum_dibayar', 'dibayar_sebagian'])
            ->sum('sisa_tunggakan');

        $totalPasien = Pasien::count();
        $sksMenunggu = SuratKeteranganSehat::where('status_validasi', 'menunggu')->count();
        $obatMenipis = Layanan::where('jenis_item', 'obat')
            ->where('is_active', true)
            ->whereNotNull('stok')
            ->where('stok', '<=', 20)
            ->orderBy('stok')
            ->get();

        // Grafik pemasukan 7 hari terakhir (kompatibel SQLite & MySQL)
        $chartLabels = [];
        $chartValues = [];
        $start7 = Carbon::today()->subDays(6);
        $pembayaran7 = Pembayaran::where('status_pembayaran', 'berhasil')
            ->whereBetween('tanggal_pembayaran', [$start7, $todayEnd])
            ->get();

        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $dayKey = $day->format('Y-m-d');
            $chartLabels[] = $day->translatedFormat('d M');
            $chartValues[] = (float) $pembayaran7
                ->filter(fn ($p) => $p->tanggal_pembayaran->format('Y-m-d') === $dayKey)
                ->sum('nominal_diterapkan');
        }

        // Breakdown status transaksi
        $statusCounts = [
            'Lunas' => Transaksi::where('status_pembayaran', 'lunas')->count(),
            'Dibayar sebagian' => Transaksi::where('status_pembayaran', 'dibayar_sebagian')->count(),
            'Menunggu' => Transaksi::where('status_pembayaran', 'belum_dibayar')->count(),
        ];

        $transaksiTerbaru = Transaksi::with(['pasien', 'kasir'])
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('dashboard.index', compact(
            'pemasukanHariIni',
            'pemasukanBulanIni',
            'transaksiHariIni',
            'transaksiLunasHariIni',
            'menungguCount',
            'totalTunggakan',
            'totalPasien',
            'sksMenunggu',
            'obatMenipis',
            'chartLabels',
            'chartValues',
            'statusCounts',
            'transaksiTerbaru'
        ));
    }
}
