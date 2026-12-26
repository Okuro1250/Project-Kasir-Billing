<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cetak Dokumen') — Klinik DSM UNISA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f2f5f4; font-family: 'Segoe UI', Arial, sans-serif; color: #111; }
        .print-toolbar {
            max-width: 800px;
            margin: 16px auto 0;
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }
        .print-paper {
            background: #fff;
            margin: 16px auto 32px;
            padding: 28px 34px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            max-width: 800px;
        }
        .print-paper.thermal { max-width: 420px; padding: 22px 24px; font-family: 'Courier New', monospace; }
        @media print {
            body { background: #fff; }
            .print-toolbar { display: none !important; }
            .print-paper { box-shadow: none; border-radius: 0; margin: 0; max-width: 100%; padding: 12px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="print-toolbar">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
        <button onclick="window.print()" class="btn btn-success btn-sm px-3">Cetak / Simpan PDF</button>
    </div>
    @yield('content')
</body>
</html>
