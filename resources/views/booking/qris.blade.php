@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="checkout-page">
    <div class="checkout-page-inner">

        <div class="checkout-header">
            <h1 class="checkout-title">Scan untuk Membayar</h1>
            <p class="checkout-subtitle">Selesaikan pembayaran dengan <strong class="text-pink">{{ request()->query('payment_method', 'QRIS') }}</strong> sebelum waktu habis.</p>
        </div>

        <div class="checkout-grid">
            <div class="qris-panel">
                <div class="qris-box">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=260x260&data={{ urlencode($schedule->id . '-' . $seats . '-' . now()->timestamp) }}" alt="QR Code Pembayaran" class="qris-img">
                </div>

                <div class="qris-total-label">TOTAL PEMBAYARAN</div>
                <div class="qris-total-value">Rp{{ number_format($totalPrice, 0, ',', '.') }}</div>

                <div class="qris-timer">
                    <span class="timer-dot"></span> Kode berlaku selama <span id="countdown">14:59</span>
                </div>
            </div>

            <div class="order-summary">
                <h3 class="order-summary-title">Ringkasan Pesanan</h3>

                <div class="order-row">
                    <span class="order-label">Film</span>
                    <span class="order-value">{{ $movie->title }}</span>
                </div>
                <div class="order-row">
                    <span class="order-label">Jadwal</span>
                    <span class="order-value">{{ $dateLabel }} &middot; {{ $timeLabel }}</span>
                </div>
                <div class="order-row">
                    <span class="order-label">Kursi</span>
                    <span class="order-value">{{ $seats }}</span>
                </div>
                <div class="order-row">
                    <span class="order-label">Metode</span>
                    <span class="order-value">{{ request()->query('payment_method', 'QRIS') }}</span>
                </div>

                <div class="order-divider"></div>

                <div class="order-row order-total-row">
                    <span class="order-total-label">Total Bayar</span>
                    <span class="order-total-value">Rp{{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>

                <form method="POST" action="{{ route('checkout.confirm') }}">
                    @csrf
                    <input type="hidden" name="movie" value="{{ $movie->title }}">
                    <input type="hidden" name="cinema" value="{{ $cinema->name }}">
                    <input type="hidden" name="date" value="{{ $rawDate }}">
                    <input type="hidden" name="time" value="{{ $rawTime }}">
                    <input type="hidden" name="seats" value="{{ $seats }}">
                    <input type="hidden" name="payment_method" value="{{ request()->query('payment_method', 'QRIS') }}">

                    <button type="submit" class="btn-checkout-bayar">Saya Sudah Bayar</button>
                </form>

                <div class="back-link-wrap">
                    <a href="{{ route('checkout.payment', ['movie' => $movie->title, 'cinema' => $cinema->name, 'date' => $rawDate, 'time' => $rawTime, 'seats' => $seats]) }}" class="back-link">&larr; Ganti metode pembayaran</a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    let seconds = 14 * 60 + 59;
    const el = document.getElementById('countdown');

    const timer = setInterval(() => {
        seconds--;
        if (seconds <= 0) {
            clearInterval(timer);
            el.textContent = '00:00';
            return;
        }
        const m = Math.floor(seconds / 60).toString().padStart(2, '0');
        const s = (seconds % 60).toString().padStart(2, '0');
        el.textContent = `${m}:${s}`;
    }, 1000);
</script>
@endsection
