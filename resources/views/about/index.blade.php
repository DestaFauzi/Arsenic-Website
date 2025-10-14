<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tentang Kami — Arsenic Project</title>
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="icon" href="{{ route('assets.logo.header') }}" type="image/png" />
    <style>
        :root { --green:#19d48a; --muted:#6b7280; --radius:12px; --shadow:0 1px 2px rgba(17,24,39,.06),0 6px 16px rgba(17,24,39,.06); }
        *{box-sizing:border-box} html,body{margin:0;padding:0;font-family:"Instrument Sans",ui-sans-serif;color:#111827;background:#fff}
        .container{max-width:1100px;margin:0 auto;padding:0 20px}
        .muted{color:#6b7280}
        .section{padding:56px 0}
        .hero-about{background:linear-gradient(135deg, rgba(25,212,138,.08), rgba(25,212,138,.02));border:1px solid #eef2f7;border-radius:16px;padding:36px;text-align:center;box-shadow:var(--shadow)}
        .grid{display:grid;grid-template-columns:repeat(auto-fit, minmax(240px,1fr));gap:18px}
        .card{border:1px solid #eef2f7;border-radius:16px;padding:16px;background:#fff;box-shadow:var(--shadow)}
    </style>
</head>
<body>
    @include('components.home.header')
    <main>
        <section class="section">
            <div class="container hero-about">
                <h2 class="section-title" style="margin-bottom:12px;">Tentang Kami</h2>
                <p class="muted">Kami membantu bisnis bertumbuh melalui solusi digital modular yang
                    terintegrasi dan scalable.</p>
            </div>
        </section>
        <section class="section">
            <div class="container grid">
                <div class="card">
                    <strong>Visi</strong>
                    <p class="muted">Menjadi partner teknologi yang mendorong transformasi berkelanjutan.</p>
                </div>
                <div class="card">
                    <strong>Misi</strong>
                    <p class="muted">Menyediakan sistem yang cepat diimplementasi, aman, dan mudah diintegrasikan.</p>
                </div>
                <div class="card">
                    <strong>Nilai</strong>
                    <p class="muted">Transparansi, kolaborasi, dan fokus pada dampak bisnis.</p>
                </div>
            </div>
        </section>
    </main>
    @include('components.home.footer')
</body>
</html>