<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Klinik DSM UNISA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/klinik.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="dsm-shell">
    <div class="dsm-backdrop" id="dsmBackdrop"></div>

    <!-- Sidebar -->
    <aside class="dsm-sidebar" id="dsmSidebar">
        <a href="{{ route('dashboard') }}" class="dsm-brand">
            <div class="dsm-brand-logo"><i class="bi bi-plus-lg"></i></div>
            <div>
                <div class="dsm-brand-title">Klinik DSM</div>
                <div class="dsm-brand-sub">Cashier &amp; Billing</div>
            </div>
        </a>

        <div class="dsm-nav-wrap">
            <div class="dsm-nav-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="dsm-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i><span>Dashboard</span>
            </a>

            @if(in_array(auth()->user()->role, ['admin', 'kasir']))
            <a href="{{ route('transaksi.index') }}" class="dsm-nav-link {{ request()->routeIs('transaksi.index') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i><span>Transaksi Kasir</span>
            </a>
            @endif

            <a href="{{ route('transaksi.riwayat') }}" class="dsm-nav-link {{ request()->routeIs('transaksi.riwayat', 'transaksi.show') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i><span>Riwayat</span>
            </a>

            <a href="{{ route('pasien.index') }}" class="dsm-nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span>Data Pasien</span>
            </a>

            <a href="{{ route('rekam-medis.index') }}" class="dsm-nav-link {{ request()->routeIs('rekam-medis.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-medical"></i><span>RME Ringkas</span>
            </a>

            <a href="{{ route('sks.index') }}" class="dsm-nav-link {{ request()->routeIs('sks.*') ? 'active' : '' }}">
                <i class="bi bi-patch-check"></i><span>Surat Sehat (SKS)</span>
            </a>

            <a href="{{ route('laporan.index') }}" class="dsm-nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i><span>Laporan</span>
            </a>

            @if(auth()->user()->isAdmin())
            <div class="dsm-nav-label">Master Data</div>
            <a href="{{ route('layanan.index') }}" class="dsm-nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                <i class="bi bi-heart-pulse"></i><span>Layanan &amp; Obat</span>
            </a>
            <a href="{{ route('diskon.index') }}" class="dsm-nav-link {{ request()->routeIs('diskon.*') ? 'active' : '' }}">
                <i class="bi bi-percent"></i><span>Diskon DSM</span>
            </a>
            <a href="{{ route('metode-pembayaran.index') }}" class="dsm-nav-link {{ request()->routeIs('metode-pembayaran.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i><span>Metode Bayar</span>
            </a>
            <a href="{{ route('users.index') }}" class="dsm-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i><span>Pengguna</span>
            </a>
            @endif

            <div class="dsm-nav-label">Lainnya</div>
            <a href="{{ route('bantuan.index') }}" class="dsm-nav-link {{ request()->routeIs('bantuan.*') ? 'active' : '' }}">
                <i class="bi bi-question-circle"></i><span>Pusat Bantuan</span>
            </a>
        </div>

        <div class="dsm-profile">
            <div class="dsm-avatar">{{ auth()->user()->inisial }}</div>
            <div class="flex-grow-1 min-w-0">
                <div class="fw-semibold text-truncate" style="font-size:13px">{{ auth()->user()->name }}</div>
                <div class="text-muted text-truncate" style="font-size:11.5px">{{ auth()->user()->role_label }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-link text-secondary p-1" title="Keluar">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <main class="dsm-main">
        <header class="dsm-topbar">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <button class="btn btn-dsm-outline btn-sm d-lg-none" id="sidebarToggle" type="button">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="h5 fw-bold mb-0 text-truncate">@yield('page-title', 'Dashboard')</h1>
                    <div class="text-muted small text-truncate">@yield('page-subtitle', 'Sistem Informasi Manajemen Klinik DSM UNISA Yogyakarta')</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                @yield('topbar-actions')
                <span class="dsm-pill-date d-none d-md-inline-flex">
                    <i class="bi bi-calendar3 text-success"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </span>
            </div>
        </header>

        <div class="dsm-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 py-2 px-3 mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 py-2 px-3 mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 py-2 px-3 mb-3">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i>Periksa kembali input Anda:</div>
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/klinik.js') }}"></script>
@stack('scripts')
</body>
</html>
