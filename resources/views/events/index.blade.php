@extends('layouts.app')

@section('title', 'Event — CineMoo')

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="event-hero">
    <div class="event-hero__badge">EVENT CINEMOO</div>
    <h1 class="event-hero__title">Event yang Sedang Berlangsung</h1>
    <p class="event-hero__subtitle">Berbagai komunitas, perusahaan, hingga fanbase telah mempercayakan event mereka kepada CineMoo.</p>
</section>

{{-- ===== SUCCESS ALERT ===== --}}
@if (session('success'))
    <div class="alert alert--success">
        <span>✓</span> {{ session('success') }}
    </div>
@endif

{{-- ===== EVENT LIST / CAROUSEL ===== --}}
<section class="event-list-section">
    <div class="event-carousel-wrapper">
        <button class="carousel-btn carousel-btn--prev" id="carouselPrev">&#8249;</button>

        <div class="event-carousel" id="eventCarousel">
            @forelse ($events as $event)
                <div class="event-card">
                    <div class="event-card__image">
                        @if ($event->image)
                            <img src="{{ Storage::url($event->image) }}"
                                 alt="{{ $event->title }}"
                                 loading="lazy">
                        @else
                            <div class="event-card__image-placeholder">
                                <span>🎬</span>
                            </div>
                        @endif
                    </div>
                    <div class="event-card__body">
                        <span class="event-badge">{{ $event->category }}</span>
                        <h3 class="event-card__title">{{ $event->title }}</h3>
                        @if ($event->features)
                            <div class="event-card__features">
                                @foreach ($event->features as $feature)
                                    <span class="event-feature">✓ {{ $feature }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="event-empty">Belum ada event tersedia saat ini.</p>
            @endforelse
        </div>

        <button class="carousel-btn carousel-btn--next" id="carouselNext">&#8250;</button>
    </div>
</section>

{{-- ===== BOOKING FORM SECTION ===== --}}
<section class="event-booking-section">
    <div class="event-booking-container">
        <div class="event-booking-header">
            <h2 class="event-booking-title">Ajukan Event Kamu</h2>
            <p class="event-booking-desc">Isi form di bawah dan tim CineMoo akan menghubungi kamu dalam 1×24 jam.</p>
        </div>

        <form action="{{ route('events.book') }}" method="POST" enctype="multipart/form-data" class="booking-form">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="name" name="name"
                           class="form-input @error('name') is-error @enderror"
                           placeholder="Masukkan nama lengkap"
                           value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}">
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email"
                           class="form-input @error('email') is-error @enderror"
                           placeholder="contoh@email.com"
                           value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Nomor HP <span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone"
                           class="form-input @error('phone') is-error @enderror"
                           placeholder="08xxxxxxxxxx"
                           value="{{ old('phone') }}">
                    @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="event_type" class="form-label">Jenis Event <span class="required">*</span></label>
                    <select id="event_type" name="event_type"
                            class="form-input form-select @error('event_type') is-error @enderror">
                        <option value="" disabled selected>Pilih jenis event</option>
                        @foreach(['Nobar','Birthday','Kpop Event','Corporate','Komunitas','Lainnya'] as $type)
                            <option value="{{ $type }}" {{ old('event_type') === $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                    @error('event_type')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="event_date" class="form-label">Tanggal Event <span class="required">*</span></label>
                    <input type="date" id="event_date" name="event_date"
                           class="form-input @error('event_date') is-error @enderror"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           value="{{ old('event_date') }}">
                    @error('event_date')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="guest_count" class="form-label">Jumlah Tamu <span class="required">*</span></label>
                    <input type="number" id="guest_count" name="guest_count"
                           class="form-input @error('guest_count') is-error @enderror"
                           placeholder="Estimasi jumlah tamu" min="1"
                           value="{{ old('guest_count') }}">
                    @error('guest_count')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="payment_method" class="form-label">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method"
                            class="form-input form-select @error('payment_method') is-error @enderror">
                        <option value="" disabled selected>Pilih metode pembayaran</option>
                        @foreach(['Transfer Bank', 'QRIS', 'Tunai', 'Kartu Kredit/Debit'] as $method)
                            <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>
                                {{ $method }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_method')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="cinema_preference" class="form-label">Preferensi Studio / Bioskop</label>
                    <select id="cinema_preference" name="cinema_preference"
                            class="form-input form-select @error('cinema_preference') is-error @enderror"
                            onchange="updatePrice()">
                        <option value="" disabled selected>Pilih studio bioskop</option>
                        <option value="CGV Bandung"               data-price="1500000" {{ old('cinema_preference') === 'CGV Bandung' ? 'selected' : '' }}>CGV Bandung</option>
                        <option value="CGV Cimahi"                data-price="1500000" {{ old('cinema_preference') === 'CGV Cimahi' ? 'selected' : '' }}>CGV Cimahi</option>
                        <option value="XXI Braga"                 data-price="1750000" {{ old('cinema_preference') === 'XXI Braga' ? 'selected' : '' }}>XXI Braga</option>
                        <option value="XXI Paris Van Java"        data-price="1750000" {{ old('cinema_preference') === 'XXI Paris Van Java' ? 'selected' : '' }}>XXI Paris Van Java</option>
                        <option value="Cinepolis BEC"             data-price="2000000" {{ old('cinema_preference') === 'Cinepolis BEC' ? 'selected' : '' }}>Cinepolis BEC</option>
                        <option value="Cinepolis Cihampelas Walk" data-price="2000000" {{ old('cinema_preference') === 'Cinepolis Cihampelas Walk' ? 'selected' : '' }}>Cinepolis Cihampelas Walk</option>
                    </select>
                    @error('cinema_preference')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="studio_duration" class="form-label">Durasi Sewa (Jam)</label>
                    <select id="studio_duration" name="studio_duration"
                            class="form-input form-select"
                            onchange="updatePrice()">
                        @foreach([2,3,4,5,6] as $hour)
                            <option value="{{ $hour }}" {{ old('studio_duration', 2) == $hour ? 'selected' : '' }}>
                                {{ $hour }} Jam
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Estimasi Harga Sewa</label>
                    <div class="price-display">
                        <span id="priceText">— Pilih studio & durasi dulu</span>
                    </div>
                </div>

            </div>

            {{-- Upload bukti QRIS --}}
            <div class="form-group form-group--full">
                <label for="payment_proof" class="form-label">Upload Bukti Pembayaran QRIS</label>
                <div class="qris-info">
                    <p>Transfer ke nomor QRIS: <strong>085xxxxxxxxx (CineMoo)</strong></p>
                </div>
                <input type="file" id="payment_proof" name="payment_proof"
                       accept="image/jpg,image/jpeg,image/png"
                       class="form-input @error('payment_proof') is-error @enderror">
                @error('payment_proof')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            {{-- Rekening refund --}}
            <div class="form-group form-group--full">
                <label class="form-label">Nomor Rekening untuk Refund <span class="form-label-hint">(jika pengajuan ditolak)</span></label>
                <div class="form-grid" style="margin-top:8px;">
                    <div class="form-group">
                        <select name="refund_bank"
                                class="form-input form-select @error('refund_bank') is-error @enderror">
                            <option value="" disabled selected>Pilih bank</option>
                            @foreach(['BCA','BNI','BRI','Mandiri','BSI','CIMB','Jenius','GoPay','OVO','Dana'] as $bank)
                                <option value="{{ $bank }}" {{ old('refund_bank') === $bank ? 'selected' : '' }}>{{ $bank }}</option>
                            @endforeach
                        </select>
                        @error('refund_bank')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <input type="text" name="refund_account_number"
                               class="form-input @error('refund_account_number') is-error @enderror"
                               placeholder="Nomor rekening / akun"
                               value="{{ old('refund_account_number') }}">
                        @error('refund_account_number')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <input type="text" name="refund_account_name"
                               class="form-input @error('refund_account_name') is-error @enderror"
                               placeholder="Nama pemilik rekening"
                               value="{{ old('refund_account_name') }}">
                        @error('refund_account_name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="form-group form-group--full">
                <label for="message" class="form-label">Pesan / Catatan Tambahan</label>
                <textarea id="message" name="message" rows="4"
                          class="form-input form-textarea @error('message') is-error @enderror"
                          placeholder="Ceritakan kebutuhan event kamu lebih detail...">{{ old('message') }}</textarea>
                @error('message')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            @guest
                <p class="form-login-hint">
                    💡 <a href="{{ route('login') }}">Login</a> supaya kamu bisa memantau status pengajuan di halaman My Bookings.
                </p>
            @endguest

            <div class="form-submit">
                <button type="submit" class="btn-submit">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</section>

@endsection

@section('scripts')
<script>
    const carousel     = document.getElementById('eventCarousel');
    const btnPrev      = document.getElementById('carouselPrev');
    const btnNext      = document.getElementById('carouselNext');
    const scrollAmount = 340;

    btnNext.addEventListener('click', () => {
        carousel.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    });
    btnPrev.addEventListener('click', () => {
        carousel.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    });

    function updatePrice() {
        const select   = document.getElementById('cinema_preference');
        const duration = parseInt(document.getElementById('studio_duration').value) || 2;
        const option   = select.options[select.selectedIndex];
        const priceEl  = document.getElementById('priceText');

        if (!option || !option.dataset.price) {
            priceEl.textContent = '— Pilih studio & durasi dulu';
            return;
        }

        const base      = parseInt(option.dataset.price);
        const extra     = Math.max(0, duration - 2) * 500000;
        const total     = base + extra;
        const formatted = new Intl.NumberFormat('id-ID').format(total);

        priceEl.textContent = `Rp ${formatted} (${duration} jam)`;
    }
</script>
@endsection