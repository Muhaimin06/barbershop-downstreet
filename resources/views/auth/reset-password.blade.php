@php
    $logoPath = public_path('images/logo.png');
    $hasLogo = file_exists($logoPath) && is_readable($logoPath);
    $logoVersion = $hasLogo ? filemtime($logoPath) : time();
    $loginLogoUrl = asset('images/logo.png') . '?v=' . $logoVersion;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — Downstreet Barbershop</title>
    <link rel="icon" type="image/png" href="{{ $loginLogoUrl }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --gold-base:#D6AD45; --gold-light:#FFE18A; --bg-black:#050505; --text-gray:#A0A0A0; }
        * { box-sizing:border-box; margin:0; padding:0; }
        body {
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
            min-height:100vh; display:flex; align-items:center; justify-content:center;
            padding:20px; background-color:var(--bg-black); color:#fff; position:relative; overflow-x:hidden;
        }
        body::before {
            content:""; position:fixed; inset:0;
            background:radial-gradient(circle at 50% 50%, rgba(214,173,69,0.06) 0%, transparent 60%);
            pointer-events:none; z-index:0;
        }
        .card {
            position:relative; z-index:1; width:100%; max-width:420px; padding:30px;
            background:rgba(10,10,10,0.78); backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px);
            border-radius:20px; border:1px solid rgba(214,173,69,0.3);
            box-shadow:0 20px 50px rgba(0,0,0,0.8), inset 0 0 20px rgba(214,173,69,0.05);
            animation:fadeIn .6s ease-out;
        }
        @keyframes fadeIn { from{opacity:0; transform:translateY(15px);} to{opacity:1; transform:translateY(0);} }
        .header { display:flex; align-items:center; gap:15px; margin-bottom:25px; }
        .logo-box {
            width:60px; height:60px; flex-shrink:0; border-radius:12px; background:#000;
            border:1px solid rgba(214,173,69,0.4); padding:6px; display:flex; align-items:center; justify-content:center;
        }
        .logo-box img { width:100%; height:100%; object-fit:contain; }
        .header h1 { color:var(--gold-light); font-size:1.15rem; font-weight:800; letter-spacing:.5px; text-transform:uppercase; margin-bottom:4px; }
        .header p { color:var(--text-gray); font-size:.75rem; }
        .alert { padding:10px 12px; border-radius:8px; font-size:.8rem; margin-bottom:15px; }
        .alert-error { background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.3); color:#fca5a5; }
        .form-group { margin-bottom:18px; }
        label { display:block; color:#fff; font-size:.85rem; font-weight:600; margin-bottom:8px; }
        input[type="email"], input[type="password"] {
            width:100%; padding:12px 16px; background:rgba(15,15,15,.8) !important;
            border:1px solid rgba(214,173,69,.2); border-radius:10px; color:#fff !important;
            font-size:.9rem; outline:none; transition:all .3s;
        }
        input:focus { border-color:var(--gold-base); box-shadow:0 0 15px rgba(214,173,69,.2); }
        .btn {
            width:100%; padding:12px; margin-top:10px; border:none; border-radius:10px;
            background:linear-gradient(135deg,var(--gold-base) 0%,var(--gold-light) 100%);
            color:#000; font-size:.95rem; font-weight:800; cursor:pointer; transition:all .3s;
            box-shadow:0 4px 15px rgba(214,173,69,.3);
        }
        .btn:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(214,173,69,.5); }
        .back-link { display:block; text-align:center; margin-top:18px; color:var(--gold-base); text-decoration:none; font-size:.85rem; }
        .back-link:hover { color:var(--gold-light); }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div class="logo-box"><img src="{{ $loginLogoUrl }}" alt="Logo"></div>
            <div>
                <h1>Reset Password</h1>
                <p>Downstreet Barbershop</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required readonly>
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <input id="password" type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" placeholder="Ulangi password baru">
            </div>

            <button type="submit" class="btn">Simpan Password Baru</button>
        </form>

        <a href="{{ route('login') }}" class="back-link">← Kembali ke Halaman Login</a>
    </div>
</body>
</html>