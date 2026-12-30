<nav class="sidebar-nav">
    @if (auth()->user()->role !== 'petugas_klinik')
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
    @endif

    @if (auth()->user()->role === 'kasir')
        <a href="{{ route('dokumen-rme.index') }}"
   class="{{ request()->routeIs('dokumen-rme.*') ? 'active' : '' }}">
    Dokumen RME
</a>
        <div class="sidebar-section">OPERASIONAL KASIR</div>
        <a href="{{ route('rekam-medis.index') }}"
           class="{{ request()->routeIs('rekam-medis.*') ? 'active' : '' }}">
            Rekam Medis
        </a>
        <a href="{{ route('tagihan.index') }}"
           class="{{ request()->routeIs('tagihan.*') ? 'active' : '' }}">
            Tagihan Pasien
        </a>
        <a href="{{ route('transaksi.index') }}"
           class="{{ request()->routeIs('transaksi.index') ? 'active' : '' }}">
            Transaksi
        </a>
        <a href="{{ route('bukti-pembayaran.index') }}"
           class="{{ request()->routeIs('bukti-pembayaran.*') ? 'active' : '' }}">
            Bukti Pembayaran
        </a>
        <a href="{{ route('dokumen-klinis.index') }}"
           class="{{ request()->routeIs('dokumen-klinis.*') ? 'active' : '' }}">
            Dokumen Klinis
        </a>
        <a href="{{ route('antrian.index') }}"
           class="{{ request()->routeIs('antrian.*') ? 'active' : '' }}">
            Antrean Klinik
        </a>
        <a href="{{ route('laporan.index') }}"
           class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            Laporan
        </a>
    @endif

    @if (auth()->user()->role === 'admin')
        <a href="{{ route('sks.index') }}"
   class="{{ request()->routeIs('sks.*') ? 'active' : '' }}">
    Surat Keterangan Sehat (SKS)
</a>

<a href="{{ route('dokumen-klinis.index') }}"
   class="{{ request()->routeIs('dokumen-klinis.*') ? 'active' : '' }}">
    Surat Rujukan / Dokumen Klinis
</a>

<a href="{{ route('dokumen-rme.index') }}"
   class="{{ request()->routeIs('dokumen-rme.*') ? 'active' : '' }}">
    Dokumen RME
</a>
        <div class="sidebar-section">ADMINISTRASI KASIR</div>
        <a href="{{ route('riwayat-transaksi.index') }}"
           class="{{ request()->routeIs('riwayat-transaksi.*') ? 'active' : '' }}">
            Riwayat Transaksi
        </a>
        <a href="{{ route('tarif-layanan.index') }}"
           class="{{ request()->routeIs('tarif-layanan.*') ? 'active' : '' }}">
            Tarif Layanan
        </a>
        <a href="{{ route('diskon.index') }}"
           class="{{ request()->routeIs('diskon.*') ? 'active' : '' }}">
            Diskon
        </a>
        <a href="{{ route('metode-pembayaran.index') }}"
           class="{{ request()->routeIs('metode-pembayaran.*') ? 'active' : '' }}">
            Metode Pembayaran
        </a>
        <a href="{{ route('antrian.index') }}"
           class="{{ request()->routeIs('antrian.*') ? 'active' : '' }}">
            Antrean Klinik
        </a>
        <a href="{{ route('laporan.index') }}"
           class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            Laporan
        </a>
    @endif

    @if (auth()->user()->role === 'petugas_klinik')
        <a href="{{ route('sks.index') }}"
   class="{{ request()->routeIs('sks.*') ? 'active' : '' }}">
    Surat Keterangan Sehat (SKS)
</a>

<a href="{{ route('dokumen-rme.index') }}"
   class="{{ request()->routeIs('dokumen-rme.*') ? 'active' : '' }}">
    Dokumen RME
</a>
        <div class="sidebar-section">OPERASIONAL KLINIK</div>
        <a href="{{ route('pasien.index') }}"
           class="{{ request()->routeIs('pasien.*') ? 'active' : '' }}">
            Pendaftaran Pasien
        </a>
        <a href="{{ route('rekam-medis.index') }}"
           class="{{ request()->routeIs('rekam-medis.*') ? 'active' : '' }}">
            Rekam Medis
        </a>
        <a href="{{ route('antrian.index') }}"
           class="{{ request()->routeIs('antrian.*') ? 'active' : '' }}">
            Antrean Klinik
        </a>
        <a href="{{ route('antrian.resep') }}"
           class="{{ request()->routeIs('antrian.resep*') ? 'active' : '' }}">
            Antrean Resep
        </a>
        <a href="{{ route('dokumen-klinis.index') }}"
           class="{{ request()->routeIs('dokumen-klinis.*') ? 'active' : '' }}">
            Dokumen Klinis
        </a>
    @endif

</nav>
