<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('school.name') }} — Credential Registry</title>
    <meta http-equiv="refresh" content="0; url={{ route('verify.form') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            background: #FFFFFF;
            color: #000000;
            font-family: 'Space Grotesk', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .portal {
            width: 100%;
            max-width: 520px;
            border: 1.5px solid #000000;
            background: #FFFFFF;
        }
        .portal-top {
            padding: 14px 24px;
            border-bottom: 1px solid #E0E0E0;
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #666666;
            display: flex;
            justify-content: space-between;
        }
        .portal-body {
            padding: 40px 32px;
        }
        .logo {
            width: 64px;
            height: 64px;
            background: #FFFFFF;
            border: 1px solid #E0E0E0;
            padding: 4px;
            margin-bottom: 24px;
        }
        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        h1 {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.1;
            margin-bottom: 10px;
        }
        p {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 12px;
            color: #525252;
            line-height: 1.6;
            margin-bottom: 28px;
        }
        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-top: 1px solid #000000;
        }
        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            text-decoration: none;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .btn-solid {
            background: #000000;
            color: #FFFFFF;
        }
        .btn-solid:hover { background: #262626; }
        .btn-ghost {
            background: #FFFFFF;
            color: #000000;
            border-left: 1px solid #000000;
        }
        .btn-ghost:hover { background: #F0F0F0; }
    </style>
</head>
<body>
    <div class="portal">
        <div class="portal-top">
            <span>Public Registry</span>
            <span>EET // INDEX</span>
        </div>
        <div class="portal-body">
            <div class="logo">
                <img src="{{ asset($schoolConfig['images']['logo']) }}" alt="{{ $schoolConfig['name'] }}">
            </div>
            <h1>{{ $schoolConfig['name'] }}</h1>
            <p>Bilingual Japanese course certification &amp; public verification index.</p>
        </div>
        <div class="actions">
            <a href="{{ route('verify.form') }}" class="btn btn-solid">Verify &rarr;</a>
            <a href="{{ route('login') }}" class="btn btn-ghost">Staff Login</a>
        </div>
    </div>
</body>
</html>
