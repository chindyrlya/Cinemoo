@extends('layouts.app')

@section('title', $movie->title)

@section('content')
<div class="detail-page">
    <div class="detail-page-inner">

        <div class="detail-top">
            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="detail-poster">

            <div class="detail-info">
                <h1 class="detail-title">{{ strtoupper($movie->title) }}</h1>

                <div class="detail-tags">
                    <span class="tag-pill">{{ $movie->genre }}</span>
                    <span class="tag-pill">{{ $movie->duration_label }}</span>
                    @if ($movie->rating)
                        <span class="tag-pill tag-rating">&#9733; {{ $movie->rating }}</span>
                    @endif
                </div>

                <p class="detail-synopsis">{{ $movie->synopsis }}</p>

                <div class="detail-meta-grid">
                    @if ($movie->director)
                        <div class="meta-block">
                            <span class="meta-label">Director:</span>
                            <span class="meta-value">{{ $movie->director }}</span>
                        </div>
                    @endif
                    @if ($movie->writer)
                        <div class="meta-block">
                            <span class="meta-label">Writer:</span>
                            <span class="meta-value">{{ $movie->writer }}</span>
                        </div>
                    @endif
                    @if ($movie->production)
                        <div class="meta-block">
                            <span class="meta-label">Production:</span>
                            <span class="meta-value">{{ $movie->production }}</span>
                        </div>
                    @endif
                </div>

                @if ($movie->cast)
                    <div class="meta-block meta-block-full">
                        <span class="meta-label">Cast:</span>
                        <span class="meta-value">{{ $movie->cast }}</span>
                    </div>
                @endif

                <h2 class="pilih-jadwal-title">Pilih Jadwal</h2>

                <div class="filter-row" id="dateRow">
                    @foreach ($dates as $i => $date)
                        <button class="filter-pill date-pill {{ $i === 0 ? 'active' : '' }}" data-date="{{ $date->format('Y-m-d') }}">
                            {{ $date->translatedFormat('d F Y') }}
                        </button>
                    @endforeach
                </div>

                <div class="filter-row" id="groupRow">
                    <button class="filter-pill group-pill active" data-group="all">All</button>
                    <button class="filter-pill group-pill" data-group="CGV">CGV</button>
                    <button class="filter-pill group-pill" data-group="XXI">XXI</button>
                    <button class="filter-pill group-pill" data-group="Cinepolis">Cinepolis</button>
                </div>

                <div class="filter-row" id="cityRow">
                    <button class="filter-pill city-pill active" data-city="all">All City</button>
                    <button class="filter-pill city-pill" data-city="Bandung">Bandung</button>
                    <button class="filter-pill city-pill" data-city="Cimahi">Cimahi</button>
                </div>
            </div>
        </div>

        <h2 class="daftar-bioskop-title">Daftar Bioskop</h2>

        <div id="cinemaList">
            @foreach ($schedules as $dateKey => $cinemaGroups)
                <div class="schedule-date-group" data-date="{{ $dateKey }}" style="{{ $loop->first ? '' : 'display:none;' }}">
                    @foreach ($cinemaGroups as $cinemaName => $items)
                        @php $cinema = $items->first()->cinema; @endphp
                        <div class="cinema-card" data-group="{{ $cinema->group }}" data-city="{{ $cinema->city }}">
                            <div class="cinema-card-head">
                                <h3 class="cinema-name">{{ strtoupper($cinema->name) }}</h3>
                                <span class="city-badge">{{ strtoupper($cinema->city) }}</span>
                            </div>

                            @foreach ($items->groupBy('studio_type') as $studioType => $studioItems)
                                <div class="cinema-studio-row">
                                    <span class="studio-type">{{ $studioType }}</span>
                                    <span class="studio-price">Rp{{ number_format($studioItems->first()->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="time-slot-row">
                                    @foreach ($studioItems as $item)
                                        <a href="{{ route('booking.seats', ['movie' => $movie->title, 'time' => $item->show_time_label]) }}?cinema={{ urlencode($cinema->name) }}&date={{ $item->show_date->format('d+F+Y') }}"
                                           class="time-slot">
                                            {{ $item->show_time_label }}
                                        </a>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endforeach

            @if ($schedules->isEmpty())
                <div class="movies-empty">Belum ada jadwal tayang untuk film ini.</div>
            @endif
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    const dateButtons = document.querySelectorAll('#dateRow .date-pill');
    const groupButtons = document.querySelectorAll('#groupRow .group-pill');
    const cityButtons = document.querySelectorAll('#cityRow .city-pill');
    const dateGroups = document.querySelectorAll('.schedule-date-group');

    let activeDate = dateGroups.length ? dateGroups[0].dataset.date : null;
    let activeGroup = 'all';
    let activeCity = 'all';

    function applyFilters() {
        dateGroups.forEach(group => {
            group.style.display = group.dataset.date === activeDate ? 'block' : 'none';
        });

        document.querySelectorAll('.cinema-card').forEach(card => {
            const matchGroup = activeGroup === 'all' || card.dataset.group === activeGroup;
            const matchCity = activeCity === 'all' || card.dataset.city === activeCity;
            card.style.display = (matchGroup && matchCity) ? 'block' : 'none';
        });
    }

    dateButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            dateButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeDate = btn.dataset.date;
            applyFilters();
        });
    });

    groupButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            groupButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeGroup = btn.dataset.group;
            applyFilters();
        });
    });

    cityButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            cityButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeCity = btn.dataset.city;
            applyFilters();
        });
    });

    applyFilters();
</script>
@endsection
