<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PasienController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $pasien = Pasien::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_pasien', 'like', "%{$q}%")
                        ->orWhere('no_rm', 'like', "%{$q}%")
                        ->orWhere('nim_ktm', 'like', "%{$q}%")
                        ->orWhere('no_telepon', 'like', "%{$q}%");
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status_warga', $status))
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('pasien.index', compact('pasien', 'q', 'status'));
    }

    public function create(): View
    {
        $nextRm = $this->generateNoRm();

        return view('pasien.create', compact('nextRm'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_rm' => ['required', 'string', 'max:30', 'unique:pasien,no_rm'],
            'nim_ktm' => ['nullable', 'string', 'max:40', 'unique:pasien,nim_ktm'],
            'nama_pasien' => ['required', 'string', 'max:120'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'status_warga' => ['required', Rule::in(['mahasiswa_unisa', 'sivitas_unisa', 'umum'])],
            'poli_tujuan' => ['required', 'string', 'max:60'],
        ]);

        if (($validated['nim_ktm'] ?? '') === '') {
            $validated['nim_ktm'] = null;
        }

        $p = Pasien::create($validated);

        return redirect()->route('pasien.show', $p)
            ->with('success', "Data pasien {$p->nama_pasien} ({$p->no_rm}) berhasil disimpan.");
    }

    public function show(Pasien $pasien): View
    {
        $pasien->load([
            'rekamMedis' => fn ($q) => $q->orderByDesc('tanggal_periksa'),
            'transaksi' => fn ($q) => $q->orderByDesc('tanggal_transaksi'),
            'suratKeteranganSehat' => fn ($q) => $q->orderByDesc('tanggal_terbit'),
        ]);

        $totalTunggakan = (float) $pasien->transaksi->sum('sisa_tunggakan');

        return view('pasien.show', compact('pasien', 'totalTunggakan'));
    }

    public function edit(Pasien $pasien): View
    {
        return view('pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien): RedirectResponse
    {
        $validated = $request->validate([
            'no_rm' => ['required', 'string', 'max:30', Rule::unique('pasien', 'no_rm')->ignore($pasien->id)],
            'nim_ktm' => ['nullable', 'string', 'max:40', Rule::unique('pasien', 'nim_ktm')->ignore($pasien->id)],
            'nama_pasien' => ['required', 'string', 'max:120'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'status_warga' => ['required', Rule::in(['mahasiswa_unisa', 'sivitas_unisa', 'umum'])],
            'poli_tujuan' => ['required', 'string', 'max:60'],
        ]);

        if (($validated['nim_ktm'] ?? '') === '') {
            $validated['nim_ktm'] = null;
        }

        $pasien->update($validated);

        return redirect()->route('pasien.show', $pasien)
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien): RedirectResponse
    {
        if (
            $pasien->rekamMedis()->exists()
            || $pasien->transaksi()->exists()
            || $pasien->suratKeteranganSehat()->exists()
            || $pasien->antrean()->exists()
            || $pasien->dokumenTerbit()->exists()
            || $pasien->resep()->exists()
        ) {
            return back()->with('error', 'Pasien yang sudah memiliki riwayat klinis atau transaksi tidak dapat dihapus.');
        }

        $nama = $pasien->nama_pasien;
        $pasien->delete();

        return redirect()->route('pasien.index')
            ->with('success', "Data pasien {$nama} berhasil dihapus.");
    }

    private function generateNoRm(): string
    {
        $year = now()->format('Y');
        $prefix = "RM-{$year}-";
        $last = Pasien::where('no_rm', 'like', $prefix.'%')->orderByDesc('id')->value('no_rm');

        $seq = 1;
        if ($last) {
            $parts = explode('-', $last);
            $seq = ((int) end($parts)) + 1;
        }

        return $prefix.str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
    }
}
