<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\MetodePembayaran;
use App\Models\ObatLog;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request);

        return view('laporan.index', $data);
    }

    public function cetak(Request $request): View
    {
        $data = $this->buildReportData($request);

        return view('laporan.cetak', $data);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);
        $filename = 'laporan-klinik-dsm-'.$data['dari'].'-sd-'.$data['sampai'].'.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel Windows membaca karakter & kolom dengan rapi
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['LAPORAN KEUANGAN & TRANSAKSI KLINIK DSM UNISA']);
            fputcsv($out, ['Periode', $data['dari'].' s.d. '.$data['sampai']]);
            fputcsv($out, ['Total Pemasukan Terverifikasi', 'Rp '.number_format($data['totalPemasukan'], 0, ',', '.')]);
            fputcsv($out, ['Total Tunggakan Pasien', 'Rp '.number_format($data['totalTunggakan'], 0, ',', '.')]);
            fputcsv($out, []);

            fputcsv($out, [
                'Kode Transaksi', 'Tanggal', 'No RM', 'Nama Pasien', 'Status Warga',
                'Subtotal', 'Diskon', 'Total Tagihan', 'Sudah Dibayar', 'Sisa Tunggakan',
                'Status', 'Metode Pembayaran', 'Kasir',
            ]);

            foreach ($data['transaksi'] as $trx) {
                $metode = $trx->pembayaran
                    ->where('status_pembayaran', 'berhasil')
                    ->pluck('metodePembayaran.nama_metode')
                    ->filter()
                    ->unique()
                    ->implode(', ');

                fputcsv($out, [
                    $trx->kode_transaksi,
                    $trx->tanggal_transaksi->format('Y-m-d H:i'),
                    $trx->pasien?->no_rm ?? '-',
                    $trx->pasien?->nama_pasien ?? '-',
                    $trx->pasien?->status_warga_label ?? '-',
                    (float) $trx->subtotal_biaya,
                    (float) $trx->nominal_diskon,
                    (float) $trx->total_biaya,
                    (float) $trx->total_dibayar,
                    (float) $trx->sisa_tunggakan,
                    $trx->status_label,
                    $metode ?: '-',
                    $trx->kasir?->name ?? '-',
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildReportData(Request $request): array
    {
        $validated = $request->validate([
            'periode' => ['nullable', Rule::in(['harian', 'mingguan', 'bulanan', 'triwulan', 'custom'])],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'status' => ['nullable', Rule::in(['belum_dibayar', 'dibayar_sebagian', 'lunas'])],
            'metode_id' => ['nullable', 'integer', 'exists:metode_pembayaran,id'],
            'jenis_layanan' => ['nullable', Rule::in(['konsultasi', 'tindakan', 'obat', 'sks'])],
        ]);
        $periode = $validated['periode'] ?? 'bulanan';
        $today = Carbon::today();

        [$defaultDari, $defaultSampai] = match ($periode) {
            'harian' => [$today->toDateString(), $today->toDateString()],
            'mingguan' => [$today->copy()->startOfWeek()->toDateString(), $today->copy()->endOfWeek()->toDateString()],
            'triwulan' => [$today->copy()->subMonths(2)->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()],
            'custom' => [
                $validated['dari'] ?? $today->copy()->startOfMonth()->toDateString(),
                $validated['sampai'] ?? $today->toDateString(),
            ],
            default => [$today->copy()->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()],
        };

        $dari = $defaultDari;
        $sampai = $defaultSampai;
        $status = $validated['status'] ?? '';
        $metodeId = $validated['metode_id'] ?? null;
        $jenisLayanan = $validated['jenis_layanan'] ?? '';

        $startDt = Carbon::parse($dari)->startOfDay();
        $endDt = Carbon::parse($sampai)->endOfDay();

        $transaksi = Transaksi::with(['pasien', 'kasir', 'diskon', 'detailTransaksi', 'pembayaran.metodePembayaran'])
            ->whereBetween('tanggal_transaksi', [$startDt, $endDt])
            ->when($status !== '', fn ($q) => $q->where('status_pembayaran', $status))
            ->when($metodeId, fn ($q) => $q->whereHas('pembayaran', fn ($p) => $p
                ->where('status_pembayaran', 'berhasil')
                ->where('metode_pembayaran_id', $metodeId)))
            ->when($jenisLayanan !== '', fn ($q) => $q->whereHas('detailTransaksi', fn ($d) => $d
                ->where('jenis_item', $jenisLayanan)))
            ->orderByDesc('tanggal_transaksi')
            ->get();

        $pembayaranPeriode = Pembayaran::with('metodePembayaran')
            ->where('status_pembayaran', 'berhasil')
            ->whereBetween('tanggal_pembayaran', [$startDt, $endDt])
            ->when($metodeId, fn ($q) => $q->where('metode_pembayaran_id', $metodeId))
            ->get();

        $totalPemasukan = (float) $pembayaranPeriode->sum('nominal_diterapkan');
        $totalTagihan = (float) $transaksi->sum('total_biaya');
        $totalDiskon = (float) $transaksi->sum('nominal_diskon');
        $totalTunggakan = (float) $transaksi->whereIn('status_pembayaran', ['belum_dibayar', 'dibayar_sebagian'])->sum('sisa_tunggakan');

        $rekapMetode = $pembayaranPeriode
            ->groupBy(fn ($p) => $p->metodePembayaran?->nama_metode ?? 'Lainnya')
            ->map(fn ($items) => [
                'jumlah' => $items->count(),
                'total' => (float) $items->sum('nominal_diterapkan'),
            ]);

        $rekapJenis = [];
        foreach ($transaksi as $t) {
            foreach ($t->detailTransaksi as $d) {
                $key = $d->jenis_label;
                if (! isset($rekapJenis[$key])) {
                    $rekapJenis[$key] = ['qty' => 0, 'subtotal' => 0.0];
                }
                $rekapJenis[$key]['qty'] += $d->jumlah;
                $rekapJenis[$key]['subtotal'] += (float) $d->subtotal;
            }
        }

        $obatList = Layanan::where('jenis_item', 'obat')->orderBy('nama_layanan')->get();
        $obatLogs = ObatLog::with(['layanan', 'user'])
            ->whereBetween('tanggal', [$startDt, $endDt])
            ->orderByDesc('tanggal')
            ->limit(25)
            ->get();

        $metodeList = MetodePembayaran::orderBy('id')->get();
        $tunggakanList = $transaksi->whereIn('status_pembayaran', ['belum_dibayar', 'dibayar_sebagian']);

        return compact(
            'periode', 'dari', 'sampai', 'status', 'metodeId', 'jenisLayanan',
            'transaksi', 'totalPemasukan', 'totalTagihan', 'totalDiskon', 'totalTunggakan',
            'rekapMetode', 'rekapJenis', 'obatList', 'obatLogs', 'metodeList', 'tunggakanList'
        );
    }
}
