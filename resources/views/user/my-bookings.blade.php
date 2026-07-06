@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')

<div class="my-bookings-page">
    <div class="my-bookings-container">

        {{-- Header --}}
        <div class="my-bookings-header">
            <h1 class="my-bookings-title">My Bookings</h1>
            <p class="my-bookings-sub">Pantau status pengajuan event kamu di sini.</p>
        </div>

        {{-- ===== NOTIFIKASI ===== --}}
        @if ($notifications->count())
            <div class="notif-section">
                <h2 class="notif-section-title">🔔 Notifikasi</h2>
                <div class="notif-list">
                    @foreach ($notifications as $notif)
                        <div class="notif-item notif-item--{{ $notif->type }} {{ $notif->is_read ? 'is-read' : '' }}">
                            <div class="notif-icon">
                                @if ($notif->type === 'success') 🎉
                                @elseif ($notif->type === 'rejected') ❌
                                @else ℹ️
                                @endif
                            </div>
                            <div class="notif-body">
                                <div class="notif-title">{{ $notif->title }}</div>
                                <div class="notif-message">{{ $notif->message }}</div>
                                <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
                            </div>
                            @if (!$notif->is_read)
                                <span class="notif-dot"></span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ===== BOOKING LIST ===== --}}
        <div class="bookings-section">
            <h2 class="notif-section-title">🎟️ Daftar Pengajuan Event</h2>

            @forelse ($bookings as $booking)
                <div class="booking-card booking-card--{{ $booking->status }}">
                    <div class="booking-card__header">
                        <div class="booking-card__type">{{ $booking->event_type }}</div>
                        <span class="booking-status booking-status--{{ $booking->status }}">
                            @if ($booking->status === 'pending') ⏳ Menunggu
                            @elseif ($booking->status === 'confirmed') ✅ Dikonfirmasi
                            @elseif ($booking->status === 'rejected') ❌ Ditolak
                            @endif
                        </span>
                    </div>

                    <div class="booking-card__body">
                        <div class="booking-info-grid">
                            <div class="booking-info-item">
                                <span class="booking-info-label">📅 Tanggal Event</span>
                                <span class="booking-info-value">{{ $booking->event_date->format('d M Y') }}</span>
                            </div>
                            <div class="booking-info-item">
                                <span class="booking-info-label">👥 Jumlah Tamu</span>
                                <span class="booking-info-value">{{ $booking->guest_count }} orang</span>
                            </div>
                            <div class="booking-info-item">
                                <span class="booking-info-label">📞 No. HP</span>
                                <span class="booking-info-value">{{ $booking->phone }}</span>
                            </div>
                            <div class="booking-info-item">
                                <span class="booking-info-label">📧 Email</span>
                                <span class="booking-info-value">{{ $booking->email }}</span>
                            </div>
                        </div>

                        @if ($booking->message)
                            <div class="booking-message">
                                <span class="booking-info-label">💬 Catatan:</span>
                                <p>{{ $booking->message }}</p>
                            </div>
                        @endif

                        {{-- Info tambahan jika sudah dikonfirmasi --}}
                        @if ($booking->status === 'confirmed')
                            <div class="booking-confirmed-banner">
                                🎉 <strong>Pengajuan kamu telah dikonfirmasi!</strong>
                                Tim CineMoo akan segera menghubungi kamu melalui email atau nomor HP yang terdaftar.
                            </div>
                        @elseif ($booking->status === 'rejected')
                            <div class="booking-rejected-banner">
                                Pengajuan ini tidak dapat diproses. Silakan hubungi kami di
                                <strong>help@cinemoo.id</strong> untuk informasi lebih lanjut.
                            </div>
                        @endif
                    </div>

                    <div class="booking-card__footer">
                        <span class="booking-time">Diajukan {{ $booking->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            @empty
                <div class="bookings-empty">
                    <div class="bookings-empty-icon">🎬</div>
                    <p>Kamu belum pernah mengajukan booking event.</p>
                    <a href="{{ route('events') }}" class="btn-to-event">Lihat Event →</a>
                </div>
            @endforelse
        </div>

    </div>
</div>

@endsection