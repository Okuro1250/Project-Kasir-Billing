<?php

namespace App\Http\Controllers;

use App\Models\DokumenTerbit;
use App\Models\Pasien;
use App\Models\RekamMedis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DokumenKlinisController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $dokumen = DokumenTerbit::with(['pasien', 'rekamMedis', 'penerbit'])
            ->when($q !== '', fn ($query) => $query
                ->where('nomor_dokumen', 'like', "%{$q}%")
                ->orWhereHas('pasien', fn ($pasien) => $pasien
                    ->where('nama_pasien', 'like', "%{$q}%")
                    ->orWhere('no_rm', 'like', "%{$q}%")))
            ->orderByDesc('tanggal_terbit')
            ->paginate(15)
            ->withQueryString();

        return view('dokumen.index', compact('dokumen', 'q'));
    }

    public function create(): View
    {
        $pasienList = Pasien::orderBy('nama_pasien')->get();
        $rekamMedisList = RekamMedis::with('pasien')->orderByDesc('tanggal_periksa')->limit(100)->get();
        $jenisDokumen = [
            'surat_rujukan' => 'Surat Rujukan',
            'surat_sehat' => 'Surat Keterangan Sehat',
            'surat_sakit' => 'Surat Keterangan Sakit',
            'resume_medis' => 'Resume Medis',
        ];

        return view('dokumen.create', compact('pasienList', 'rekamMedisList', 'jenisDokumen'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_dokumen' => ['required', Rule::in(['surat_rujukan', 'surat_sehat', 'surat_sakit', 'resume_medis'])],
            'pasien_id' => ['required', 'exists:pasien,id'],
            'rekam_medis_id' => ['nullable', 'exists:rekam_medis,id'],
            'tanggal_terbit' => ['required', 'date'],
            'keperluan' => ['nullable', 'string', 'max:200'],
            'diagnosis' => ['nullable', 'string', 'max:200'],
            'isi_dokumen' => ['nullable', 'string', 'max:10000'],
            'rekomendasi' => ['nullable', 'string', 'max:5000'],
            'tujuan_rujukan' => ['required_if:jenis_dokumen,surat_rujukan', 'nullable', 'string', 'max:200'],
        ]);

        if (! empty($validated['rekam_medis_id'])) {
            $matchingVisit = RekamMedis::query()
                ->where('pasien_id', $validated['pasien_id'])
                ->whereKey($validated['rekam_medis_id'])
                ->exists();

            if (! $matchingVisit) {
                throw ValidationException::withMessages([
                    'rekam_medis_id' => 'Kunjungan yang dipilih bukan milik pasien tersebut.',
                ]);
            }
        }

        $dokumen = DokumenTerbit::create([
            ...$validated,
            'nomor_dokumen' => DokumenTerbit::generateNomor($validated['jenis_dokumen']),
            'user_id' => Auth::id(),
            'status_validasi' => 'tervalidasi',
        ]);

        return redirect()->route('dokumen-klinis.index')
            ->with('success', "{$dokumen->jenis_dokumen} {$dokumen->nomor_dokumen} berhasil diterbitkan.");
    }

    public function cetak(DokumenTerbit $dokumen): View
    {
        $dokumen->load(['pasien', 'rekamMedis', 'penerbit']);

        return view('dokumen.cetak', compact('dokumen'));
    }
}
