<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\DetailTransaksi;
use App\Models\Diskon;
use App\Models\Layanan;
use App\Models\ObatLog;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\SuratKeteranganSehat;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RekamMedisController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $records = RekamMedis::with(['pasien', 'petugas', 'transaksi'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where('no_kunjungan', 'like', "%{$q}%")
                    ->orWhereHas('pasien', fn ($p) => $p
                        ->where('nama_pasien', 'like', "%{$q}%")
                        ->orWhere('no_rm', 'like', "%{$q}%")
                        ->orWhere('nim_ktm', 'like', "%{$q}%"));
            })
            ->orderByDesc('tanggal_periksa')
            ->paginate(12)
            ->withQueryString();

        return view('rekam_medis.index', compact('records', 'q'));
    }

    public function create(Request $request): View
    {
        $pasienList = Pasien::orderBy('nama_pasien')->get();
        $layananList = Layanan::where('is_active', true)->orderBy('jenis_item')->orderBy('nama_layanan')->get();
        $selectedPasienId = $request->query('pasien_id');

        return view('rekam_medis.create', compact('pasienList', 'layananList', 'selectedPasienId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pasien_id' => ['required', 'exists:pasien,id'],
            'poli_tujuan' => ['required', 'string', 'max:60'],
            'keluhan' => ['nullable', 'string', 'max:1000'],
            'catatan_pelayanan' => ['nullable', 'string', 'max:1000'],
            'hasil_pemeriksaan' => ['required', 'string', 'max:120'],
            'berat_badan' => ['nullable', 'string', 'max:20'],
            'tinggi_badan' => ['nullable', 'string', 'max:20'],
            'tekanan_darah' => ['nullable', 'string', 'max:30'],
            'golongan_darah' => ['nullable', 'string', 'max:5'],
            'status_verifikasi_diskon' => ['nullable', 'boolean'],
            'buat_tagihan' => ['nullable', 'boolean'],
            'buat_sks' => ['nullable', 'boolean'],
            'keperluan_sks' => ['nullable', 'string', 'max:160'],
            'layanan_ids' => ['nullable', 'array'],
            'layanan_ids.*' => ['distinct', 'exists:layanan,id'],
        ]);

        $rm = DB::transaction(function () use ($validated, $request) {
            $pasien = Pasien::findOrFail($validated['pasien_id']);
            $verifikasiDiskon = $request->boolean('status_verifikasi_diskon', $pasien->isWargaUnisa());
            $selectedIds = $validated['layanan_ids'] ?? [];
            $layananList = Layanan::query()
                ->whereIn('id', $selectedIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($layananList->count() !== count($selectedIds)) {
                throw ValidationException::withMessages([
                    'layanan_ids' => 'Salah satu layanan yang dipilih tidak lagi tersedia.',
                ]);
            }

            foreach ($layananList as $layanan) {
                if (! $layanan->is_active) {
                    throw ValidationException::withMessages([
                        'layanan_ids' => "Layanan {$layanan->nama_layanan} tidak aktif.",
                    ]);
                }
                if ($layanan->jenis_item === 'obat' && $layanan->stok !== null && $layanan->stok < 1) {
                    throw ValidationException::withMessages([
                        'layanan_ids' => "Stok {$layanan->nama_layanan} tidak mencukupi.",
                    ]);
                }
            }

            $prefix = 'KJ-'.now()->format('ymd').'-';
            $last = RekamMedis::where('no_kunjungan', 'like', $prefix.'%')->orderByDesc('id')->value('no_kunjungan');
            $seq = $last ? ((int) explode('-', $last)[2]) + 1 : 1;
            $noKunjungan = $prefix.str_pad((string) $seq, 3, '0', STR_PAD_LEFT);

            $rm = RekamMedis::create([
                'no_kunjungan' => $noKunjungan,
                'pasien_id' => $pasien->id,
                'user_id' => Auth::id(),
                'tanggal_periksa' => now(),
                'poli_tujuan' => $validated['poli_tujuan'],
                'keluhan' => $validated['keluhan'] ?? null,
                'catatan_pelayanan' => $validated['catatan_pelayanan'] ?? null,
                'hasil_pemeriksaan' => $validated['hasil_pemeriksaan'],
                'berat_badan' => $validated['berat_badan'] ?? null,
                'tinggi_badan' => $validated['tinggi_badan'] ?? null,
                'tekanan_darah' => $validated['tekanan_darah'] ?? null,
                'golongan_darah' => $validated['golongan_darah'] ?? null,
                'status_verifikasi_diskon' => $verifikasiDiskon,
            ]);

            $antrian = Antrian::createForPatient(
                $pasien,
                $rm->poli_tujuan,
                $rm,
                Auth::user(),
                'rme',
                "Kunjungan {$rm->no_kunjungan}",
            );

            $transaksi = null;
            if ($request->boolean('buat_tagihan', true)) {
                $diskonId = null;
                if ($verifikasiDiskon && $pasien->isWargaUnisa()) {
                    $diskon = Diskon::where('status_diskon', 'aktif')
                        ->where('target_warga', $pasien->status_warga)
                        ->orderByDesc('nilai_diskon')
                        ->first()
                        ?? Diskon::where('status_diskon', 'aktif')
                            ->where('target_warga', 'mahasiswa_unisa')
                            ->first();
                    $diskonId = $diskon?->id;
                }

                $transaksi = Transaksi::create([
                    'kode_transaksi' => Transaksi::generateKode(),
                    'pasien_id' => $pasien->id,
                    'rekam_medis_id' => $rm->id,
                    'antrian_id' => $antrian->id,
                    'user_id' => Auth::id(),
                    'diskon_id' => $diskonId,
                    'tanggal_transaksi' => now(),
                    'status_pembayaran' => 'belum_dibayar',
                    'catatan' => "RME {$rm->no_kunjungan} - {$rm->poli_tujuan}",
                ]);

                foreach ($selectedIds as $layananId) {
                    $layanan = $layananList[$layananId];

                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'layanan_id' => $layanan->id,
                        'nama_item' => $layanan->nama_layanan,
                        'jenis_item' => $layanan->jenis_item,
                        'jumlah' => 1,
                        'harga_satuan' => $layanan->tarif_layanan,
                        'subtotal' => $layanan->tarif_layanan,
                        'kena_diskon' => $layanan->jenis_item !== 'sks',
                    ]);

                    if ($layanan->jenis_item === 'obat' && $layanan->stok !== null) {
                        $sebelum = $layanan->stok;
                        $sesudah = $sebelum - 1;
                        $layanan->update(['stok' => $sesudah]);
                        ObatLog::create([
                            'layanan_id' => $layanan->id,
                            'tipe' => 'keluar',
                            'jumlah' => 1,
                            'stok_sebelum' => $sebelum,
                            'stok_sesudah' => $sesudah,
                            'keterangan' => "Otomatis dari RME {$rm->no_kunjungan}",
                            'transaksi_id' => $transaksi->id,
                            'user_id' => Auth::id(),
                            'tanggal' => now(),
                        ]);
                    }
                }

                $transaksi->hitungUlangTotal();
            }

            if ($request->boolean('buat_sks')) {
                SuratKeteranganSehat::create([
                    'nomor_surat' => SuratKeteranganSehat::generateNomorSurat(),
                    'pasien_id' => $pasien->id,
                    'rekam_medis_id' => $rm->id,
                    'transaksi_id' => $transaksi?->id,
                    'user_id' => Auth::id(),
                    'tanggal_terbit' => now()->toDateString(),
                    'keperluan' => $validated['keperluan_sks'] ?: 'Administrasi Kampus / Ujian',
                    'hasil_pemeriksaan' => $validated['hasil_pemeriksaan'],
                    'berat_badan' => $validated['berat_badan'] ?? null,
                    'tinggi_badan' => $validated['tinggi_badan'] ?? null,
                    'tekanan_darah' => $validated['tekanan_darah'] ?? null,
                    'golongan_darah' => $validated['golongan_darah'] ?? null,
                    'status_validasi' => 'tervalidasi',
                ]);
            }

            return $rm;
        });

        return redirect()->route('rekam-medis.show', $rm)
            ->with('success', "RME {$rm->no_kunjungan} berhasil disimpan dan diteruskan ke antrean kasir.");
    }

    public function show(RekamMedis $rekam_medi): View
    {
        $rekam_medi->load(['pasien', 'petugas', 'transaksi.detailTransaksi', 'suratKeteranganSehat']);

        return view('rekam_medis.show', ['rm' => $rekam_medi]);
    }

    public function destroy(RekamMedis $rekam_medi): RedirectResponse
    {
        $no = $rekam_medi->no_kunjungan;
        $rekam_medi->delete();

        return redirect()->route('rekam-medis.index')
            ->with('success', "Rekam medis {$no} berhasil dihapus.");
    }
}
