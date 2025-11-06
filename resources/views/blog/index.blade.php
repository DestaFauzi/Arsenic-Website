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
        .blog-card{border:1px solid #eef2f7;border-radius:var(--radius);padding:0;background:#fff;box-shadow:var(--shadow);overflow:hidden}
        .blog-card img{width:100%;height:150px;object-fit:cover;display:block}
        .blog-card .body{padding:14px}
        .blog-card .title{font-weight:600;margin-bottom:6px}
        .blog-card .meta{font-size:12px;color:#6b7280;margin-bottom:8px}
        .blog-card a{color:#111827;text-decoration:none}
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
                @forelse(($blogs ?? []) as $b)
                <div class="blog-card">
                    <a href="{{ route('blog.public.show',$b->slug) }}">
                        @if($b->image_filename)
                            <img src="{{ route('assets.blog.image',$b->image_filename) }}" alt="{{ $b->title }}">
                        @endif
                        <div class="body">
                            <div class="title">{{ $b->title }}</div>
                            <div class="meta">{{ $b->author_name ?? 'Admin' }}@if($b->category) • {{ $b->category->name }} @endif</div>
                            <p class="muted">{{ $b->excerpt ?? Str::limit(strip_tags($b->content), 90) }}</p>
                        </div>
                    </a>
                </div>
                @empty
                    <div class="muted">Belum ada artikel.</div>
                @endforelse
            </div>
        </section>
    </main>
    @include('components.home.footer')
</body>
</html>