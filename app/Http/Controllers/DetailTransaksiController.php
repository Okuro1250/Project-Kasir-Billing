<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DetailTransaksiController extends Controller
{
    public function index(): View
    {
        $obatList = DetailTransaksi::query()
            ->join(
                'db_iventoriobat.obat as obat',
                'detail_transaksi.id_obat',
                '=',
                'obat.id'
            )
            ->where('detail_transaksi.jenis_item', 'obat')
            ->orderBy('obat.harga_satuan', 'asc')
            ->select(
                'detail_transaksi.*',
                'obat.kode_obat',
                'obat.nama_obat as nama_obat_master',
                'obat.harga_satuan as harga_master_obat',
                'obat.stok'
            )
            ->get();

        return view('detail_transaksi.index', compact('obatList'));
    }
}
