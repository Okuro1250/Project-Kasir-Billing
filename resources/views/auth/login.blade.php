<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir Billing</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #f4f7f6;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: min(100%, 420px);
            padding: 32px;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12);
        }

        h1 {
            margin: 0 0 8px;
            font-size: 28px;
            text-align: center;
        }

        p {
            margin: 0 0 24px;
            color: #64748b;
            text-align: center;
        }

        .login-actions {
            display: grid;
            gap: 12px;
        }

        button {
            width: 100%;
            padding: 14px 18px;
            border: 0;
            border-radius: 10px;
            background: #0f766e;
            color: #ffffff;
            cursor: pointer;
            font-size: 16px;
            font-weight: 700;
        }

        button:hover {
            background: #115e59;
        }

        button:focus-visible {
            outline: 3px solid #99f6e4;
            outline-offset: 2px;
        }

        .error {
            margin-bottom: 16px;
            padding: 12px;
            border-radius: 8px;
            background: #fee2e2;
            color: #991b1b;
            text-align: center;
        }
    </style>
</head>
<body>
    <main class="login-card">
        <h1>Kasir Billing</h1>
        <p>Pilih peran untuk masuk</p>

        @if ($errors->has('login'))
            <div class="error" role="alert">
                {{ $errors->first('login') }}
            </div>
        @endif

        <div class="login-actions">
            <form method="POST" action="{{ route('login.admin') }}">
                @csrf
                <button type="submit">Admin Kasir</button>
            </form>

            <form method="POST" action="{{ route('login.kasir') }}">
                @csrf
                <button type="submit">Petugas Kasir</button>
            </form>
        </div>
    </main>
</body>
</html>