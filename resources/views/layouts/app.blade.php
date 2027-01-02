<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Klinik')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f7f6;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            padding: 24px 18px;
            background: #103E35;
            color: white;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar-brand {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 32px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-nav a {
            display: block;
            padding: 12px 14px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: rgba(255, 255, 255, 0.18);
        }

        .sidebar-section {
            margin: 16px 0 4px;
            padding: 0 14px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.08em;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 24px;
        }

        .sidebar-footer p {
            margin-bottom: 12px;
        }

        .logout-button {
            width: 100%;
            padding: 11px;
            border: 1px solid white;
            border-radius: 8px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        /* KONTEN UTAMA */
        .main-content {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            padding: 24px 32px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .topbar h1 {
            margin: 0;
            font-size: 24px;
        }

        .topbar p {
            margin: 6px 0 0;
            color: #64748b;
        }

        main {
            padding: 32px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            main {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="app-layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="sidebar-brand">
            Klinik UNISA
        </div>

        @include('partials.sidebar')

        <div class="sidebar-footer">
            <p>{{ auth()->user()->name }}</p>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="main-content">

        <header class="topbar">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>{{ auth()->user()->role_label }}</p>
        </header>

        <main>
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>
