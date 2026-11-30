<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Nessly — Dashboard Siswa</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0B111E;
            color: #FFFFFF;
            padding: 32px;
        }
        .card {
            max-width: 640px;
            margin: 0 auto;
            background: #141C2B;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 24px;
        }
        .btn-logout {
            margin-top: 16px;
            padding: 10px 18px;
            background: #EF4444;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Selamat Datang, {{ Auth::guard('siswa_web')->user()->nama ?? Auth::guard('siswa_web')->user()->nisn }}</h2>
        <p style="color:#94A3B8; margin-top:6px;">Anda berhasil login ke Portal Siswa SMA Negeri 1 Sliyeg.</p>

        <form method="POST" action="{{ route('siswa.logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</body>
</html>