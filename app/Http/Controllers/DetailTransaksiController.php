<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DetailTransaksiController extends Controller
{
    public function index(): View
    {
        $obatList = DetailTransaksi::query()
            ->where('jenis_item', 'obat')
            ->get();

        $obatIds = $obatList->pluck('id_obat')->filter()->unique()->values();
        $obatMaster = $obatIds->isEmpty()
            ? collect()
            : DB::connection('inventori')
                ->table('obat')
                ->whereIn('id_obat', $obatIds)
                ->get(['id_obat', 'kode_obat', 'nama_obat', 'satuan'])
                ->keyBy('id_obat');

        foreach ($obatList as $detail) {
            $obat = $obatMaster->get($detail->id_obat);
            $detail->setAttribute('kode_obat', $obat?->kode_obat);
            $detail->setAttribute('nama_obat_master', $obat?->nama_obat);
            $detail->setAttribute('satuan_obat', $obat?->satuan);
        }

        $obatList = $obatList->sortBy(fn ($detail) => (float) $detail->harga_satuan)->values();

        return view('detail_transaksi.index', compact('obatList'));
    }
}
