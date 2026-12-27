<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class NavigationPageController extends Controller
{
    public function dashboard(): View
    {
        return $this->placeholder('Dashboard');
    }

    public function rekamMedis(): View
    {
        return $this->placeholder('Rekam Medis');
    }

    public function tagihan(): View
    {
        return $this->placeholder('Tagihan Pasien');
    }

    public function transaksi(): View
    {
        return $this->placeholder('Transaksi');
    }

    public function buktiPembayaran(): View
    {
        return $this->placeholder('Bukti Pembayaran');
    }

    public function dokumenKlinis(): View
    {
        return $this->placeholder('Dokumen Klinis');
    }

    public function riwayatTransaksi(): View
    {
        return $this->placeholder('Riwayat Transaksi');
    }

    public function tarifLayanan(): View
    {
        return $this->placeholder('Tarif Layanan');
    }

    public function diskon(): View
    {
        return $this->placeholder('Diskon');
    }

    private function placeholder(string $title): View
    {
        return view('pages.placeholder', compact('title'));
    }
}
