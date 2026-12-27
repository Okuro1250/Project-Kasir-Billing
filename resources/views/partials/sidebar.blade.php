<nav class="sidebar-nav">

    {{-- DASHBOARD: SEMUA ROLE --}}
    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    {{-- DATA PASIEN: ADMIN, KASIR, PETUGAS KLINIK --}}
    @hasanyrole('admin|kasir|petugas_klinik')
        <a href="{{ route('pasien.index') }}"
           class="{{ request()->routeIs('pasien.*') ? 'active' : '' }}">
            Data Pasien
        </a>
    @endhasanyrole

    {{-- REKAM MEDIS DAN SKS: ADMIN, PETUGAS KLINIK --}}
    @hasanyrole('admin|petugas_klinik')

        <a href="{{ route('rekam-medis.index') }}"
           class="{{ request()->routeIs('rekam-medis.*') ? 'active' : '' }}">
            Rekam Medis
        </a>

        <a href="{{ route('sks.index') }}"
           class="{{ request()->routeIs('sks.*') ? 'active' : '' }}">
            Surat Keterangan Sehat
        </a>

    @endhasanyrole

    {{-- TRANSAKSI: ADMIN DAN KASIR --}}
    @hasanyrole('admin|kasir')

        <a href="{{ route('transaksi.index') }}"
           class="{{ request()->routeIs('transaksi.index') ? 'active' : '' }}">
            Transaksi Billing
        </a>

        <a href="{{ route('transaksi.riwayat') }}"
           class="{{ request()->routeIs('transaksi.riwayat', 'transaksi.show', 'transaksi.struk') ? 'active' : '' }}">
            Riwayat Transaksi
        </a>

    @endhasanyrole

    {{-- LAPORAN --}}
    @hasanyrole('admin|kasir|petugas_klinik')

        <a href="{{ route('laporan.index') }}"
           class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            Laporan
        </a>

    @endhasanyrole

    {{-- MASTER DATA: KHUSUS ADMIN --}}
    @role('admin')

        <div class="sidebar-section">
            MASTER DATA
        </div>

        <a href="{{ route('layanan.index') }}"
           class="{{ request()->routeIs('layanan.*') ? 'active' : '' }}">
            Data Layanan
        </a>

        <a href="{{ route('diskon.index') }}"
           class="{{ request()->routeIs('diskon.*') ? 'active' : '' }}">
            Data Diskon
        </a>

        <a href="{{ route('metode-pembayaran.index') }}"
           class="{{ request()->routeIs('metode-pembayaran.*') ? 'active' : '' }}">
            Metode Pembayaran
        </a>

        <a href="{{ route('users.index') }}"
           class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
            Manajemen Pengguna
        </a>

    @endrole

    {{-- BANTUAN: SEMUA ROLE --}}
    <a href="{{ route('bantuan.index') }}"
       class="{{ request()->routeIs('bantuan.*') ? 'active' : '' }}">
        Bantuan
    </a>

</nav>