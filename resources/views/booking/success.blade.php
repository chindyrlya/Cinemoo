@extends('layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="success-page">
    <div class="success-page-inner">

        <div class="success-icon-wrap">
            <span class="success-check">&#10003;</span>
        </div>
        <h1 class="success-title">Pembayaran Berhasil</h1>
        <p class="success-subtitle">Tiket kamu sudah siap. Tunjukkan barcode di bawah saat masuk studio.</p>

        <div class="success-grid">
            <div class="invoice-card">
                <div class="invoice-head">
                    <div>
                        <div class="invoice-label">NOMOR INVOICE</div>
                        <div class="invoice-number">{{ $booking->invoice_number }}</div>
                    </div>
                    <span class="status-badge">LUNAS</span>
                </div>

                <div class="invoice-divider"></div>

                <div class="invoice-detail-grid">
                    <div>
                        <div class="invoice-label">FILM</div>
                        <div class="invoice-value">{{ $booking->schedule->movie->title }}</div>
                    </div>
                    <div>
                        <div class="invoice-label">BIOSKOP</div>
                        <div class="invoice-value">{{ $booking->schedule->cinema->name }}</div>
                    </div>
                    <div>
                        <div class="invoice-label">STUDIO</div>
                        <div class="invoice-value">{{ $booking->schedule->studio_label }} &middot; {{ $booking->schedule->studio_type }}</div>
                    </div>

                    <div>
                        <div class="invoice-label">TANGGAL TAYANG</div>
                        <div class="invoice-value">{{ $booking->schedule->show_date->translatedFormat('d F Y') }}</div>
                    </div>
                    <div>
                        <div class="invoice-label">JAM TAYANG</div>
                        <div class="invoice-value">{{ $booking->schedule->show_time_label }}</div>
                    </div>
                    <div>
                        <div class="invoice-label">KURSI</div>
                        <div class="invoice-value">{{ $booking->seats }}</div>
                    </div>
                </div>

                <div class="invoice-divider"></div>

                <div class="invoice-detail-grid">
                    <div>
                        <div class="invoice-label">JUMLAH TIKET</div>
                        <div class="invoice-value">{{ $booking->ticket_count }} tiket</div>
                    </div>
                    <div>
                        <div class="invoice-label">METODE PEMBAYARAN</div>
                        <div class="invoice-value">{{ $booking->payment_method }}</div>
                    </div>
                    <div>
                        <div class="invoice-label">WAKTU PEMBAYARAN</div>
                        <div class="invoice-value">{{ $booking->paid_at->translatedFormat('d F Y, H:i') }}</div>
                    </div>
                </div>

                <div class="invoice-total-block">
                    <div class="invoice-label">TOTAL PEMBAYARAN</div>
                    <div class="invoice-total">{{ $booking->total_price_label }}</div>
                </div>

                <div class="success-actions">
                    <a href="{{ route('home') }}" class="btn-secondary-outline">Kembali ke Beranda</a>
                    <button type="button" onclick="window.print()" class="btn-checkout-bayar btn-cetak">Cetak / Simpan Tiket</button>
                </div>
            </div>

            <div class="eticket-card">
                <div class="eticket-head">
                    <span class="eticket-brand">CineMoo</span>
                    <span class="eticket-badge">E-TICKET</span>
                </div>

                <div class="eticket-body">
                    <h3 class="eticket-movie">{{ $booking->schedule->movie->title }}</h3>
                    <p class="eticket-cinema">{{ $booking->schedule->cinema->name }}</p>

                    <div class="eticket-meta-grid">
                        <div>
                            <div class="invoice-label">TANGGAL</div>
                            <div class="invoice-value">{{ $booking->schedule->show_date->translatedFormat('d F Y') }}</div>
                        </div>
                        <div>
                            <div class="invoice-label">JAM</div>
                            <div class="invoice-value">{{ $booking->schedule->show_time_label }}</div>
                        </div>
                        <div>
                            <div class="invoice-label">KURSI</div>
                            <div class="invoice-value">{{ $booking->seats }}</div>
                        </div>
                    </div>

                    <div class="eticket-divider"></div>

                    <div class="eticket-barcode">
                        <img src="https://barcode.tec-it.com/barcode.ashx?data={{ $booking->ticket_code }}&code=Code128&dpi=120" alt="Barcode tiket" class="barcode-img">
                    </div>

                    <div class="eticket-code">{{ $booking->ticket_code }}</div>
                    <p class="eticket-note">Tunjukkan kode ini ke petugas studio</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
