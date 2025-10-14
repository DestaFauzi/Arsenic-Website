<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Arsenic Project' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{ --primary:#21C865; --bg:#0B1324; --text:#0F172A; --muted:#6B7280; }
        *{ box-sizing:border-box; }
        body{ margin:0; font-family:'Inter', system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Liberation Sans", sans-serif; background:#f6f8fb; color:var(--text);}    
        .layout{ display:flex; min-height:100vh; }
        .sidebar{ width:260px; background:linear-gradient(180deg,#0B1324 0%, #0F1D35 100%); color:#e5e7eb; padding:16px; position:sticky; top:0; height:100vh; }
        .sidebar .brand{ display:flex; align-items:center; gap:10px; padding:12px 8px; font-weight:600; color:#e5e7eb; }
        .sidebar nav a{ display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; color:#cbd5e1; text-decoration:none; margin-bottom:4px; }
        .sidebar nav a:hover{ background:#0b1f3a; color:#fff; }
        .content{ flex:1; display:flex; flex-direction:column; }
        .topbar{ height:64px; border-bottom:1px solid #e5e7eb; background:#fff; display:flex; align-items:center; justify-content:space-between; padding:0 16px; position:sticky; top:0; z-index:10; }
        .container{ padding:20px; }
        .badge{ background:#e8f9f0; color:#14532d; border:1px solid #86efac; border-radius:999px; padding:4px 10px; font-size:12px; }
        .btn{ display:inline-flex; align-items:center; gap:8px; background:var(--primary); color:#fff; border:none; border-radius:8px; padding:10px 14px; text-decoration:none; cursor:pointer; }
        .btn.secondary{ background:#0b1f3a; }
        .card{ background:#fff; border-radius:16px; box-shadow:0 10px 25px rgba(2,6,23,.08); border:1px solid #e5e7eb; }
        .table{ width:100%; border-collapse:collapse; }
        .table th, .table td{ padding:10px 12px; border-bottom:1px solid #e5e7eb; text-align:left; }
        .muted{ color:var(--muted); }
    </style>
</head>
<body>
<div class="layout">
    @include('components.sidebar')
    <div class="content">
        @include('components.topbar')
        <main class="container">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>