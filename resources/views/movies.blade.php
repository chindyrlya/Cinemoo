@extends('layouts.app')

@section('title', 'Movies')

@section('content')
<div class="movies-page">
    <div class="movies-page-inner">

        <div class="tab-row movies-page">
            <button class="tab-btn active" onclick="switchTab('now', this)">
                Sedang Tayang
            </button>

            <button class="tab-btn" onclick="switchTab('soon', this)">
                Akan Tayang
            </button>
        </div>

        {{-- SEDANG TAYANG --}}
        <div id="panel-now">
            <div class="movies-grid">

                @forelse($nowShowing as $movie)

                <div class="mcard">

                    <div class="mcard-poster-wrap">
                        <img
                            src="{{ asset('images/posters/' . $movie->poster) }}"
                            alt="{{ $movie->title }}"
                            class="mcard-poster"
                        >

                        <span class="mcard-badge">
                            {{ strtoupper($movie->genre) }}
                        </span>
                    </div>

                    <div class="mcard-body">

                        <p class="mcard-title">
                            {{ $movie->title }}
                        </p>

                        <p class="mcard-meta">
                            {{ $movie->genre }}
                            &nbsp;&middot;&nbsp;
                            {{ $movie->duration }} menit
                        </p>

                        <p class="mcard-synopsis">
                            {{ Str::limit($movie->synopsis, 80) }}
                        </p>

                        <a
                            href="{{ route('movie.detail', $movie->id) }}"
                            class="btn-pesan"
                        >
                            Pesan Tiket
                        </a>

                    </div>

                </div>

                @empty

                <p class="movies-empty">
                    Belum ada film yang sedang tayang.
                </p>

                @endforelse

            </div>
        </div>

        {{-- AKAN TAYANG --}}
        <div id="panel-soon" style="display:none;">
            <div class="movies-grid">

                @forelse($comingSoon as $movie)

                @php
                    $daysLeft = (int) now()->diffInDays($movie->release_date, false);
                    $daysLeft = max(0, $daysLeft);

                    $releaseFormatted =
                        \Carbon\Carbon::parse($movie->release_date)
                        ->locale('id')
                        ->translatedFormat('d F Y');
                @endphp

                <div class="mcard">

                    <div class="mcard-poster-wrap">

                        <img
                            src="{{ asset('images/posters/' . $movie->poster) }}"
                            alt="{{ $movie->title }}"
                            class="mcard-poster"
                        >

                        <span class="mcard-badge">
                            {{ strtoupper($movie->genre) }}
                        </span>

                        <span class="mcard-days">
                            {{ $daysLeft }} Hari Lagi
                        </span>

                    </div>

                    <div class="mcard-body">

                        <p class="mcard-title">
                            {{ $movie->title }}
                        </p>

                        <p class="mcard-meta">
                            {{ $movie->genre }}
                            &nbsp;&middot;&nbsp;
                            {{ $movie->duration }} menit
                        </p>

                        <p class="mcard-synopsis">
                            {{ Str::limit($movie->synopsis, 80) }}
                        </p>

                        <p class="mcard-release">
                            {{ $releaseFormatted }}
                        </p>

                        <button class="btn-ingatkan">
                            Ingatkan Saya
                        </button>

                    </div>

                </div>

                @empty

                <p class="movies-empty">
                    Belum ada film akan datang.
                </p>

                @endforelse

            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
function switchTab(tab, btn)
{
    document.querySelectorAll('[id^="panel-"]').forEach(panel => {
        panel.style.display = 'none';
    });

    document.querySelectorAll('.tab-btn').forEach(button => {
        button.classList.remove('active');
    });

    document.getElementById('panel-' + tab).style.display = 'block';
    btn.classList.add('active');
}
</script>
@endsection