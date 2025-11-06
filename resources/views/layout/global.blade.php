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
        .sidebar{ width:260px; background:linear-gradient(180deg,#0B1324 0%, #0F1D35 100%); color:#e5e7eb; padding:16px; position:sticky; top:0; height:100vh; transition: width .2s ease, transform .2s ease, padding .2s ease; }
        .sidebar .brand{ display:flex; align-items:center; gap:10px; padding:12px 8px; font-weight:600; color:#e5e7eb; }
        .sidebar nav a{ display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; color:#cbd5e1; text-decoration:none; margin-bottom:4px; }
        .sidebar nav a:hover{ background:#0b1f3a; color:#fff; }
        .content{ flex:1; display:flex; flex-direction:column; }
        .topbar{ height:64px; border-bottom:1px solid #e5e7eb; background:#fff; display:flex; align-items:center; justify-content:space-between; padding:0 16px; position:sticky; top:0; z-index:10; }
        /* Collapsed sidebar state */
        .layout.collapsed .sidebar{ width:0; padding:0; transform:translateX(-100%); overflow:hidden; }
        .container{ padding:20px; }
        .badge{ background:#e8f9f0; color:#14532d; border:1px solid #86efac; border-radius:999px; padding:4px 10px; font-size:12px; }
        .btn{ display:inline-flex; align-items:center; gap:8px; background:var(--primary); color:#fff; border:none; border-radius:8px; padding:10px 14px; text-decoration:none; cursor:pointer; box-shadow:0 6px 16px rgba(2,6,23,.10); }
        .btn.secondary{ background:#0b1f3a; color:#fff; }
        .btn.ghost{ background:#fff; color:#0b1f3a; border:1px solid #e5e7eb; }
        .card{ background:#fff; border-radius:16px; box-shadow:0 10px 25px rgba(2,6,23,.08); border:1px solid #e5e7eb; }
        .table{ width:100%; border-collapse:collapse; }
        .table th, .table td{ padding:10px 12px; border-bottom:1px solid #e5e7eb; text-align:left; }
        .muted{ color:var(--muted); }

        /* Form & inputs */
        .section-title{ font-weight:700; font-size:24px; letter-spacing:-.01em; margin:0 0 16px; }
        .stack{ display:grid; gap:12px; }
        .split{ display:grid; grid-template-columns: 1fr 1fr; gap:20px; align-items:start; }
        .field label{ display:block; font-weight:600; margin-bottom:6px; }
        .input{ width:100%; padding:10px 12px; border:1px solid #e5e7eb; border-radius:10px; font-size:14px; background:#fff; }
        .input:focus{ outline:none; border-color:#a7f3d0; box-shadow:0 0 0 3px rgba(134,239,172,.3); }
        .panel{ background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:16px; box-shadow:0 10px 25px rgba(2,6,23,.06); }
        .checklist{ display:grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap:8px; }
        .check{ display:flex; align-items:center; gap:8px; background:#f8fafc; border:1px solid #e5e7eb; border-radius:10px; padding:8px 10px; }
        .slug{ font-size:12px; color:#6b7280; }
        .toolbar{ display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:10px; }
        .scroll{ max-height:420px; overflow:auto; }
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
<script>
// Toggle sidebar hide/show with persistence
document.addEventListener('DOMContentLoaded', function(){
    const root = document.querySelector('.layout');
    if(!root) return;
    const collapsed = localStorage.getItem('sidebarCollapsed') === '1';
    if (collapsed) root.classList.add('collapsed');
    const btn = document.getElementById('sidebar-toggle');
    if (!btn) return;
    btn.addEventListener('click', function(){
        root.classList.toggle('collapsed');
        localStorage.setItem('sidebarCollapsed', root.classList.contains('collapsed') ? '1' : '0');
    });
});
</script>
</html>