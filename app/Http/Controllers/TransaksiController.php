<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Diskon;
use App\Models\Layanan;
use App\Models\MetodePembayaran;
use App\Models\ObatLog;
use App\Models\Pasien;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    /**
     * Halaman Kasir & Billing POS 3 kolom (sesuai mockup UI/UX SRS 4.3).
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $selectedId = $request->query('selected');
        $showAll = $request->boolean('semua');

        $antreanQuery = Transaksi::with(['pasien', 'detailTransaksi', 'diskon'])
            ->when(! $showAll, fn ($query) => $query->whereIn('status_pembayaran', ['belum_dibayar', 'dibayar_sebagian']))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_transaksi', 'like', "%{$q}%")
                        ->orWhereHas('pasien', fn ($p) => $p
                            ->where('nama_pasien', 'like', "%{$q}%")
                            ->orWhere('no_rm', 'like', "%{$q}%")
                            ->orWhere('nim_ktm', 'like', "%{$q}%"));
                });
            })
            ->orderByRaw("CASE status_pembayaran WHEN 'belum_dibayar' THEN 1 WHEN 'dibayar_sebagian' THEN 2 ELSE 3 END")
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id');

        $antrean = $antreanQuery->get();

        $activeTransaksi = null;
        if ($selectedId) {
            $activeTransaksi = Transaksi::with([
                'pasien', 'rekamMedis', 'diskon', 'kasir',
                'detailTransaksi.layanan',
                'pembayaran.metodePembayaran', 'pembayaran.kasir',
                'suratKeteranganSehat',
            ])->find($selectedId);
        }

        if (! $activeTransaksi && $antrean->isNotEmpty()) {
            $activeTransaksi = Transaksi::with([
                'pasien', 'rekamMedis', 'diskon', 'kasir',
                'detailTransaksi.layanan',
                'pembayaran.metodePembayaran', 'pembayaran.kasir',
                'suratKeteranganSehat',
            ])->find($antrean->first()->id);
        }

        $pasienList = Pasien::orderBy('nama_pasien')->get();
        $layananList = Layanan::where('is_active', true)->orderBy('jenis_item')->orderBy('nama_layanan')->get();
        $diskonList = Diskon::where('status_diskon', 'aktif')->orderBy('nama_diskon')->get();
        $metodeList = MetodePembayaran::where('is_active', true)->orderBy('id')->get();

        $jumlahAntrean = Transaksi::whereIn('status_pembayaran', ['belum_dibayar', 'dibayar_sebagian'])->count();

        return view('transaksi.index', compact(
            'antrean',
            'activeTransaksi',
            'pasienList',
            'layananList',
            'diskonList',
            'metodeList',
            'q',
            'showAll',
            'jumlahAntrean'
        ));
    }

    /**
     * Buat tagihan transaksi baru (UC-02).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pasien_id' => ['required', 'exists:pasien,id'],
            'diskon_id' => ['nullable', 'exists:diskon,id'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $pasien = Pasien::findOrFail($validated['pasien_id']);
        $diskonId = $validated['diskon_id'] ?? null;

        // Otomatis terapkan diskon DSM jika pasien adalah Warga UNISA dan user tidak memilih manual
        if ($diskonId === null && $pasien->isWargaUnisa()) {
            $autoDiskon = Diskon::where('status_diskon', 'aktif')
                ->where('target_warga', $pasien->status_warga)
                ->orderByDesc('nilai_diskon')
                ->first()
                ?? Diskon::where('status_diskon', 'aktif')
                    ->where('target_warga', 'mahasiswa_unisa')
                    ->first();
            $diskonId = $autoDiskon?->id;
        }

        $transaksi = Transaksi::create([
            'kode_transaksi' => Transaksi::generateKode(),
            'pasien_id' => $pasien->id,
            'user_id' => Auth::id(),
            'diskon_id' => $diskonId,
            'tanggal_transaksi' => now(),
            'status_pembayaran' => 'belum_dibayar',
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('transaksi.index', ['selected' => $transaksi->id])
            ->with('success', "Transaksi {$transaksi->kode_transaksi} untuk {$pasien->nama_pasien} berhasil dibuat.");
    }

    /**
     * Tambah item layanan / tindakan / obat / SKS ke tagihan (UC-02, FR-04).
     */
    public function tambahItem(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'layanan_id' => ['required', 'exists:layanan,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $errorMsg = null;
        DB::transaction(function () use ($transaksi, $validated, &$errorMsg) {
            $layanan = Layanan::lockForUpdate()->findOrFail($validated['layanan_id']);
            $qty = (int) $validated['jumlah'];

            if ($layanan->jenis_item === 'obat' && $layanan->stok !== null && $layanan->stok < $qty) {
                $errorMsg = "Stok {$layanan->nama_layanan} tidak mencukupi (sisa: {$layanan->stok}).";

                return;
            }

            $existing = DetailTransaksi::where('transaksi_id', $transaksi->id)
                ->where('layanan_id', $layanan->id)
                ->first();

            if ($existing) {
                $newQty = $existing->jumlah + $qty;
                $existing->update([
                    'jumlah' => $newQty,
                    'subtotal' => $newQty * (float) $existing->harga_satuan,
                ]);
            } else {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'dokter_id' => $transaksi->dokter_id,
                    'layanan_id' => $layanan->id,
                    'nama_item' => $layanan->nama_layanan,
                    'jenis_item' => $layanan->jenis_item,
                    'jumlah' => $qty,
                    'harga_satuan' => $layanan->tarif_layanan,
                    'subtotal' => $qty * (float) $layanan->tarif_layanan,
                    'kena_diskon' => $layanan->jenis_item !== 'sks', // SKS tidak kena diskon DSM 100%!
                ]);
            }

            if ($layanan->jenis_item === 'obat' && $layanan->stok !== null) {
                $sebelum = $layanan->stok;
                $sesudah = $sebelum - $qty;
                $layanan->update(['stok' => $sesudah]);

                ObatLog::create([
                    'layanan_id' => $layanan->id,
                    'tipe' => 'keluar',
                    'jumlah' => $qty,
                    'stok_sebelum' => $sebelum,
                    'stok_sesudah' => $sesudah,
                    'keterangan' => "Penjualan kasir {$transaksi->kode_transaksi}",
                    'transaksi_id' => $transaksi->id,
                    'user_id' => Auth::id(),
                    'tanggal' => now(),
                ]);
            }

            $transaksi->hitungUlangTotal();
        });

        if ($errorMsg) {
            return redirect()->route('transaksi.index', ['selected' => $transaksi->id])->with('error', $errorMsg);
        }

        return redirect()->route('transaksi.index', ['selected' => $transaksi->id])
            ->with('success', 'Item tagihan berhasil ditambahkan dan total diperbarui.');
    }

    /**
     * Hapus item dari tagihan & kembalikan stok jika item obat.
     */
    public function hapusItem(Transaksi $transaksi, DetailTransaksi $detail): RedirectResponse
    {
        if ($detail->transaksi_id !== $transaksi->id) {
            abort(404);
        }

        DB::transaction(function () use ($transaksi, $detail) {
            if ($detail->jenis_item === 'obat' && $detail->layanan_id) {
                $layanan = Layanan::lockForUpdate()->find($detail->layanan_id);
                if ($layanan && $layanan->stok !== null) {
                    $sebelum = $layanan->stok;
                    $sesudah = $sebelum + $detail->jumlah;
                    $layanan->update(['stok' => $sesudah]);

                    ObatLog::create([
                        'layanan_id' => $layanan->id,
                        'tipe' => 'masuk',
                        'jumlah' => $detail->jumlah,
                        'stok_sebelum' => $sebelum,
                        'stok_sesudah' => $sesudah,
                        'keterangan' => "Pembatalan item {$transaksi->kode_transaksi}",
                        'transaksi_id' => $transaksi->id,
                        'user_id' => Auth::id(),
                        'tanggal' => now(),
                    ]);
                }
            }

            $detail->delete();
            $transaksi->hitungUlangTotal();
        });

        return redirect()->route('transaksi.index', ['selected' => $transaksi->id])
            ->with('success', 'Item tagihan berhasil dihapus.');
    }

    /**
     * Terapkan atau lepas diskon pada transaksi (FR-03, FR-04).
     */
    public function terapkanDiskon(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'diskon_id' => ['nullable', 'exists:diskon,id'],
        ]);

        $transaksi->update(['diskon_id' => $validated['diskon_id'] ?: null]);
        $transaksi->hitungUlangTotal();

        return redirect()->route('transaksi.index', ['selected' => $transaksi->id])
            ->with('success', 'Ketentuan diskon berhasil diperbarui.');
    }

    /**
     * Hapus transaksi (hanya jika belum ada pembayaran berhasil).
     */
    public function destroy(Transaksi $transaksi): RedirectResponse
    {
        if ($transaksi->pembayaran()->where('status_pembayaran', 'berhasil')->exists()) {
            return back()->with('error', 'Transaksi yang sudah memiliki pembayaran berhasil tidak dapat dihapus.');
        }

        DB::transaction(function () use ($transaksi) {
            foreach ($transaksi->detailTransaksi as $detail) {
                if ($detail->jenis_item === 'obat' && $detail->layanan_id) {
                    $layanan = Layanan::find($detail->layanan_id);
                    if ($layanan && $layanan->stok !== null) {
                        $layanan->increment('stok', $detail->jumlah);
                    }
                }
            }
            $transaksi->delete();
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Riwayat Transaksi (FR-06, FR-10, UC-13).
     */
    public function riwayat(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $transaksi = Transaksi::with(['pasien', 'kasir', 'diskon', 'pembayaran.metodePembayaran'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_transaksi', 'like', "%{$q}%")
                        ->orWhereHas('pasien', fn ($p) => $p
                            ->where('nama_pasien', 'like', "%{$q}%")
                            ->orWhere('no_rm', 'like', "%{$q}%")
                            ->orWhere('nim_ktm', 'like', "%{$q}%"));
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status_pembayaran', $status))
            ->when($dari, fn ($query) => $query->whereDate('tanggal_transaksi', '>=', $dari))
            ->when($sampai, fn ($query) => $query->whereDate('tanggal_transaksi', '<=', $sampai))
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $totalTunggakan = (float) Transaksi::whereIn('status_pembayaran', ['belum_dibayar', 'dibayar_sebagian'])
            ->sum('sisa_tunggakan');

        return view('transaksi.riwayat', compact('transaksi', 'q', 'status', 'dari', 'sampai', 'totalTunggakan'));
    }

    /**
     * Detail lengkap transaksi & riwayat pembayaran.
     */
    public function show(Transaksi $transaksi): View
    {
        $transaksi->load([
            'pasien', 'rekamMedis', 'kasir', 'diskon',
            'detailTransaksi.layanan',
            'pembayaran.metodePembayaran', 'pembayaran.kasir',
            'suratKeteranganSehat',
        ]);

        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Cetak Struk / Kuitansi Pembayaran (FR-05, UC-09).
     */
    public function struk(Transaksi $transaksi): View
    {
        $transaksi->load([
            'pasien', 'kasir', 'diskon', 'detailTransaksi',
            'pembayaran' => fn ($q) => $q->where('status_pembayaran', 'berhasil')->orderBy('tanggal_pembayaran'),
            'pembayaran.metodePembayaran', 'pembayaran.kasir',
            'suratKeteranganSehat',
        ]);

        return view('transaksi.struk', compact('transaksi'));
    }
}
