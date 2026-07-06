@extends('admin.layout')

@section('title', 'Kelola Film')

@section('content')

<div class="admin-card">
    <div class="admin-card-header">
        <h3>Daftar Film</h3>
        <a href="{{ route('admin.movies.create') }}" class="admin-btn">+ Tambah Film</a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Poster</th>
                    <th>Judul</th>
                    <th>Genre</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th>Rating</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($movies as $movie)
                    <tr>
                        <td>
                            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}"
                                 class="table-poster" onerror="this.src='https://ui-avatars.com/api/?name=No+Image&size=50&background=f9a8d4&color=fff'"
                        </td>
                        <td>
                            <div class="fw-600">{{ $movie->title }}</div>
                            <div class="text-sm text-muted">{{ $movie->director }}</div>
                        </td>
                        <td>{{ $movie->genre }}</td>
                        <td>{{ $movie->duration_label }}</td>
                        <td>
                            <span class="badge badge--{{ $movie->status === 'now_showing' ? 'paid' : ($movie->status === 'coming_soon' ? 'pending' : 'cancelled') }}">
                                {{ $movie->status === 'now_showing' ? 'Tayang' : ($movie->status === 'coming_soon' ? 'Segera' : ucfirst($movie->status)) }}
                            </span>
                        </td>
                        <td>⭐ {{ $movie->rating }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.movies.edit', $movie) }}" class="action-btn action-btn--edit">Edit</a>
                                <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST"
                                      onsubmit="return confirm('Hapus film {{ addslashes($movie->title) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn action-btn--delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="table-empty">Belum ada film.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination">
        {{ $movies->links() }}
    </div>
</div>

@endsection