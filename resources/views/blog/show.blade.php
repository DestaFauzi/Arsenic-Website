<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $blog->title }} — Arsenic Project</title>
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="icon" href="{{ route('assets.logo.header') }}" type="image/png" />
    <style>
        :root { --green:#19d48a; --muted:#6b7280; --radius:12px; --shadow:0 1px 2px rgba(17,24,39,.06),0 6px 16px rgba(17,24,39,.06); }
        *{box-sizing:border-box} html,body{margin:0;padding:0;font-family:"Instrument Sans",ui-sans-serif;color:#111827;background:#fff}
        .container{max-width:900px;margin:0 auto;padding:0 20px}
        .section{padding:36px 0}
        .title{font-size:32px;font-weight:700;letter-spacing:-.02em;margin:0 0 8px}
        .meta{color:#6b7280;margin-bottom:16px}
        .hero{border:1px solid #eef2f7;border-radius:16px;overflow:hidden;box-shadow:var(--shadow);background:#fff}
        .hero img{width:100%;height:360px;object-fit:cover;display:block}
        .content{line-height:1.7}
        .content img{max-width:100%;border-radius:8px}
        .back{display:inline-block;margin-top:24px;color:#111827;text-decoration:none}
    </style>
</head>
<body>
    @include('components.home.header')
    <main>
        <section class="section">
            <div class="container">
                <h1 class="title">{{ $blog->title }}</h1>
                <div class="meta">{{ $blog->author_name ?? 'Admin' }}@if($blog->category) • {{ $blog->category->name }} @endif • {{ optional($blog->published_at)->format('d M Y') }}</div>
                @if($blog->image_filename)
                <div class="hero">
                    <img src="{{ route('assets.blog.image',$blog->image_filename) }}" alt="{{ $blog->title }}">
                </div>
                @endif
            </div>
        </section>
        <section class="section">
            <div class="container content">
                {!! $blog->content !!}
                <div><a href="{{ route('blog.public.index') }}" class="back">← Kembali ke Blog</a></div>
            </div>
        </section>
    </main>
    @include('components.home.footer')
</body>
</html>