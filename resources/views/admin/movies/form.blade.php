@extends('admin.layout')

@section('title', isset($movie) ? 'Edit Film' : 'Tambah Film')

@section('content')

<div class="admin-card" style="max-width:760px">
    <div class="admin-card-header">
        <h3>{{ isset($movie) ? 'Edit Film' : 'Tambah Film Baru' }}</h3>
        <a href="{{ route('admin.movies.index') }}" class="admin-link">← Kembali</a>
    </div>

    <form action="{{ isset($movie) ? route('admin.movies.update', $movie) : route('admin.movies.store') }}"
          method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        @if(isset($movie)) @method('PUT') @endif

        <div class="form-grid-2">
            <div class="admin-form-group">
                <label>Judul Film <span class="required">*</span></label>
                <input type="text" name="title" class="admin-input @error('title') is-error @enderror"
                       value="{{ old('title', $movie->title ?? '') }}" placeholder="Judul film">
                @error('title')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="admin-form-group">
                <label>Genre <span class="required">*</span></label>
                <input type="text" name="genre" class="admin-input @error('genre') is-error @enderror"
                       value="{{ old('genre', $movie->genre ?? '') }}" placeholder="Horror, Drama, dll">
                @error('genre')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="admin-form-group">
                <label>Durasi (menit) <span class="required">*</span></label>
                <input type="number" name="duration" class="admin-input @error('duration') is-error @enderror"
                       value="{{ old('duration', $movie->duration ?? '') }}" placeholder="115">
                @error('duration')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="admin-form-group">
                <label>Rating (0-10)</label>
                <input type="number" name="rating" step="0.1" min="0" max="10"
                       class="admin-input @error('rating') is-error @enderror"
                       value="{{ old('rating', $movie->rating ?? '') }}" placeholder="8.5">
                @error('rating')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="admin-form-group">
                <label>Tanggal Rilis</label>
                <input type="date" name="release_date" class="admin-input"
                       value="{{ old('release_date', isset($movie) ? $movie->release_date?->format('Y-m-d') : '') }}">
            </div>

            <div class="admin-form-group">
                <label>Status <span class="required">*</span></label>
                <select name="status" class="admin-input admin-select">
                    <option value="now_showing"  {{ old('status', $movie->status ?? '') === 'now_showing'  ? 'selected' : '' }}>Tayang</option>
                    <option value="coming_soon"  {{ old('status', $movie->status ?? '') === 'coming_soon'  ? 'selected' : '' }}>Segera Tayang</option>
                    <option value="ended"        {{ old('status', $movie->status ?? '') === 'ended'        ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="admin-form-group">
                <label>Sutradara</label>
                <input type="text" name="director" class="admin-input"
                       value="{{ old('director', $movie->director ?? '') }}" placeholder="Nama sutradara">
            </div>

            <div class="admin-form-group">
                <label>Penulis</label>
                <input type="text" name="writer" class="admin-input"
                       value="{{ old('writer', $movie->writer ?? '') }}" placeholder="Nama penulis">
            </div>

            <div class="admin-form-group">
                <label>Produksi</label>
                <input type="text" name="production" class="admin-input"
                       value="{{ old('production', $movie->production ?? '') }}" placeholder="Nama rumah produksi">
            </div>

            <div class="admin-form-group">
                <label>Pemeran</label>
                <input type="text" name="cast" class="admin-input"
                       value="{{ old('cast', $movie->cast ?? '') }}" placeholder="Nama aktor, pisah koma">
            </div>
        </div>

        <div class="admin-form-group">
            <label>Sinopsis</label>
            <textarea name="synopsis" rows="4" class="admin-input admin-textarea"
                      placeholder="Sinopsis film...">{{ old('synopsis', $movie->synopsis ?? '') }}</textarea>
        </div>

        <div class="admin-form-group">
            <label>Poster</label>
            @if(isset($movie) && $movie->poster)
                <div style="margin-bottom:10px">
                    <img src="{{ $movie->poster_url }}" alt="poster" style="height:100px;border-radius:8px">
                </div>
            @endif
            <input type="text" name="poster" class="admin-input"
                   value="{{ old('poster', $movie->poster ?? '') }}"
                   placeholder="URL poster atau nama file (misal: tiba-tiba-setan.jpg)">
            <span class="form-hint">Masukkan URL lengkap atau nama file yang ada di /public/images/posters/</span>
        </div>

        <div class="form-submit">
            <button type="submit" class="admin-btn">
                {{ isset($movie) ? 'Simpan Perubahan' : 'Tambah Film' }}
            </button>
        </div>
    </form>
</div>

@endsection