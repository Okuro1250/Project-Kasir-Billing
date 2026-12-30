<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\AntrianResep;
use App\Models\Layanan;
use App\Models\MasterStatusAntrian;
use App\Models\ObatLog;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\RiwayatAntrianResep;
use App\Models\RiwayatTransisiStatus;
use App\Models\RmeItemResep;
use App\Models\RmeResep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AntrianController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date'],
            'poli' => ['nullable', 'string', 'max:60'],
        ]);
        $tanggal = $validated['tanggal'] ?? today()->toDateString();
        $poli = $validated['poli'] ?? '';

        $antrian = Antrian::with(['pasien', 'rekamMedis', 'status', 'riwayatStatus.statusSesudah'])
            ->whereDate('tanggal_antrian', $tanggal)
            ->when($poli !== '', fn ($query) => $query->where('poli_tujuan', $poli))
            ->orderBy('id')
            ->get();
        $pasienList = Pasien::orderBy('nama_pasien')->get();
        $statuses = MasterStatusAntrian::orderBy('urutan')->get();
        $poliList = Antrian::query()->select('poli_tujuan')->distinct()->orderBy('poli_tujuan')->pluck('poli_tujuan');

        return view('antrian.index', compact('antrian', 'pasienList', 'statuses', 'poliList', 'tanggal', 'poli'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pasien_id' => ['required', 'exists:pasien,id'],
            'poli_tujuan' => ['required', 'string', 'max:60'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $antrian = DB::transaction(function () use ($validated): Antrian {
            $pasien = Pasien::findOrFail($validated['pasien_id']);

            return Antrian::createForPatient(
                $pasien,
                $validated['poli_tujuan'],
                null,
                Auth::user(),
                'pendaftaran',
                $validated['catatan'] ?? null,
            );
        });

        return redirect()->route('antrian.index')
            ->with('success', "Antrean {$antrian->nomor_antrian} berhasil dibuat.");
    }

    public function updateStatus(Request $request, Antrian $antrian): RedirectResponse
    {
        $validated = $request->validate([
            'status_id' => ['required', 'exists:master_status_antrian,id'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $updated = DB::transaction(function () use ($antrian, $validated): bool {
            $antrian = Antrian::query()->lockForUpdate()->findOrFail($antrian->id);
            $statusSebelum = MasterStatusAntrian::findOrFail($antrian->status_id);
            $statusSesudah = MasterStatusAntrian::findOrFail($validated['status_id']);

            if ($statusSebelum->is_final || $statusSesudah->id === $statusSebelum->id) {
                return false;
            }

            if ($statusSesudah->kode !== 'batal' && $statusSesudah->urutan <= $statusSebelum->urutan) {
                return false;
            }

            $antrian->update(['status_id' => $statusSesudah->id]);
            RiwayatTransisiStatus::create([
                'antrian_id' => $antrian->id,
                'status_sebelum_id' => $statusSebelum->id,
                'status_sesudah_id' => $statusSesudah->id,
                'user_id' => Auth::id(),
                'catatan' => $validated['catatan'] ?? null,
                'berubah_pada' => now(),
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Status antrean sudah final atau tidak dapat mundur.');
        }

        return back()->with('success', 'Status antrean berhasil diperbarui.');
    }

    public function resep(): View
    {
        $antrianResep = AntrianResep::with([
            'pasien',
            'rekamMedis',
            'status',
            'resep.itemResep.layanan',
            'riwayatStatus.statusSesudah',
        ])
            ->whereDate('tanggal_antrian', today())
            ->orderBy('id')
            ->get();
        $rekamMedisList = RekamMedis::with('pasien')->orderByDesc('tanggal_periksa')->limit(50)->get();
        $obatList = Layanan::where('jenis_item', 'obat')->where('is_active', true)->orderBy('nama_layanan')->get();
        $statuses = MasterStatusAntrian::orderBy('urutan')->get();

        return view('antrian.resep', compact('antrianResep', 'rekamMedisList', 'obatList', 'statuses'));
    }

    public function storeResep(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rekam_medis_id' => ['required', 'exists:rekam_medis,id'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.layanan_id' => ['required', 'distinct', 'exists:layanan,id'],
            'items.*.dosis' => ['nullable', 'string', 'max:100'],
            'items.*.frekuensi' => ['nullable', 'string', 'max:100'],
            'items.*.durasi' => ['nullable', 'string', 'max:100'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
            'items.*.instruksi' => ['nullable', 'string', 'max:500'],
        ]);

        $antrianResep = DB::transaction(function () use ($validated): AntrianResep {
            $rekamMedis = RekamMedis::findOrFail($validated['rekam_medis_id']);
            $resep = RmeResep::create([
                'nomor_resep' => 'TMP-'.Str::ulid(),
                'rekam_medis_id' => $rekamMedis->id,
                'pasien_id' => $rekamMedis->pasien_id,
                'user_id' => Auth::id(),
                'tanggal_resep' => now(),
                'status' => 'menunggu',
                'catatan' => $validated['catatan'] ?? null,
            ]);
            $resep->update([
                'nomor_resep' => 'RSP-'.now()->format('Ymd').'-'.str_pad((string) $resep->id, 5, '0', STR_PAD_LEFT),
            ]);

            foreach ($validated['items'] as $item) {
                $obat = Layanan::where('jenis_item', 'obat')->where('is_active', true)->find($item['layanan_id']);
                if (! $obat) {
                    throw ValidationException::withMessages([
                        'items' => 'Resep hanya dapat berisi obat aktif yang terdaftar.',
                    ]);
                }

                if ($obat->stok !== null && $obat->stok < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$obat->nama_layanan} tidak mencukupi.",
                    ]);
                }

                RmeItemResep::create([
                    'rme_resep_id' => $resep->id,
                    'layanan_id' => $obat->id,
                    'nama_obat' => $obat->nama_layanan,
                    'dosis' => $item['dosis'] ?? null,
                    'frekuensi' => $item['frekuensi'] ?? null,
                    'durasi' => $item['durasi'] ?? null,
                    'jumlah' => $item['jumlah'],
                    'instruksi' => $item['instruksi'] ?? null,
                ]);
            }

            $statusMenunggu = MasterStatusAntrian::where('kode', 'menunggu')->firstOrFail();
            $antrianResep = AntrianResep::create([
                'nomor_antrian' => 'TMP-'.Str::ulid(),
                'tanggal_antrian' => today(),
                'rme_resep_id' => $resep->id,
                'pasien_id' => $rekamMedis->pasien_id,
                'rekam_medis_id' => $rekamMedis->id,
                'status_id' => $statusMenunggu->id,
                'created_by' => Auth::id(),
                'catatan' => $validated['catatan'] ?? null,
            ]);
            $antrianResep->update([
                'nomor_antrian' => 'R-'.str_pad((string) $antrianResep->id, 3, '0', STR_PAD_LEFT),
            ]);
            RiwayatAntrianResep::create([
                'antrian_resep_id' => $antrianResep->id,
                'status_sesudah_id' => $statusMenunggu->id,
                'user_id' => Auth::id(),
                'catatan' => 'Antrean resep dibuat.',
                'berubah_pada' => now(),
            ]);

            return $antrianResep;
        });

        return redirect()->route('antrian.resep')
            ->with('success', "Resep {$antrianResep->resep->nomor_resep} masuk antrean farmasi.");
    }

    public function updateResepStatus(Request $request, AntrianResep $antrianResep): RedirectResponse
    {
        $validated = $request->validate([
            'status_id' => ['required', 'exists:master_status_antrian,id'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($antrianResep, $validated): void {
            $antrianResep = AntrianResep::query()->lockForUpdate()->with('resep.itemResep')->findOrFail($antrianResep->id);
            $statusSebelum = MasterStatusAntrian::findOrFail($antrianResep->status_id);
            $statusSesudah = MasterStatusAntrian::findOrFail($validated['status_id']);

            if ($statusSebelum->is_final || $statusSesudah->id === $statusSebelum->id) {
                throw ValidationException::withMessages([
                    'status_id' => 'Status antrean resep sudah final atau tidak berubah.',
                ]);
            }

            if ($statusSesudah->kode !== 'batal' && $statusSesudah->urutan <= $statusSebelum->urutan) {
                throw ValidationException::withMessages([
                    'status_id' => 'Status antrean resep tidak dapat mundur.',
                ]);
            }

            if ($statusSesudah->kode === 'selesai') {
                foreach ($antrianResep->resep->itemResep as $item) {
                    $obat = Layanan::query()->lockForUpdate()->find($item->layanan_id);
                    if (! $obat || $obat->stok === null) {
                        continue;
                    }
                    if ($obat->stok < $item->jumlah) {
                        throw ValidationException::withMessages([
                            'status_id' => "Stok {$item->nama_obat} tidak mencukupi untuk menyelesaikan resep.",
                        ]);
                    }

                    $stokSebelum = $obat->stok;
                    $obat->decrement('stok', $item->jumlah);
                    ObatLog::create([
                        'layanan_id' => $obat->id,
                        'tipe' => 'keluar',
                        'jumlah' => $item->jumlah,
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $obat->refresh()->stok,
                        'keterangan' => "Penyerahan resep {$antrianResep->resep->nomor_resep}",
                        'user_id' => Auth::id(),
                        'tanggal' => now(),
                    ]);
                }
            }

            $antrianResep->update(['status_id' => $statusSesudah->id]);
            $antrianResep->resep->update(['status' => $statusSesudah->kode]);
            RiwayatAntrianResep::create([
                'antrian_resep_id' => $antrianResep->id,
                'status_sebelum_id' => $statusSebelum->id,
                'status_sesudah_id' => $statusSesudah->id,
                'user_id' => Auth::id(),
                'catatan' => $validated['catatan'] ?? null,
                'berubah_pada' => now(),
            ]);
        });

        return back()->with('success', 'Status antrean resep berhasil diperbarui.');
    }
}
