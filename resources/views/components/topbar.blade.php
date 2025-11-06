<header class="topbar">
    <div style="display:flex; align-items:center; gap:8px;">
        <button id="sidebar-toggle" class="btn ghost" type="button" aria-label="Toggle sidebar">☰</button>
        <span class="badge">Internal Panel</span>
    </div>
    <div style="display:flex; align-items:center; gap:12px;">
        <button class="btn secondary" type="button" title="Notifikasi">🔔</button>
        <div class="card" style="display:flex; align-items:center; gap:10px; padding:6px 10px;">
            <img src="https://www.gravatar.com/avatar/{{ md5(strtolower(trim(auth()->user()->email ?? ''))) }}?s=40&d=identicon" alt="Avatar" style="height:28px; width:28px; border-radius:999px;">
            <span>{{ auth()->user()->name ?? 'Guest' }}</span>
            @auth
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button class="btn" type="submit">Logout</button>
            </form>
            @endauth
        </div>
    </div>
</header>