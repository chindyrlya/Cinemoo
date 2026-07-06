@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

{{-- Page Header --}}
<div class="admin-page-header">
    <div class="admin-panel-badge">⚡ ADMIN PANEL</div>
    <h1 class="admin-page-title">Dashboard CineMoo</h1>
    <p class="admin-page-sub">Selamat datang, <strong>{{ Auth::user()->name }}</strong> — kelola semua konten di sini.</p>
</div>

{{-- Welcome Banner --}}
<div class="welcome-banner">
    <div class="welcome-banner__text">
        <h2>Halo, {{ Auth::user()->name }}! 👋</h2>
        <p>Semua sistem berjalan normal. Hari ini ada yang perlu dikelola?</p>
    </div>
    <div class="welcome-banner__icon">🎬</div>
</div>

{{-- Stat Cards --}}
<div class="admin-stats">
    <div class="stat-card">
        <div class="stat-card__icon">🎬</div>
        <div class="stat-card__value">{{ $totalMovies }}</div>
        <div class="stat-card__label">Total Film</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__icon">👥</div>
        <div class="stat-card__value">{{ $totalUsers }}</div>
        <div class="stat-card__label">Total Pengguna</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__icon">🎟️</div>
        <div class="stat-card__value">{{ $totalBookings }}</div>
        <div class="stat-card__label">Tiket Terjual</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__icon">🎉</div>
        <div class="stat-card__value">{{ $totalEvents }}</div>
        <div class="stat-card__label">Event Aktif</div>
    </div>
</div>

{{-- Bottom Row: Aksi Cepat + Aktivitas Terbaru --}}
<div class="admin-bottom-row">

    {{-- Aksi Cepat --}}
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>⚡ Aksi Cepat</h3>
        </div>
        <div class="quick-actions">
            <a href="{{ route('admin.movies.create') }}" class="quick-action-item">
                <span class="quick-action-icon" style="background:#fce4ec">🎬</span>
                <span class="quick-action-label">Tambah Film Baru</span>
                <span class="quick-action-arrow">›</span>
            </a>
            <a href="{{ route('admin.movies.index') }}" class="quick-action-item">
                <span class="quick-action-icon" style="background:#e3f2fd">📋</span>
                <span class="quick-action-label">Kelola Daftar Film</span>
                <span class="quick-action-arrow">›</span>
            </a>
            <a href="{{ route('admin.events.index') }}" class="quick-action-item">
                <span class="quick-action-icon" style="background:#f3e5f5">🎉</span>
                <span class="quick-action-label">Approve Event</span>
                <span class="quick-action-arrow">›</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="quick-action-item active-item">
                <span class="quick-action-icon" style="background:#fce4ec">👥</span>
                <span class="quick-action-label">Kelola Pengguna</span>
                <span class="quick-action-arrow">›</span>
            </a>
            <a href="{{ route('home') }}" class="quick-action-item">
                <span class="quick-action-icon" style="background:#e8f5e9">🏠</span>
                <span class="quick-action-label">Lihat Halaman Utama</span>
                <span class="quick-action-arrow">›</span>
            </a>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>🕐 Aktivitas Terbaru</h3>
        </div>
        <div class="activity-list">
            <div class="activity-item activity-item--active">
                <span class="activity-dot activity-dot--pink"></span>
                <span>Admin <strong>{{ Auth::user()->name }}</strong> login — barusan</span>
            </div>
            @forelse ($recentBookings as $booking)
                <div class="activity-item">
                    <span class="activity-dot activity-dot--gray"></span>
                    <span>Booking <strong>{{ $booking->invoice_number }}</strong> —
                        {{ $booking->schedule->movie->title ?? '-' }}
                        <span class="activity-time">{{ $booking->created_at->diffForHumans() }}</span>
                    </span>
                </div>
            @empty
                <div class="activity-item">
                    <span class="activity-dot activity-dot--gray"></span>
                    <span class="text-muted">Belum ada aktivitas lain tercatat.</span>
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection