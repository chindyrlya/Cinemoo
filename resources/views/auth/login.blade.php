@extends('layouts.app')

@section('title', 'Masuk — CineMoo')

@section('content')

<div class="auth-page">
    <div class="auth-card">

        {{-- Logo --}}
        <div class="auth-logo">CineMoo</div>
        <p class="auth-tagline">Selamat datang kembali!</p>

        {{-- Tab Switch --}}
        <div class="auth-tabs">
            <a href="{{ route('login') }}" class="auth-tab auth-tab--active">Masuk</a>
            <a href="{{ route('register') }}" class="auth-tab">Daftar</a>
        </div>

        {{-- Error global --}}
        @if ($errors->any())
            <div class="auth-alert">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form Login --}}
        <form action="{{ route('login') }}" method="POST" class="auth-form">
            @csrf

            <div class="auth-form-group">
                <label for="email" class="auth-label">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="auth-input @error('email') is-error @enderror"
                    placeholder="contoh@email.com"
                    value="{{ old('email') }}"
                    autofocus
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
                        placeholder="Masukkan password"
                    >
                    <button type="button" class="auth-eye" onclick="togglePassword('password', this)">👁</button>
                </div>
            </div>

            <div class="auth-remember">
                <label class="auth-checkbox-label">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="auth-btn">Masuk</button>
        </form>

        <p class="auth-switch">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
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