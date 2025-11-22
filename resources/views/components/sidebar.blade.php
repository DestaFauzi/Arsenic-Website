<aside class="sidebar">
    <div class="brand">
        <img src="{{ route('assets.logo.header') }}" alt="Logo" style="height:28px;"> Arsenic Project
    </div>
    <nav>
        @canp('dashboard.view')
        <a href="{{ route('dashboard') }}">Dashboard</a>
        @endcanp

        <div class="muted" style="margin:10px 8px 6px; font-size:12px; text-transform:uppercase; letter-spacing:.06em;">Setting</div>
        @canp('permissions.manage')
        <a href="{{ route('permissions.index') }}">Permissions</a>
        @endcanp
        @canp('blog.settings')
        <a href="{{ route('blog.settings.edit') }}">Blog Settings</a>
        @endcanp
        @canp('blog.index')
        <a href="{{ route('blogs.index') }}">Blogs</a>
        @endcanp
        @canp('blog.categories.index')
        <a href="{{ route('blog.categories.index') }}">Blog Categories</a>
        @endcanp
        @canp('services.index')
        <a href="{{ route('services.index') }}">Services</a>
        @endcanp
        @canp('roles.index')
        <a href="{{ route('roles.index') }}">Roles</a>
        @endcanp
        @canp('users.index')
        <a href="{{ route('users.index') }}">Users</a>
        @endcanp
    </nav>
</aside>