<?php

namespace App\Http\Controllers;

use App\Models\DokumenRme;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DokumenRmeController extends Controller
{
    // Menampilkan daftar dokumen dari RME
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $dokumen = DokumenRme::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('no_rm', 'like', "%{$q}%")
                    ->orWhere('nama_pasien', 'like', "%{$q}%")
                    ->orWhere('nama_file', 'like', "%{$q}%");
            })
            ->orderByDesc('tanggal_terbit')
            ->paginate(15)
            ->withQueryString();

        return view('dokumen-rme.index', compact('dokumen', 'q'));
    }

    // Menerima metadata dari sistem RME
    public function terima(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'external_id' => ['required', 'string', 'max:100'],
            'nomor_dokumen' => ['nullable', 'string', 'max:100'],
            'jenis_dokumen' => ['required', 'string', 'max:50'],
            'no_rm' => ['required', 'string', 'max:50'],
            'nama_pasien' => ['nullable', 'string', 'max:255'],
            'nama_file' => ['required', 'string', 'max:255'],
            'mime_type' => ['nullable', 'string', 'max:100'],
            'ukuran_file' => ['nullable', 'integer', 'min:0'],
            'file_url' => ['nullable', 'url', 'max:2048'],
            'tanggal_terbit' => ['nullable', 'date'],
        ]);

        $dokumen = DokumenRme::updateOrCreate(
            ['external_id' => $validated['external_id']],
            [
                ...$validated,
                'status' => 'tersedia',
                'diterima_pada' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Metadata dokumen RME berhasil diterima.',
            'data' => $dokumen,
        ]);
    }
}
