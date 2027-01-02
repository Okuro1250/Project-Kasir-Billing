<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $dateExpressions = match (DB::connection()->getDriverName()) {
            'mysql', 'mariadb' => [
                'day' => "DATE_FORMAT(tanggal_pembayaran, '%Y-%m-%d')",
                'hour' => 'HOUR(tanggal_pembayaran)',
                'month' => "DATE_FORMAT(tanggal_pembayaran, '%Y-%m')",
            ],
            'sqlite' => [
                'day' => "strftime('%Y-%m-%d', tanggal_pembayaran)",
                'hour' => "CAST(strftime('%H', tanggal_pembayaran) AS INTEGER)",
                'month' => "strftime('%Y-%m', tanggal_pembayaran)",
            ],
            default => throw new RuntimeException('The dashboard date aggregation is not supported by this database driver.'),
        };
        $filterOptions = [
            'tahun_ini' => 'Tahun ini',
            'bulan_ini' => 'Bulan ini',
            'hari_ini' => 'Hari ini',
        ];
        $requestedFilter = $request->query('filter');
        $filter = is_string($requestedFilter) && array_key_exists($requestedFilter, $filterOptions)
            ? $requestedFilter
            : 'tahun_ini';

        [$startDate, $endDate, $bucketExpression, $chartTitle, $periodCaption] = match ($filter) {
            'bulan_ini' => [
                $today->copy()->startOfMonth(),
                $today->copy()->addDay(),
                $dateExpressions['day'],
                'Pemasukan harian bulan ini',
                $today->locale('id')->translatedFormat('F Y'),
            ],
            'hari_ini' => [
                $today->copy(),
                $today->copy()->addDay(),
                $dateExpressions['hour'],
                'Pemasukan per jam hari ini',
                $today->locale('id')->translatedFormat('d F Y'),
            ],
            default => [
                $today->copy()->startOfYear(),
                $today->copy()->addDay(),
                $dateExpressions['month'],
                'Pemasukan bulanan tahun ini',
                'Januari – Desember '.$today->year,
            ],
        };

        $paymentRows = DB::table('pembayaran')
            ->whereIn('status_pembayaran', ['lunas', 'berhasil'])
            ->where('tanggal_pembayaran', '>=', $startDate)
            ->where('tanggal_pembayaran', '<', $endDate)
            ->selectRaw($bucketExpression.' AS periode')
            ->selectRaw('COUNT(*) AS jumlah_pembayaran')
            ->selectRaw('SUM(nominal_pembayaran) AS total_pemasukan')
            ->groupByRaw($bucketExpression)
            ->orderByRaw('MIN(tanggal_pembayaran)')
            ->get()
            ->keyBy('periode');

        $bucketDefinitions = match ($filter) {
            'bulan_ini' => collect(range(0, $today->day - 1))
                ->map(function (int $dayOffset) use ($today): array {
                    $date = $today->copy()->startOfMonth()->addDays($dayOffset);

                    return [
                        'key' => $date->toDateString(),
                        'label' => $date->format('d'),
                        'description' => $date->locale('id')->translatedFormat('d F Y'),
                    ];
                }),
            'hari_ini' => collect(range(0, 23))
                ->map(fn (int $hour): array => [
                    'key' => $hour,
                    'label' => sprintf('%02d', $hour),
                    'description' => sprintf('%02d:00–%02d:59', $hour, $hour),
                ]),
            default => collect(range(1, 12))
                ->map(fn (int $month): array => [
                    'key' => sprintf('%d-%02d', $today->year, $month),
                    'label' => Carbon::create($today->year, $month, 1)->locale('id')->translatedFormat('M'),
                    'description' => Carbon::create($today->year, $month, 1)->locale('id')->translatedFormat('F Y'),
                ]),
        };

        $chartData = $bucketDefinitions
            ->map(function (array $bucket) use ($paymentRows): array {
                $payment = $paymentRows->get($bucket['key']);

                return [
                    ...$bucket,
                    'jumlah_pembayaran' => (int) ($payment->jumlah_pembayaran ?? 0),
                    'total_pemasukan' => (float) ($payment->total_pemasukan ?? 0),
                ];
            });

        $maxIncome = max(1, (float) $chartData->max('total_pemasukan'));
        $chartData = $chartData->map(function (array $bucket) use ($maxIncome): array {
            $bucket['bar_height'] = $bucket['total_pemasukan'] > 0
                ? max(4, ($bucket['total_pemasukan'] / $maxIncome) * 100)
                : 0;

            return $bucket;
        });

        $totalPemasukan = (float) $chartData->sum('total_pemasukan');
        $jumlahPembayaran = (int) $chartData->sum('jumlah_pembayaran');

        return view('dashboard.index', compact(
            'chartData',
            'chartTitle',
            'filter',
            'filterOptions',
            'jumlahPembayaran',
            'periodCaption',
            'totalPemasukan'
        ));
    }
}
