@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="checkout-page">
    <div class="checkout-page-inner">

        <div class="checkout-header">
            <h1 class="checkout-title">Checkout</h1>
            <p class="checkout-subtitle">Periksa pesanan kamu dan pilih metode pembayaran.</p>
        </div>

        <div class="checkout-grid">
            <div class="checkout-main">
                <h2 class="checkout-section-title">Pilih Metode Pembayaran</h2>

                <form id="paymentForm" method="POST" action="{{ route('checkout.processPayment') }}">
                    @csrf
                    <input type="hidden" name="movie" value="{{ $movie->title }}">
                    <input type="hidden" name="cinema" value="{{ $cinema->name }}">
                    <input type="hidden" name="date" value="{{ $rawDate }}">
                    <input type="hidden" name="time" value="{{ $rawTime }}">
                    <input type="hidden" name="seats" value="{{ $seats }}">

                    <div class="payment-option active" data-value="QRIS">
                        <div class="payment-icon payment-icon-qris">&#9673;</div>
                        <div class="payment-text">
                            <div class="payment-name">QRIS</div>
                            <div class="payment-desc">Bayar pakai e-wallet / m-banking apapun</div>
                        </div>
                    </div>

                    <div class="payment-option" data-value="GoPay">
                        <div class="payment-icon payment-icon-gopay">G</div>
                        <div class="payment-text">
                            <div class="payment-name">GoPay</div>
                            <div class="payment-desc">Saldo GoPay</div>
                        </div>
                    </div>

                    <div class="payment-option" data-value="OVO">
                        <div class="payment-icon payment-icon-ovo">O</div>
                        <div class="payment-text">
                            <div class="payment-name">OVO</div>
                            <div class="payment-desc">Saldo OVO</div>
                        </div>
                    </div>

                    <div class="payment-option" data-value="BCA Virtual Account">
                        <div class="payment-icon payment-icon-bca">B</div>
                        <div class="payment-text">
                            <div class="payment-name">BCA Virtual Account</div>
                            <div class="payment-desc">Transfer melalui ATM/m-Banking BCA</div>
                        </div>
                    </div>

                    <input type="hidden" name="payment_method" id="paymentMethodInput" value="QRIS">

                    <button type="submit" class="btn-checkout-bayar">Checkout &amp; Bayar</button>
                </form>

                <div class="back-link-wrap">
                    <a href="{{ route('booking.seats', ['movie' => $movie->title, 'time' => $rawTime]) }}?cinema={{ urlencode($cinema->name) }}&date={{ $rawDate }}" class="back-link">&larr; Kembali pilih kursi</a>
                </div>
            </div>

            <div class="order-summary">
                <h3 class="order-summary-title">Ringkasan Pesanan</h3>

                <div class="order-row">
                    <span class="order-label">Film</span>
                    <span class="order-value">{{ $movie->title }}</span>
                </div>
                <div class="order-row">
                    <span class="order-label">Bioskop</span>
                    <span class="order-value">{{ $cinema->name }}</span>
                </div>
                <div class="order-row">
                    <span class="order-label">Studio</span>
                    <span class="order-value">{{ $schedule->studio_label }} &middot; {{ $schedule->studio_type }}</span>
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
                    <span class="order-label">Jumlah Tiket</span>
                    <span class="order-value">{{ $ticketCount }} tiket</span>
                </div>

                <div class="order-divider"></div>

                <div class="order-row order-total-row">
                    <span class="order-total-label">Total Bayar</span>
                    <span class="order-total-value">Rp{{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.payment-option').forEach(opt => {
        opt.addEventListener('click', () => {
            document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('active'));
            opt.classList.add('active');
            document.getElementById('paymentMethodInput').value = opt.dataset.value;
        });
    });
</script>
@endsection
