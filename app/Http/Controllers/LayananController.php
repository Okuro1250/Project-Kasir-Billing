<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\ObatLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $jenis = trim((string) $request->query('jenis', ''));

        $layanan = Layanan::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nama_layanan', 'like', "%{$q}%")
                    ->orWhere('kode_layanan', 'like', "%{$q}%");
            })
            ->when($jenis !== '', fn ($query) => $query->where('jenis_item', $jenis))
            ->orderBy('jenis_item')
            ->orderBy('nama_layanan')
            ->paginate(15)
            ->withQueryString();

        $obatLogs = ObatLog::with(['layanan', 'user'])
            ->orderByDesc('tanggal')
            ->limit(10)
            ->get();

        return view('layanan.index', compact('layanan', 'obatLogs', 'q', 'jenis'));
    }

    public function create(): View
    {
        return view('layanan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_layanan' => ['required', 'string', 'max:30', 'unique:layanan,kode_layanan'],
            'nama_layanan' => ['required', 'string', 'max:120'],
            'jenis_item' => ['required', Rule::in(['konsultasi', 'tindakan', 'obat', 'sks'])],
            'deskripsi_layanan' => ['nullable', 'string', 'max:500'],
            'tarif_layanan' => ['required', 'numeric', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:30'],
            'stok' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        if ($validated['jenis_item'] !== 'obat') {
            $validated['stok'] = null;
        }

        $item = Layanan::create($validated);

        if ($item->jenis_item === 'obat' && $item->stok !== null && $item->stok > 0) {
            ObatLog::create([
                'layanan_id' => $item->id,
                'tipe' => 'masuk',
                'jumlah' => $item->stok,
                'stok_sebelum' => 0,
                'stok_sesudah' => $item->stok,
                'keterangan' => 'Stok awal obat',
                'user_id' => Auth::id(),
                'tanggal' => now(),
            ]);
        }

        return redirect()->route('layanan.index')
            ->with('success', "Tarif {$item->nama_layanan} berhasil ditambahkan.");
    }

    public function edit(Layanan $layanan): View
    {
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'kode_layanan' => ['required', 'string', 'max:30', Rule::unique('layanan', 'kode_layanan')->ignore($layanan->id)],
            'nama_layanan' => ['required', 'string', 'max:120'],
            'jenis_item' => ['required', Rule::in(['konsultasi', 'tindakan', 'obat', 'sks'])],
            'deskripsi_layanan' => ['nullable', 'string', 'max:500'],
            'tarif_layanan' => ['required', 'numeric', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:30'],
            'stok' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        if ($validated['jenis_item'] !== 'obat') {
            $validated['stok'] = null;
        }

        $layanan->update($validated);

        return redirect()->route('layanan.index')
            ->with('success', "Tarif {$layanan->nama_layanan} berhasil diperbarui.");
    }

    public function updateStok(Request $request, Layanan $layanan): RedirectResponse
    {
        if ($layanan->jenis_item !== 'obat') {
            return back()->with('error', 'Penyesuaian stok hanya berlaku untuk item obat.');
        }

        $validated = $request->validate([
            'tipe' => ['required', Rule::in(['masuk', 'keluar'])],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($layanan, $validated) {
            $sebelum = (int) ($layanan->stok ?? 0);
            $qty = (int) $validated['jumlah'];
            $sesudah = $validated['tipe'] === 'masuk' ? $sebelum + $qty : max(0, $sebelum - $qty);

            $layanan->update(['stok' => $sesudah]);

            ObatLog::create([
                'layanan_id' => $layanan->id,
                'tipe' => $validated['tipe'],
                'jumlah' => $qty,
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sesudah,
                'keterangan' => $validated['keterangan'] ?: 'Penyesuaian stok manual',
                'user_id' => Auth::id(),
                'tanggal' => now(),
            ]);
        });

        return back()->with('success', "Stok {$layanan->nama_layanan} berhasil diperbarui.");
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        if ($layanan->detailTransaksi()->exists() || $layanan->obatLogs()->exists() || $layanan->resep()->exists()) {
            return back()->with('error', 'Layanan yang sudah memiliki riwayat transaksi, stok, atau resep tidak dapat dihapus.');
        }

        $nama = $layanan->nama_layanan;
        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('success', "Data {$nama} berhasil dihapus.");
    }
}
