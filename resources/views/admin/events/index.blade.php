@extends('admin.layout')

@section('title', 'Kelola Event')

@section('content')

{{-- ===== DAFTAR EVENT ===== --}}
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Daftar Event</h3>
        <a href="{{ route('admin.events.create') }}" class="admin-btn">+ Tambah Event</a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Judul</th>
                    <th>Fitur</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td><span class="badge badge--pending">{{ $event->category }}</span></td>
                        <td class="fw-600">{{ $event->title }}</td>
                        <td>
                            @if($event->features)
                                <div style="display:flex;flex-wrap:wrap;gap:4px">
                                    @foreach($event->features as $f)
                                        <span class="tag">{{ $f }}</span>
                                    @endforeach
                                </div>
                            @else — @endif
                        </td>
                        <td>
                            <span class="badge badge--{{ $event->is_active ? 'paid' : 'cancelled' }}">
                                {{ $event->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.events.edit', $event) }}" class="action-btn action-btn--edit">Edit</a>
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                      onsubmit="return confirm('Hapus event ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn action-btn--delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="table-empty">Belum ada event.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===== PENGAJUAN BOOKING EVENT ===== --}}
<div class="admin-card" style="margin-top:24px">
    <div class="admin-card-header">
        <h3>Pengajuan Booking Event</h3>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jenis Event</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($eventBookings as $eb)
                    <tr class="booking-row" onclick="toggleDetail('detail-{{ $eb->id }}')" style="cursor:pointer">
                        <td>
                            <div class="fw-600">{{ $eb->name }}</div>
                            <div class="text-sm text-muted">{{ $eb->email }}</div>
                        </td>
                        <td>{{ $eb->event_type }}</td>
                        <td>{{ $eb->event_date->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge--{{ $eb->status }}">{{ ucfirst($eb->status) }}</span>
                        </td>
                        <td onclick="event.stopPropagation()">
                            <div class="table-actions">
                                @if($eb->status === 'pending')
                                    <form action="{{ route('admin.events.bookings.confirm', $eb) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="action-btn action-btn--edit">✓ Konfirmasi</button>
                                    </form>
                                    <form action="{{ route('admin.events.bookings.reject', $eb) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="action-btn action-btn--delete">✗ Tolak</button>
                                    </form>
                                @else
                                    <span class="text-muted text-sm">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- Detail row --}}
                    <tr id="detail-{{ $eb->id }}" class="booking-detail-row" style="display:none">
                        <td colspan="5">
                            <div class="booking-detail-grid">
                                <div class="detail-block">
                                    <span class="detail-label">📞 Kontak</span>
                                    <span class="detail-value">{{ $eb->phone }}</span>
                                </div>
                                <div class="detail-block">
                                    <span class="detail-label">👥 Jumlah Tamu</span>
                                    <span class="detail-value">{{ $eb->guest_count }} orang</span>
                                </div>
                                <div class="detail-block">
                                    <span class="detail-label">🎬 Studio / Bioskop</span>
                                    <span class="detail-value">{{ $eb->cinema_preference ?? '—' }}</span>
                                </div>
                                <div class="detail-block">
                                    <span class="detail-label">⏱ Durasi Sewa</span>
                                    <span class="detail-value">{{ $eb->studio_duration ? $eb->studio_duration . ' jam' : '—' }}</span>
                                </div>
                                <div class="detail-block">
                                    <span class="detail-label">💰 Total Harga</span>
                                    <span class="detail-value">{{ $eb->total_price ? 'Rp ' . number_format($eb->total_price, 0, ',', '.') : '—' }}</span>
                                </div>
                                <div class="detail-block">
                                    <span class="detail-label">💳 Metode Bayar</span>
                                    <span class="detail-value">{{ $eb->payment_method ?? '—' }}</span>
                                </div>
                                <div class="detail-block">
                                    <span class="detail-label">🧾 Bukti Bayar</span>
                                    <span class="detail-value">
                                        @if($eb->payment_proof)
                                            <a href="{{ Storage::url($eb->payment_proof) }}" target="_blank" class="action-btn action-btn--edit">Lihat Foto</a>
                                        @else —
                                        @endif
                                    </span>
                                </div>
                                <div class="detail-block">
                                    <span class="detail-label">🏦 Rekening Refund</span>
                                    <span class="detail-value">
                                        @if($eb->refund_bank)
                                            {{ $eb->refund_bank }} — {{ $eb->refund_account_number }}<br>
                                            <span class="text-muted">a.n. {{ $eb->refund_account_name }}</span>
                                        @else —
                                        @endif
                                    </span>
                                </div>
                                @if($eb->message)
                                <div class="detail-block detail-block--full">
                                    <span class="detail-label">📝 Pesan / Catatan</span>
                                    <span class="detail-value">{{ $eb->message }}</span>
                                </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="table-empty">Belum ada pengajuan event.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function toggleDetail(id) {
        const row = document.getElementById(id);
        row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
    }
</script>

<style>
    .booking-row:hover { background: #fff0f5; }

    .booking-detail-row td {
        background: #fdf2f8;
        padding: 16px 20px;
        border-bottom: 2px solid #f9a8d4;
    }

    .booking-detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 12px 24px;
    }

    .detail-block { display: flex; flex-direction: column; gap: 4px; }
    .detail-block--full { grid-column: 1 / -1; }

    .detail-label {
        font-size: 11px;
        font-weight: 600;
        color: #be185d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value { font-size: 14px; color: #333; }
</style>
@endsection