<nav class="sidebar-nav">
    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    @if (auth()->user()->role === 'kasir')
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
    @endif

    @if (auth()->user()->role === 'admin')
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
    @endif

</nav>
