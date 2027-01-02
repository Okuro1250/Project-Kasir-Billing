<?php

namespace App\Http\Controllers;

use App\Models\MetodePembayaran;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    /**
     * Proses & verifikasi pembayaran tunai, non-tunai, cicilan, atau klaim gratis DSM (FR-02, UC-06, UC-07, UC-08).
     */
    public function store(Request $request, Transaksi $transaksi): RedirectResponse
    {
        if ($transaksi->detailTransaksi()->count() === 0) {
            return back()->with('error', 'Tambahkan minimal 1 item layanan/obat/SKS sebelum memproses pembayaran.');
        }

        $validated = $request->validate([
            'metode_pembayaran_id' => [
                'required',
                Rule::exists('metode_pembayaran', 'id')->where('is_active', true),
            ],
            'nominal_bayar' => ['required', 'numeric', 'min:0'],
            'referensi_non_tunai' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'metode_pembayaran_id.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'nominal_bayar.required' => 'Masukkan nominal pembayaran.',
        ]);

        $metode = MetodePembayaran::findOrFail($validated['metode_pembayaran_id']);
        $nominalBayar = round((float) $validated['nominal_bayar'], 2);

        $errorMsg = null;
        $pembayaran = DB::transaction(function () use ($transaksi, $metode, $nominalBayar, $validated, &$errorMsg) {
            $transaksi = Transaksi::lockForUpdate()->findOrFail($transaksi->id);
            $transaksi->hitungUlangTotal();

            $sisa = (float) $transaksi->sisa_tunggakan;

            // Kasus Klaim Gratis DSM (total_akhir = 0)
            if ((float) $transaksi->total_akhir == 0.0) {
                $nominalDiterapkan = 0.0;
                $kembalian = 0.0;
            } else {
                if ($nominalBayar <= 0) {
                    $errorMsg = 'Nominal pembayaran harus lebih dari Rp 0 untuk tagihan berbayar.';

                    return null;
                }

                if ($sisa <= 0) {
                    $errorMsg = 'Tagihan ini sudah lunas dan tidak memiliki sisa tunggakan.';

                    return null;
                }

                // Non-tunai tidak boleh melebihi sisa tagihan; jika tunai hitung kembalian otomatis
                if ($nominalBayar >= $sisa) {
                    $nominalDiterapkan = $sisa;
                    $kembalian = $metode->isTunai() ? round($nominalBayar - $sisa, 2) : 0.0;
                    if (! $metode->isTunai() && $nominalBayar > $sisa) {
                        $errorMsg = 'Untuk pembayaran non-tunai, nominal tidak boleh melebihi sisa tagihan (Rp '.number_format($sisa, 0, ',', '.').').';

                        return null;
                    }
                } else {
                    // Pembayaran sebagian / cicilan (FR-11)
                    $nominalDiterapkan = $nominalBayar;
                    $kembalian = 0.0;
                }
            }

            $pay = Pembayaran::create([
                'kode_pembayaran' => Pembayaran::generateKode(),
                'transaksi_id' => $transaksi->id,
                'metode_pembayaran_id' => $metode->id,
                'user_id' => Auth::id(),
                'tanggal_pembayaran' => now(),
                'nominal_bayar' => $nominalBayar,
                'nominal_diterapkan' => $nominalDiterapkan,
                'kembalian' => $kembalian,
                'referensi_non_tunai' => $validated['referensi_non_tunai'] ?? null,
                'status_pembayaran' => 'berhasil',
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $transaksi->hitungUlangTotal();

            return $pay;
        });

        if ($errorMsg || ! $pembayaran) {
            return back()->with('error', $errorMsg ?: 'Pembayaran gagal diproses.');
        }

        $transaksi->refresh();
        $pesan = "Pembayaran {$pembayaran->kode_pembayaran} ({$metode->nama_metode}) berhasil diverifikasi.";
        if ((float) $pembayaran->kembalian > 0) {
            $pesan .= ' Kembalian: Rp '.number_format((float) $pembayaran->kembalian, 0, ',', '.').'.';
        }
        if ($transaksi->status_pembayaran === 'dibayar_sebagian') {
            $pesan .= ' Sisa tunggakan: Rp '.number_format((float) $transaksi->sisa_tunggakan, 0, ',', '.').'.';
        }

        return redirect()->route('transaksi.index', ['selected' => $transaksi->id, 'semua' => 1])
            ->with('success', $pesan);
    }

    public function batal(Pembayaran $pembayaran): RedirectResponse
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Pembatalan pembayaran hanya dapat dilakukan oleh Admin DSM.');
        }

        DB::transaction(function () use ($pembayaran) {
            $pembayaran->update(['status_pembayaran' => 'dibatalkan']);
            $pembayaran->transaksi->hitungUlangTotal();
        });

        return back()->with('success', "Pembayaran {$pembayaran->kode_pembayaran} berhasil dibatalkan.");
    }
}
