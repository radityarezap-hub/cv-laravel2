@extends('layouts.app')

@section('title', 'Daftar - Raditya Reza Pratama')

@section('content')
    <main style="display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px;">
        <div class="card" style="width: 100%; max-width: 400px; padding: 35px;">
            <h1 class="card-title" style="text-align: center; margin-bottom: 20px;">Daftar</h1>
            @if ($errors->any())
                <p role="alert" style="color: #ef4444; font-size: 0.85rem; text-align: center; margin-bottom: 15px;">{{ $errors->first() }}</p>
            @endif
            <form action="{{ route('register.submit') }}" method="POST" class="contact-form">
                @csrf
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input id="name" type="text" name="name" placeholder="Nama lengkap" value="{{ old('name') }}" class="form-input" autocomplete="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" placeholder="nama@gmail.com" value="{{ old('email') }}" class="form-input" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" class="form-input" autocomplete="new-password" required>
                    <button type="button" class="btn btn-secondary" data-password-toggle="password" aria-pressed="false">Lihat password</button>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" class="form-input" autocomplete="new-password" required>
                    <button type="button" class="btn btn-secondary" data-password-toggle="password_confirmation" aria-pressed="false">Lihat password</button>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Daftar</button>
            </form>
            <p class="card-text" style="text-align: center; margin-top: 18px;">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </main>
@endsection
