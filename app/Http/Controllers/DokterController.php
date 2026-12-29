<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DokterController extends Controller
{
    public function index(Request $request): View
    {
        $q = strtolower(trim((string) $request->query('q', '')));
        $status = trim((string) $request->query('status', ''));

        // Fallback data sementara dari sistem (bisa diganti sumber API/tabel SQL dokter saat sudah siap)
        $dokterRows = collect([
            [
                'id_dokter' => 'DR-001',
                'nama_dokter' => 'dr. Siti Aminah',
                'spesialisasi' => 'Dokter Umum',
                'poli' => 'Poli Umum',
                'jadwal' => 'Senin - Rabu (08.00 - 12.00)',
                'tarif_status' => 'Mengikuti sistem / belum diatur',
                'status' => 'aktif',
            ],
            [
                'id_dokter' => 'DR-002',
                'nama_dokter' => 'drg. Budi Santoso',
                'spesialisasi' => 'Dokter Gigi',
                'poli' => 'Poli Gigi',
                'jadwal' => 'Kamis - Sabtu (09.00 - 13.00)',
                'tarif_status' => 'Mengikuti sistem / belum diatur',
                'status' => 'aktif',
            ],
        ]);

        // Jika tabel `dokter` sudah ada di database, pakai data dari sana
        if (Schema::hasTable('dokter')) {
            $dokterRows = \DB::table('dokter')
                ->orderBy('nama_dokter')
                ->get()
                ->map(fn ($row) => [
                    'id_dokter' => $row->kode_dokter ?? $row->id ?? '-',
                    'nama_dokter' => $row->nama_dokter ?? $row->nama ?? '-',
                    'spesialisasi' => $row->spesialisasi ?? '-',
                    'poli' => $row->poli ?? '-',
                    'jadwal' => $row->jadwal_praktik ?? $row->jadwal ?? '-',
                    'tarif_status' => isset($row->tarif_konsultasi) && $row->tarif_konsultasi !== null
                        ? 'Rp ' . number_format((float) $row->tarif_konsultasi, 0, ',', '.')
                        : 'Mengikuti sistem / belum diatur',
                    'status' => $row->status ?? 'aktif',
                ]);
        }

        $dokter = $dokterRows
            ->when($q !== '', function ($col) use ($q) {
                return $col->filter(function ($item) use ($q) {
                    return str_contains(strtolower((string) $item['id_dokter']), $q)
                        || str_contains(strtolower((string) $item['nama_dokter']), $q)
                        || str_contains(strtolower((string) $item['poli']), $q);
                });
            })
            ->when($status !== '', fn ($col) => $col->where('status', $status))
            ->values();

        return view('dokter.index', compact('dokter', 'q', 'status'));
    }
}