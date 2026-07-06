@extends('admin.layout')

@section('title', 'Kelola Booking')

@section('content')

<div class="admin-card">
    <div class="admin-card-header">
        <h3>Daftar Booking Tiket</h3>
    </div>

    {{-- Filter --}}
    <form method="GET" class="admin-filter">
        <input type="text" name="search" class="admin-input" style="max-width:240px"
               placeholder="Cari invoice / film..." value="{{ request('search') }}">
        <select name="status" class="admin-input admin-select" style="max-width:160px">
            <option value="">Semua Status</option>
            <option value="paid"      {{ request('status') === 'paid'      ? 'selected' : '' }}>Paid</option>
            <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button type="submit" class="admin-btn admin-btn--sm">Filter</button>
        <a href="{{ route('admin.bookings.index') }}" class="admin-link">Reset</a>
    </form>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Film</th>
                    <th>Bioskop</th>
                    <th>Jadwal</th>
                    <th>Kursi</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td><code style="font-size:0.75rem">{{ $booking->invoice_number }}</code></td>
                        <td class="fw-600">{{ $booking->schedule->movie->title ?? '-' }}</td>
                        <td>{{ $booking->schedule->cinema->name ?? '-' }}</td>
                        <td>
                            <div>{{ $booking->schedule->show_date?->format('d M Y') ?? '-' }}</div>
                            <div class="text-sm text-muted">{{ $booking->schedule->show_time ?? '' }}</div>
                        </td>
                        <td>{{ $booking->seats }}</td>
                        <td>{{ $booking->total_price_label }}</td>
                        <td>{{ $booking->payment_method }}</td>
                        <td>
                            <span class="badge badge--{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                        </td>
                        <td>
                            @if($booking->status === 'pending')
                                <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST"
                                      onsubmit="return confirm('Batalkan booking ini?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="action-btn action-btn--delete">Batalkan</button>
                                </form>
                            @else
                                <span class="text-muted text-sm">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="table-empty">Belum ada booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination">
        {{ $bookings->appends(request()->query())->links() }}
    </div>
</div>

@endsection