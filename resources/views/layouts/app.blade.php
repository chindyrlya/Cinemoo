<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMoo — @yield('title', 'Bioskop Online')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/event.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
</head>
<body>

    <nav class="navbar" id="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">CineMoo</a>
        <ul class="navbar-nav">
            <li><a href="{{ route('home') }}"   class="{{ request()->routeIs('home')   ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('movies') }}"  class="{{ request()->routeIs('movies') ? 'active' : '' }}">Movies</a></li>
            <li><a href="{{ route('events') }}"  class="{{ request()->routeIs('events') ? 'active' : '' }}">Event</a></li>
        </ul>

        <div class="navbar-right">
            <input type="text" class="search-input" placeholder="Search movie...">

            @auth
                <div class="navbar-user-menu" id="navbarUserMenu">
                    {{-- Avatar + Nama + Badge notif --}}
                    <button class="navbar-user-btn" id="navbarUserBtn">
                        <div class="navbar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <span class="navbar-username">{{ Auth::user()->name }}</span>
                        {{-- Badge notifikasi belum dibaca --}}
                        @php
                            $unreadCount = 0;
                        @endphp
                        @if ($unreadCount > 0)
                            <span class="navbar-notif-badge">{{ $unreadCount }}</span>
                        @endif
                        <span class="navbar-chevron">▾</span>
                    </button>

                    {{-- Dropdown --}}
                    <div class="navbar-dropdown" id="navbarDropdown">
                        <div class="navbar-dropdown-header">
                            <div class="dropdown-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                            <div>
                                <div class="dropdown-name">{{ Auth::user()->name }}</div>
                                <div class="dropdown-email">{{ Auth::user()->email }}</div>
                            </div>
                        </div>

                        <div class="navbar-dropdown-divider"></div>

                        <a href="{{ route('user.my-bookings') }}" class="navbar-dropdown-item">
                            🎟️ My Bookings

                        @if(
                            \App\Models\EventBooking::where('user_id', Auth::id())
                                ->where('status', 'pending')
                                ->exists()
                        )
                            <span class="notif-dot"></span>
                        @endif
                        </a>

                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="navbar-dropdown-item">
                                ⚙️ Admin Panel
                            </a>
                        @endif

                        <div class="navbar-dropdown-divider"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="navbar-dropdown-item navbar-dropdown-logout">
                                🚪 Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn-joinus">Join Us</a>
            @endauth
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="footer-grid">
            <div>
                <div class="footer-brand">CineMoo</div>
            </div>
            <ul class="footer-links">
                <li><a href="#">About Us</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms and Conditions</a></li>
            </ul>
            <div class="footer-support">
                <h4>CineMoo Support</h4>
                <p>help@cinemoo.id</p>
                <p>+62 812 3456 7890</p>
            </div>
        </div>
        <div class="footer-copy">© 2026 CineMoo — All Rights Reserved.</div>
    </footer>

    <script>
        // Navbar scroll
        window.addEventListener('scroll', () => {
            document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
        });

        // Dropdown user
        const btn      = document.getElementById('navbarUserBtn');
        const menu     = document.getElementById('navbarUserMenu');
        const dropdown = document.getElementById('navbarDropdown');

        if (btn) {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdown.classList.toggle('open');
            });
            document.addEventListener('click', () => {
                dropdown?.classList.remove('open');
            });
        }
    </script>
    @yield('scripts')

</body>
</html>