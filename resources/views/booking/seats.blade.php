@extends('layouts.app')

@section('title', 'Pilih Kursi')

@section('content')
<div class="seats-page">
    <div class="seats-page-inner">

        <div class="seats-main">
            <div class="screen-curve"></div>
            <div class="screen-label">LAYAR</div>

            <div class="seat-map">
                @foreach ($layout as $rowLetter => $seats)
                    <div class="seat-row">
                        <span class="row-label">{{ $rowLetter }}</span>
                        <div class="seat-row-left">
                            @foreach (array_slice($seats, 0, 6) as $seat)
                                @php $isTaken = in_array($seat['code'], $takenSeats); @endphp
                                <button
                                    type="button"
                                    class="seat-btn {{ $seat['is_vip'] ? 'seat-vip' : '' }} {{ $isTaken ? 'seat-taken' : '' }}"
                                    data-code="{{ $seat['code'] }}"
                                    data-price="{{ $seat['is_vip'] ? $schedule->vip_price : $schedule->price }}"
                                    {{ $isTaken ? 'disabled' : '' }}
                                >{{ substr($seat['code'], 1) }}</button>
                            @endforeach
                        </div>
                        <div class="seat-row-right">
                            @foreach (array_slice($seats, 6, 6) as $seat)
                                @php $isTaken = in_array($seat['code'], $takenSeats); @endphp
                                <button
                                    type="button"
                                    class="seat-btn {{ $seat['is_vip'] ? 'seat-vip' : '' }} {{ $isTaken ? 'seat-taken' : '' }}"
                                    data-code="{{ $seat['code'] }}"
                                    data-price="{{ $seat['is_vip'] ? $schedule->vip_price : $schedule->price }}"
                                    {{ $isTaken ? 'disabled' : '' }}
                                >{{ substr($seat['code'], 1) }}</button>
                            @endforeach
                        </div>
                        <span class="row-label">{{ $rowLetter }}</span>
                    </div>
                @endforeach
            </div>

            <div class="seat-legend">
                <div class="legend-item"><span class="legend-dot legend-available"></span> Tersedia</div>
                <div class="legend-item"><span class="legend-dot legend-vip"></span> VIP</div>
                <div class="legend-item"><span class="legend-dot legend-selected"></span> Dipilih</div>
                <div class="legend-item"><span class="legend-dot legend-taken"></span> Terisi</div>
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
                <span class="order-label">Jadwal</span>
                <span class="order-value">{{ $dateLabel }} &middot; {{ $timeLabel }}</span>
            </div>

            <div class="order-divider"></div>

            <div class="order-row">
                <span class="order-label">Kursi Dipilih</span>
                <span class="order-value" id="selectedSeatsLabel">&mdash;</span>
            </div>
            <div class="order-row">
                <span class="order-label">Jumlah Tiket</span>
                <span class="order-value" id="ticketCountLabel">0</span>
            </div>

            <div class="order-divider"></div>

            <div class="order-row order-total-row">
                <span class="order-total-label">Total Harga</span>
                <span class="order-total-value" id="totalPriceLabel">Rp0</span>
            </div>

            <form id="seatForm" method="POST" action="{{ route('booking.chooseSeats') }}">
                @csrf
                <input type="hidden" name="movie" value="{{ $movie->title }}">
                <input type="hidden" name="cinema" value="{{ $cinema->name }}">
                <input type="hidden" name="date" value="{{ request()->query('date') }}">
                <input type="hidden" name="time" value="{{ $timeLabel }}">
                <input type="hidden" name="seats" id="seatsInput" value="">

                <button type="submit" class="btn-pilih-kursi" id="submitSeatsBtn" disabled>Pilih Kursi Terlebih Dahulu</button>
            </form>

            <p class="seat-note">Maksimal 6 kursi per pemesanan.</p>

            <div class="back-link-wrap">
                <a href="{{ route('movie.detail', $movie->id) }}" class="back-link">&larr; Kembali ke Jadwal</a>
            </div>
        </div>

    </div>

    <div class="movie-strip">
        <h4 class="movie-strip-title">{{ $movie->title }}</h4>
        <p class="movie-strip-sub">Detail jadwal tayang yang kamu pilih</p>
        <div class="movie-strip-tags">
            <span class="strip-tag">{{ $cinema->name }}</span>
            <span class="strip-tag">{{ $schedule->studio_type }}</span>
            <span class="strip-tag">{{ $dateLabel }}</span>
            <span class="strip-tag strip-tag-active">{{ $timeLabel }}</span>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const MAX_SEATS = 6;
    let selected = [];

    function formatRupiah(num) {
        return 'Rp' + num.toLocaleString('id-ID');
    }

    function updateSummary() {
        const label = document.getElementById('selectedSeatsLabel');
        const countLabel = document.getElementById('ticketCountLabel');
        const totalLabel = document.getElementById('totalPriceLabel');
        const seatsInput = document.getElementById('seatsInput');
        const submitBtn = document.getElementById('submitSeatsBtn');

        if (selected.length === 0) {
            label.textContent = '—';
            countLabel.textContent = '0';
            totalLabel.textContent = 'Rp0';
            submitBtn.disabled = true;
            submitBtn.textContent = 'Pilih Kursi Terlebih Dahulu';
        } else {
            const codes = selected.map(s => s.code);
            label.textContent = codes.join(', ');
            countLabel.textContent = selected.length;
            const total = selected.reduce((sum, s) => sum + s.price, 0);
            totalLabel.textContent = formatRupiah(total);
            submitBtn.disabled = false;
            submitBtn.textContent = 'Lanjut ke Pembayaran';
        }

        seatsInput.value = selected.map(s => s.code).join(',');
    }

    document.querySelectorAll('.seat-btn:not(.seat-taken)').forEach(btn => {
        btn.addEventListener('click', () => {
            const code = btn.dataset.code;
            const price = parseInt(btn.dataset.price, 10);
            const existingIndex = selected.findIndex(s => s.code === code);

            if (existingIndex >= 0) {
                selected.splice(existingIndex, 1);
                btn.classList.remove('seat-selected');
            } else {
                if (selected.length >= MAX_SEATS) {
                    alert('Maksimal 6 kursi per pemesanan.');
                    return;
                }
                selected.push({ code, price });
                btn.classList.add('seat-selected');
            }

            updateSummary();
        });
    });

    updateSummary();
</script>
@endsection
