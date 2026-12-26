<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sistem Kasir &amp; Billing Klinik DSM UNISA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/klinik.css') }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="w-100" style="max-width:440px;">
        <div class="dsm-card p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="dsm-brand-logo" style="width:46px;height:46px;font-size:24px;"><i class="bi bi-plus-lg"></i></div>
                <div>
                    <div class="fw-bold fs-5 lh-1">Klinik DSM UNISA</div>
                    <div class="text-muted small mt-1">Sistem Informasi Kasir &amp; Billing</div>
                </div>
            </div>

            <h2 class="h5 fw-bold mb-1">Masuk ke Sistem</h2>
            <p class="text-muted small mb-4">Gunakan akun Admin Kasir, Petugas Kasir, atau Petugas Klinik sesuai hak akses Anda.</p>

            @if(session('success'))
                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Username atau Email</label>
                    <input type="text" name="login" value="{{ old('login') }}" class="form-control" placeholder="contoh: nadia atau admin" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat saya di perangkat ini</label>
                </div>
                <button type="submit" class="btn btn-dsm w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <hr class="my-4" style="border-color:var(--dsm-border);">
            <div class="small text-muted">
                <div class="fw-semibold text-dark mb-2">Akun Demo Wawancara (password: <code>password</code>)</div>
                <div class="d-flex flex-column gap-1">
                    <div><span class="dsm-badge status-lunas me-1">Admin</span> <code>admin</code> / admin@unisa.ac.id</div>
                    <div><span class="dsm-badge badge-dsm me-1">Kasir</span> <code>nadia</code> / kasir@unisa.ac.id</div>
                    <div><span class="dsm-badge status-sebagian me-1">Dokter</span> <code>melisa</code> / dokter@unisa.ac.id</div>
                </div>
            </div>
        </div>
        <div class="text-center text-muted small mt-3">
            Kelompok 5 &bull; S1 Teknologi Informasi UNISA Yogyakarta
        </div>
    </div>
</body>
</html>
