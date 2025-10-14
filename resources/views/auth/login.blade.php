<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login — Arsenic Project</title>
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="icon" href="{{ route('assets.logo.header') }}" type="image/png" />
    <style>
        :root { --green:#19d48a; --muted:#6b7280; --radius:12px; --shadow:0 1px 2px rgba(17,24,39,.06),0 6px 16px rgba(17,24,39,.06); }
        *{box-sizing:border-box} html,body{margin:0;padding:0;font-family:"Instrument Sans",ui-sans-serif;color:#111827;background:#fff}
        .container{max-width:900px;margin:0 auto;padding:0 20px}
        .section{padding:56px 0}
        .section-title{text-align:center;font-weight:700;font-size:28px;letter-spacing:-.02em;margin-bottom:12px}
        .muted{color:#6b7280}
        .card{border:1px solid #eef2f7;border-radius:16px;padding:20px;background:#fff;box-shadow:var(--shadow)}
        .grid{display:grid;grid-template-columns:repeat(1,minmax(0,1fr));gap:18px}
        .form{display:grid;gap:12px}
        .input{width:100%;padding:12px 14px;border:1px solid #e5e7eb;border-radius:10px;font-size:14px}
        .btn{display:inline-flex;align-items:center;gap:8px;justify-content:center;padding:10px 16px;border-radius:10px;font-weight:600;text-decoration:none;border:1px solid var(--green);color:#fff;background:var(--green)}
        .badge{display:inline-flex;align-items:center;justify-content:center;padding:2px 8px;border-radius:999px;background:#10b981;color:#fff;font-size:12px}
        .actions{display:flex;align-items:center;gap:10px}
        .note{text-align:center;margin-top:8px}
    </style>
</head>
<body>
    @include('components.home.header')
    <main>
        <section class="section">
            <div class="container">
                <div class="card">
                    <h2 class="section-title">Login</h2>
                    <p class="muted" style="text-align:center;margin-bottom:18px">Akses demo gratis untuk mencoba fitur utama.</p>
                    <form class="form" action="{{ route('login.post') }}" method="post">
                        @csrf
                        <input class="input" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required />
                        @error('email')<div class="muted" style="color:#ef4444">{{ $message }}</div>@enderror
                        <input class="input" type="password" name="password" placeholder="Password" required />
                        @error('password')<div class="muted" style="color:#ef4444">{{ $message }}</div>@enderror
                        <div class="actions">
                            <button type="submit" class="btn">
                                Login
                                <span class="badge" aria-hidden="true">Demo Gratis</span>
                            </button>
                            <a href="{{ url('/register') }}" class="muted">Belum punya akun? Register</a>
                        </div>
                    </form>
                    <div class="note muted">Masuk untuk akses dashboard internal.</div>
                </div>
            </div>
        </section>
    </main>
    @include('components.home.footer')
</body>
</html>