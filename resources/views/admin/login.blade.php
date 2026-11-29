@extends('layouts.app')

@section('title', 'Login Admin - Raditya Reza Pratama')

@section('content')
    <main style="display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px;">
        <div class="card" style="width: 100%; max-width: 400px; padding: 35px;">
            <h1 class="card-title" style="text-align: center; margin-bottom: 20px;">Admin Login</h1>
            @if ($errors->any())
                <p style="color: #ef4444; font-size: 0.85rem; text-align: center; margin-bottom: 15px;">{{ $errors->first() }}</p>
            @endif
            <form action="{{ route('admin.authenticate') }}" method="POST" class="contact-form">
                @csrf
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" class="form-input" autocomplete="username" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" class="form-input" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </main>
@endsection
