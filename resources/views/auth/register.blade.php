@extends('layouts.app')

@section('title', 'Daftar — CineMoo')

@section('content')

<div class="auth-page">
    <div class="auth-card">

        {{-- Logo --}}
        <div class="auth-logo">CineMoo</div>
        <p class="auth-tagline">Buat akun baru kamu!</p>

        {{-- Tab Switch --}}
        <div class="auth-tabs">
            <a href="{{ route('login') }}" class="auth-tab">Masuk</a>
            <a href="{{ route('register') }}" class="auth-tab auth-tab--active">Daftar</a>
        </div>

        {{-- Error global --}}
        @if ($errors->any())
            <div class="auth-alert">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form Register --}}
        <form action="{{ route('register') }}" method="POST" class="auth-form">
            @csrf

            <div class="auth-form-group">
                <label for="name" class="auth-label">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="auth-input @error('name') is-error @enderror"
                    placeholder="Nama kamu"
                    value="{{ old('name') }}"
                    autofocus
                >
            </div>

            <div class="auth-form-group">
                <label for="email" class="auth-label">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="auth-input @error('email') is-error @enderror"
                    placeholder="contoh@email.com"
                    value="{{ old('email') }}"
                >
            </div>

            <div class="auth-form-group">
                <label for="password" class="auth-label">Password</label>
                <div class="auth-input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="auth-input @error('password') is-error @enderror"
                        placeholder="Minimal 8 karakter"
                    >
                    <button type="button" class="auth-eye" onclick="togglePassword('password', this)">👁</button>
                </div>
            </div>

            <div class="auth-form-group">
                <label for="password_confirmation" class="auth-label">Konfirmasi Password</label>
                <div class="auth-input-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="auth-input"
                        placeholder="Ulangi password"
                    >
                    <button type="button" class="auth-eye" onclick="togglePassword('password_confirmation', this)">👁</button>
                </div>
            </div>

            <button type="submit" class="auth-btn">Buat Akun</button>
        </form>

        <p class="auth-switch">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk sekarang</a>
        </p>

    </div>
</div>

@endsection

@section('scripts')
<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.textContent = isHidden ? '🙈' : '👁';
}
</script>
@endsection