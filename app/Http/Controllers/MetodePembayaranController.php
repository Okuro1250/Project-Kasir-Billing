<?php

namespace App\Http\Controllers;

use App\Models\MetodePembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MetodePembayaranController extends Controller
{
    public function index(): View
    {
        $metode = MetodePembayaran::withCount('pembayaran')->orderBy('id')->get();

        return view('metode_pembayaran.index', compact('metode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:metode_pembayaran,kode'],
            'nama_metode' => ['required', 'string', 'max:60'],
            'icon' => ['nullable', 'string', 'max:40'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['kode'] = strtolower($validated['kode']);
        $validated['icon'] = $validated['icon'] ?: 'bi-wallet2';
        $validated['is_active'] = true;

        MetodePembayaran::create($validated);

        return back()->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function update(Request $request, MetodePembayaran $metodePembayaran): RedirectResponse
    {
        $validated = $request->validate([
            'nama_metode' => ['required', 'string', 'max:60'],
            'kode' => ['required', 'string', 'max:30', Rule::unique('metode_pembayaran', 'kode')->ignore($metodePembayaran->id)],
            'icon' => ['nullable', 'string', 'max:40'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $metodePembayaran->update($validated);

        return back()->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function destroy(MetodePembayaran $metodePembayaran): RedirectResponse
    {
        if ($metodePembayaran->pembayaran()->exists()) {
            return back()->with('error', 'Metode ini sudah digunakan dalam transaksi. Nonaktifkan saja.');
        }

        $metodePembayaran->delete();

        return back()->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
