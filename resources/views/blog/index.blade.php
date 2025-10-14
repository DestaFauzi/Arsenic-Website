<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Blog — Arsenic Project</title>
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="icon" href="{{ route('assets.logo.header') }}" type="image/png" />
    <style>
        :root { --green:#19d48a; --muted:#6b7280; --radius:12px; --shadow:0 1px 2px rgba(17,24,39,.06),0 6px 16px rgba(17,24,39,.06); }
        *{box-sizing:border-box} html,body{margin:0;padding:0;font-family:"Instrument Sans",ui-sans-serif;color:#111827;background:#fff}
        .container{max-width:1100px;margin:0 auto;padding:0 20px}
        .muted{color:#6b7280}
        .section{padding:56px 0}
        .section-title{text-align:center;font-weight:700;font-size:28px;letter-spacing:-.02em;margin-bottom:16px}
        .hero-about{background:linear-gradient(135deg, rgba(25,212,138,.08), rgba(25,212,138,.02));border:1px solid #eef2f7;border-radius:16px;padding:36px;text-align:center;box-shadow:var(--shadow)}
        .blog-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px}
        .blog-card{border:1px solid #eef2f7;border-radius:var(--radius);padding:16px;background:#fff;box-shadow:var(--shadow);transition:transform .15s ease,box-shadow .15s ease}
        .blog-card:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(17,24,39,.1)}
    </style>
</head>
<body>
    @include('components.home.header')
    <main>
        <section class="section">
            <div class="container hero-about">
                <h2 class="section-title" style="margin-bottom:12px;">Blog</h2>
                <p class="muted">Artikel dan insight terbaru seputar solusi digital dan operasional bisnis.</p>
            </div>
        </section>
        <section class="section">
            <div class="container blog-grid">
                <div class="blog-card">
                    <strong>Meningkatkan Operasional Retail</strong>
                    <p class="muted">Best practices POS modern.</p>
                </div>
                <div class="blog-card">
                    <strong>Memulai Transformasi Digital</strong>
                    <p class="muted">Langkah awal yang praktis.</p>
                </div>
                <div class="blog-card">
                    <strong>Integrasi Sistem Multi-Channel</strong>
                    <p class="muted">Sinkronkan data dengan aman.</p>
                </div>
            </div>
        </section>
    </main>
    @include('components.home.footer')
</body>
</html>