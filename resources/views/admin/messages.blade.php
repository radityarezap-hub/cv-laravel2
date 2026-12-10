@extends('layouts.app')

@section('title', 'Daftar Pesan Masuk - Admin')

@section('content')
    <main class="container" style="padding-top: 40px; padding-bottom: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 15px; flex-wrap: wrap;">
            <h1>Daftar Pesan Masuk (Terproteksi)</h1>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
                <a href="{{ route('role.select') }}" class="btn btn-secondary">Pilih Peran</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">Logout</button>
                </form>
            </div>
        </div>
        <section class="card">
            @forelse ($messages as $message)
                <article style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                    <p style="margin-bottom: 10px;">
                        <strong>{{ $message->nama }}</strong>
                        (<a href="mailto:{{ $message->email }}">{{ $message->email }}</a>)
                        - <small>{{ $message->tanggal }}</small>
                    </p>
                    <p style="white-space: pre-line;">{{ $message->pesan }}</p>
                </article>
            @empty
                <p>Belum ada pesan masuk.</p>
            @endforelse
        </section>
    </main>
@endsection
