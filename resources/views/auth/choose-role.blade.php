@extends('layouts.app')

@section('title', 'Pilih Peran')

@section('content')
    <main style="display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px;">
        <section class="card" style="width: 100%; max-width: 500px; padding: 35px;">
            <h1 class="card-title" style="text-align: center; margin-bottom: 8px;">Pilih Peran</h1>
            <p class="card-text" style="text-align: center; margin-bottom: 24px;">Login sebagai {{ $account->email }}.</p>

            @if ($errors->any())
                <p role="alert" style="color: #ef4444; text-align: center; margin-bottom: 15px;">{{ $errors->first() }}</p>
            @endif

            <div class="contact-form">
                <form action="{{ route('role.choose') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="user">
                    <button type="submit" class="btn btn-primary btn-block">User</button>
                </form>

                <form action="{{ route('role.choose') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="admin">
                    <button type="submit" class="btn btn-secondary btn-block">Admin</button>
                </form>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-block">Logout</button>
                </form>
            </div>
        </section>
    </main>
@endsection
