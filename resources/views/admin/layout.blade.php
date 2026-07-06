<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — @yield('title', 'Dashboard') | CineMoo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">

    {{-- ===== NAVBAR (sama seperti halaman utama) ===== --}}
    <nav class="navbar" id="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">CineMoo</a>
        <ul class="navbar-nav">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('movies') }}">Movies</a></li>
            <li><a href="{{ route('events') }}">Event</a></li>
        </ul>
        <div class="navbar-right">
            <input type="text" class="search-input" placeholder="Search movie...">
            <div class="admin-nav-user">
                <span class="admin-nav-avatar">👤</span>
                <span class="admin-nav-name">{{ Auth::user()->name }}</span>
                <div class="admin-nav-dropdown">
                    <a href="{{ route('admin.dashboard') }}">⚙️ Admin Panel</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">🚪 Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    {{-- ===== ADMIN WRAPPER ===== --}}
    <div class="admin-wrapper">

        {{-- SIDEBAR --}}
        <aside class="admin-sidebar">
            <div class="sidebar-menu-label">MENU</div>
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="sidebar-icon">📊</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.movies.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.movies*') ? 'active' : '' }}">
                    <span class="sidebar-icon">🎬</span>
                    <span>Kelola Film</span>
                </a>
                <a href="{{ route('admin.events.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.events*') ? 'active' : '' }}">
                    <span class="sidebar-icon">🎉</span>
                    <span>Kelola Event</span>
                </a>
                <a href="{{ route('admin.bookings.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}">
                    <span class="sidebar-icon">🎟️</span>
                    <span>Kelola Booking</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <span class="sidebar-icon">👥</span>
                    <span>Kelola User</span>
                </a>
            </nav>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="admin-main">
            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="admin-alert admin-alert--success">✓ {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="admin-alert admin-alert--error">✗ {{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Navbar scroll effect (sama seperti halaman utama)
        window.addEventListener('scroll', () => {
            document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
        });

        // Dropdown user
        const navUser = document.querySelector('.admin-nav-user');
        if (navUser) {
            navUser.addEventListener('click', (e) => {
                navUser.classList.toggle('open');
                e.stopPropagation();
            });
            document.addEventListener('click', () => navUser.classList.remove('open'));
        }
    </script>
    @yield('scripts')

</body>
</html>