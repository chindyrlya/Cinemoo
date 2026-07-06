@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="hero-bg" style="background-image: url('{{ asset('images/posters/banner1.jpg') }}')"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <span class="hero-badge">Now Showing</span>
        <h1 class="hero-title">{{ $heroMovie->title ?? 'Selamat Datang di CineMoo' }}</h1>
        <p class="hero-meta">
            {{ $heroMovie->genre ?? '' }}
            @if($heroMovie?->duration)
                &bull; {{ $heroMovie->duration }} menit
            @endif
        </p>
        <div class="hero-actions">
            <a href="#" class="btn-book">Book Now</a>
            <a href="#movies" class="btn-explore">Explore Cinema</a>
        </div>
    </div>
</section>

{{-- MOVIES SECTION --}}
<section class="movies-section" id="movies">

    <div class="movies-search-bar">
        <input type="text" id="searchInput" placeholder="Cari film favoritmu...">
    </div>

    <div class="tab-row" style="justify-content:center;">
        <button class="tab-btn active" onclick="switchTab('now_showing', this)">Sedang Tayang</button>
        <button class="tab-btn"        onclick="switchTab('coming_soon', this)">Akan Datang</button>
    </div>

    {{-- Tab: Sedang Tayang --}}
    <div id="tab-now_showing" class="tab-content carousel-wrapper">
        <button class="carousel-btn prev" onclick="slide('now_showing', -1)">&#8249;</button>
        <div class="carousel-track" id="track-now_showing">
            @forelse($nowShowing as $movie)
                <div class="movie-card">
                    <img src="{{ $movie->poster_url }}"
                         alt="{{ $movie->title }}"
                         class="movie-poster"
                         loading="lazy">
                    <div class="movie-info">
                        <p class="movie-title">{{ $movie->title }}</p>
                        <a href="#" class="btn-book-card">Book Now</a>
                    </div>
                </div>
            @empty
                <p style="color:#888; padding:2rem;">Belum ada film yang sedang tayang.</p>
            @endforelse
        </div>
        <button class="carousel-btn next" onclick="slide('now_showing', 1)">&#8250;</button>
    </div>

    {{-- Tab: Akan Datang --}}
    <div id="tab-coming_soon" class="tab-content carousel-wrapper" style="display:none;">
        <button class="carousel-btn prev" onclick="slide('coming_soon', -1)">&#8249;</button>
        <div class="carousel-track" id="track-coming_soon">
            @forelse($comingSoon as $movie)
                <div class="movie-card">
                    <img src="{{ $movie->poster_url }}"
                         alt="{{ $movie->title }}"
                         class="movie-poster"
                         loading="lazy">
                    <div class="movie-info">
                        <p class="movie-title">{{ $movie->title }}</p>
                        <a href="#" class="btn-book-card">Book Now</a>
                    </div>
                </div>
            @empty
                <p style="color:#888; padding:2rem;">Belum ada film akan datang.</p>
            @endforelse
        </div>
        <button class="carousel-btn next" onclick="slide('coming_soon', 1)">&#8250;</button>
    </div>

</section>

@endsection

@section('scripts')
<script>
    const offsets = { now_showing: 0, coming_soon: 0 };

    function getCardWidth() {
        const card = document.querySelector('.movie-card');
        return card ? card.offsetWidth + 20 : 220;
    }

    function slide(tab, dir) {
        const track     = document.getElementById('track-' + tab);
        const total     = track.querySelectorAll('.movie-card').length;
        const maxOffset = Math.max(0, total - 5);
        offsets[tab]    = Math.max(0, Math.min(offsets[tab] + dir, maxOffset));
        track.style.transform = `translateX(-${offsets[tab] * getCardWidth()}px)`;
    }

    function switchTab(tab, btn) {
        document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
        document.getElementById('tab-' + tab).style.display = 'block';
        btn.classList.add('active');
    }

    document.getElementById('searchInput').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.movie-card').forEach(card => {
            const title = card.querySelector('.movie-title').textContent.toLowerCase();
            card.style.display = title.includes(q) ? 'flex' : 'none';
        });
    });
</script>
@endsection