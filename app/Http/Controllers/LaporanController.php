<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\MetodePembayaran;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
                    ->whereIn('status_pembayaran', ['lunas', 'berhasil'])
                    ->pluck('metodePembayaran.nama_metode')
                    ->filter()
                    ->unique()
                    ->implode(', ');

                fputcsv($out, [
                    $trx->kode_transaksi,
                    $trx->tanggal_transaksi?->format('Y-m-d H:i') ?? '-',
                    $trx->id_rme ?? '-',
                    '-',
                    '-',
                    (float) $trx->subtotal_biaya,
                    (float) $trx->nominal_diskon,
                    (float) $trx->total_biaya,
                    (float) $trx->total_dibayar,
                    (float) $trx->sisa_tunggakan,
                    $trx->status_label,
                    $metode ?: '-',
                    '-',
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildReportData(Request $request): array
    {
        $periode = $request->query('periode', 'bulanan');
        $today = Carbon::today();

        [$defaultDari, $defaultSampai] = match ($periode) {
            'harian' => [$today->toDateString(), $today->toDateString()],
            'mingguan' => [$today->copy()->startOfWeek()->toDateString(), $today->copy()->endOfWeek()->toDateString()],
            'triwulan' => [$today->copy()->subMonths(2)->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()],
            'custom' => [
                $request->query('dari', $today->copy()->startOfMonth()->toDateString()),
                $request->query('sampai', $today->toDateString()),
            ],
            default => [$today->copy()->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()],
        };

        $dari = $defaultDari;
        $sampai = $defaultSampai;
        $status = trim((string) $request->query('status', ''));
        $metodeId = $request->query('metode_id');
        $jenisLayanan = trim((string) $request->query('jenis_layanan', ''));

        $startDt = Carbon::parse($dari)->startOfDay();
        $endDt = Carbon::parse($sampai)->endOfDay();

        $paymentSummary = DB::table('pembayaran')
            ->select('transaksi_id')
            ->selectRaw(
                'SUM(CASE WHEN status_pembayaran IN (?, ?) THEN nominal_pembayaran ELSE 0 END) AS total_dibayar',
                ['lunas', 'berhasil']
            )
            ->selectRaw(
                "MAX(CASE WHEN status_pembayaran IN (?, ?) THEN 'lunas' ELSE status_pembayaran END) AS status_pembayaran",
                ['lunas', 'berhasil']
            )
            ->groupBy('transaksi_id');

        $transaksi = Transaksi::query()
            ->select('transaksi.*', 'riwayat_transaksi.tanggal_transaksi')
            ->selectRaw('transaksi.total_bayar AS subtotal_biaya')
            ->selectRaw('0.00 AS nominal_diskon')
            ->selectRaw('transaksi.total_bayar AS total_biaya')
            ->selectRaw('COALESCE(payment_summary.total_dibayar, 0) AS total_dibayar')
            ->selectRaw(
                'GREATEST(transaksi.total_bayar - COALESCE(payment_summary.total_dibayar, 0), 0) AS sisa_tunggakan'
            )
            ->selectRaw('COALESCE(payment_summary.status_pembayaran, "belum_dibayar") AS status_pembayaran')
            ->join('riwayat_transaksi', 'riwayat_transaksi.transaksi_id', '=', 'transaksi.id')
            ->leftJoinSub($paymentSummary, 'payment_summary', function ($join) {
                $join->on('payment_summary.transaksi_id', '=', 'transaksi.id');
            })
            ->with(['diskon', 'detailTransaksi', 'pembayaran.metodePembayaran'])
            ->whereBetween('riwayat_transaksi.tanggal_transaksi', [$startDt, $endDt])
            ->when($status !== '', fn ($q) => $q->where('payment_summary.status_pembayaran', $status))
            ->when($metodeId, fn ($q) => $q->whereHas('pembayaran', fn ($p) => $p
                ->whereIn('status_pembayaran', ['lunas', 'berhasil'])
                ->where('metode_pembayaran_id', $metodeId)))
            ->when($jenisLayanan !== '', fn ($q) => $q->whereHas('detailTransaksi', fn ($d) => $d
                ->where('jenis_item', $jenisLayanan)))
            ->orderByDesc('riwayat_transaksi.tanggal_transaksi')
            ->get();

        $pembayaranPeriode = Pembayaran::with('metodePembayaran')
            ->whereIn('status_pembayaran', ['lunas', 'berhasil'])
            ->whereBetween('tanggal_pembayaran', [$startDt, $endDt])
            ->when($metodeId, fn ($q) => $q->where('metode_pembayaran_id', $metodeId))
            ->get();

        $totalPemasukan = (float) $pembayaranPeriode->sum('nominal_pembayaran');
        $totalTagihan = (float) $transaksi->sum('total_biaya');
        $totalDiskon = (float) $transaksi->sum('nominal_diskon');
        $totalTunggakan = (float) $transaksi
            ->filter(fn ($t) => (float) $t->sisa_tunggakan > 0)
            ->sum('sisa_tunggakan');

        $rekapMetode = $pembayaranPeriode
            ->groupBy(fn ($p) => $p->metodePembayaran?->nama_metode ?? 'Lainnya')
            ->map(fn ($items) => [
                'jumlah' => $items->count(),
                'total' => (float) $items->sum('nominal_pembayaran'),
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

        $obatList = DetailTransaksi::query()
            ->join('db_iventoriobat.obat as obat', 'detail_transaksi.id_obat', '=', 'obat.id')
            ->where('detail_transaksi.jenis_item', 'obat')
            ->orderBy('obat.harga_satuan', 'asc')
            ->select(
                'detail_transaksi.*',
                'obat.kode_obat',
                'obat.nama_obat as nama_obat_master',
                'obat.harga_satuan as harga_master_obat',
                'obat.stok'
            )
            ->get();

        $metodeList = MetodePembayaran::orderBy('id')->get();
        $tunggakanList = $transaksi->filter(fn ($t) => (float) $t->sisa_tunggakan > 0);

        return compact(
            'periode', 'dari', 'sampai', 'status', 'metodeId', 'jenisLayanan',
            'transaksi', 'totalPemasukan', 'totalTagihan', 'totalDiskon', 'totalTunggakan',
            'rekapMetode', 'rekapJenis', 'obatList', 'metodeList', 'tunggakanList'
        );
    }
}
