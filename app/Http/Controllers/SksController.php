<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\SuratKeteranganSehat;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SksController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $sksList = SuratKeteranganSehat::with(['pasien', 'transaksi', 'validator'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nomor_surat', 'like', "%{$q}%")
                    ->orWhereHas('pasien', fn ($p) => $p
                        ->where('nama_pasien', 'like', "%{$q}%")
                        ->orWhere('no_rm', 'like', "%{$q}%")
                        ->orWhere('nim_ktm', 'like', "%{$q}%"));
            })
            ->when($status !== '', fn ($query) => $query->where('status_validasi', $status))
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('sks.index', compact('sksList', 'q', 'status'));
    }

    public function create(Request $request): View
    {
        $pasienList = Pasien::orderBy('nama_pasien')->get();
        $transaksiList = Transaksi::with('pasien')->orderByDesc('id')->limit(30)->get();
        $rekamMedisList = RekamMedis::with('pasien')->orderByDesc('id')->limit(30)->get();
        $nomorSurat = SuratKeteranganSehat::generateNomorSurat();
        $selectedPasienId = $request->query('pasien_id');
        $selectedTransaksiId = $request->query('transaksi_id');

        return view('sks.create', compact(
            'pasienList', 'transaksiList', 'rekamMedisList', 'nomorSurat',
            'selectedPasienId', 'selectedTransaksiId'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_surat' => ['required', 'string', 'max:60', 'unique:surat_keterangan_sehat,nomor_surat'],
            'pasien_id' => ['required', 'exists:pasien,id'],
            'rekam_medis_id' => ['nullable', 'exists:rekam_medis,id'],
            'transaksi_id' => ['nullable', 'exists:transaksi,id'],
            'tanggal_terbit' => ['required', 'date'],
            'keperluan' => ['required', 'string', 'max:160'],
            'hasil_pemeriksaan' => ['required', 'string', 'max:160'],
            'berat_badan' => ['nullable', 'string', 'max:20'],
            'tinggi_badan' => ['nullable', 'string', 'max:20'],
            'tekanan_darah' => ['nullable', 'string', 'max:30'],
            'golongan_darah' => ['nullable', 'string', 'max:5'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'status_validasi' => ['required', 'in:menunggu,tervalidasi'],
        ]);

        if (
            ! empty($validated['rekam_medis_id'])
            && ! RekamMedis::where('pasien_id', $validated['pasien_id'])
                ->whereKey($validated['rekam_medis_id'])
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'rekam_medis_id' => 'Kunjungan yang dipilih bukan milik pasien tersebut.',
            ]);
        }

        if (
            ! empty($validated['transaksi_id'])
            && ! Transaksi::where('pasien_id', $validated['pasien_id'])
                ->whereKey($validated['transaksi_id'])
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'transaksi_id' => 'Transaksi yang dipilih bukan milik pasien tersebut.',
            ]);
        }

        $validated['user_id'] = Auth::id();
        $sks = SuratKeteranganSehat::create($validated);

        return redirect()->route('sks.index')
            ->with('success', "SKS {$sks->nomor_surat} berhasil dibuat.");
    }

    public function validasi(SuratKeteranganSehat $sks): RedirectResponse
    {
        $sks->update([
            'status_validasi' => 'tervalidasi',
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', "SKS {$sks->nomor_surat} telah divalidasi.");
    }

    public function cetak(SuratKeteranganSehat $sks): View
    {
        $sks->load(['pasien', 'rekamMedis', 'transaksi', 'validator']);

        return view('sks.cetak', compact('sks'));
    }

    public function destroy(SuratKeteranganSehat $sks): RedirectResponse
    {
        $no = $sks->nomor_surat;
        $sks->delete();

        return redirect()->route('sks.index')
            ->with('success', "SKS {$no} berhasil dihapus.");
    }
}
