<?php

namespace App\Http\Controllers;

use App\Models\Diskon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DiskonController extends Controller
{
    public function index(): View
    {
        $diskon = Diskon::orderByDesc('id')->paginate(12);

        return view('diskon.index', compact('diskon'));
    }

    public function create(): View
    {
        return view('diskon.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_diskon' => ['required', 'string', 'max:120'],
            'kategori_diskon' => ['required', Rule::in(['persen', 'nominal'])],
            'nilai_diskon' => ['required', 'numeric', 'min:0'],
            'target_warga' => ['nullable', Rule::in(['mahasiswa_unisa', 'sivitas_unisa', 'umum'])],
            'berlaku_untuk_sks' => ['nullable', 'boolean'],
            'status_diskon' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['berlaku_untuk_sks'] = $request->boolean('berlaku_untuk_sks');
        Diskon::create($validated);

        return redirect()->route('diskon.index')->with('success', 'Aturan diskon berhasil ditambahkan.');
    }

    public function edit(Diskon $diskon): View
    {
        return view('diskon.edit', compact('diskon'));
    }

    public function update(Request $request, Diskon $diskon): RedirectResponse
    {
        $validated = $request->validate([
            'nama_diskon' => ['required', 'string', 'max:120'],
            'kategori_diskon' => ['required', Rule::in(['persen', 'nominal'])],
            'nilai_diskon' => ['required', 'numeric', 'min:0'],
            'target_warga' => ['nullable', Rule::in(['mahasiswa_unisa', 'sivitas_unisa', 'umum'])],
            'berlaku_untuk_sks' => ['nullable', 'boolean'],
            'status_diskon' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['berlaku_untuk_sks'] = $request->boolean('berlaku_untuk_sks');
        $diskon->update($validated);

        return redirect()->route('diskon.index')->with('success', 'Aturan diskon berhasil diperbarui.');
    }

    public function destroy(Diskon $diskon): RedirectResponse
    {
        $diskon->delete();

        return redirect()->route('diskon.index')->with('success', 'Aturan diskon berhasil dihapus.');
    }
}
