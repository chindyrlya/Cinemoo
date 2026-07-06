@extends('layouts.app')

@section('title', 'Movies')

@section('content')
<div class="movies-page">
    <div class="movies-page-inner">

        <div class="tab-row" id="tabRow">
            <button class="tab-btn active" data-tab="now_showing">Sedang Tayang</button>
            <button class="tab-btn" data-tab="coming_soon">Akan Tayang</button>
        </div>

        <div id="panel-now_showing" class="movies-grid">
            @forelse ($nowShowing as $movie)
                <a href="{{ route('movie.detail', $movie->id) }}" class="mcard">
                    <div class="mcard-poster-wrap">
                        <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="mcard-poster">
                        <span class="mcard-badge">{{ $movie->genre }}</span>
                    </div>
                    <div class="mcard-body">
                        <div class="mcard-title">{{ $movie->title }}</div>
                        <div class="mcard-meta">{{ $movie->genre }} &middot; {{ $movie->duration_label }}</div>
                        <p class="mcard-synopsis">{{ $movie->synopsis }}</p>
                        <span class="btn-pesan">Pesan Tiket</span>
                    </div>
                </a>
            @empty
                <div class="movies-empty">Belum ada film yang sedang tayang.</div>
            @endforelse
        </div>

        <div id="panel-coming_soon" class="movies-grid" style="display:none;">
            @forelse ($comingSoon as $movie)
                <div class="mcard">
                    <div class="mcard-poster-wrap">
                        <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="mcard-poster">
                        <span class="mcard-badge">{{ $movie->genre }}</span>
                        <span class="mcard-days">{{ $movie->days_until }} hari lagi</span>
                    </div>
                    <div class="mcard-body">
                        <div class="mcard-title">{{ $movie->title }}</div>
                        <div class="mcard-meta">{{ $movie->genre }} &middot; {{ $movie->duration_label }}</div>
                        <p class="mcard-synopsis">{{ $movie->synopsis }}</p>
                        <div class="mcard-release">Tayang {{ $movie->release_date->translatedFormat('d F Y') }}</div>
                        <span class="btn-ingatkan">Ingatkan Saya</span>
                    </div>
                </div>
            @empty
                <div class="movies-empty">Belum ada film yang akan tayang.</div>
            @endforelse
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('#tabRow .tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#tabRow .tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const target = btn.dataset.tab;
            document.getElementById('panel-now_showing').style.display = target === 'now_showing' ? 'grid' : 'none';
            document.getElementById('panel-coming_soon').style.display = target === 'coming_soon' ? 'grid' : 'none';
        });
    });
</script>
@endsection