@extends('layouts.app')

@section('title', 'Dashboard Admin - Portfolio')

@section('content')
    <main class="container" style="padding-top: 40px; padding-bottom: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
            <h1>Selamat Datang, <span>{{ session('admin.username') }}</span></h1>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-secondary">Lihat CV Publik</a>
                <a href="{{ route('admin.messages') }}" class="btn btn-secondary">Semua Pesan</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="background-color: #ef4444; color: white;">Logout</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <p class="form-status success" style="display: block; margin-bottom: 20px;">{{ session('success') }}</p>
        @endif

        <section class="card" style="margin-bottom: 40px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                <h2 class="card-title">Manajemen Data Keahlian (Skill)</h2>
                <a href="{{ route('admin.skills.create') }}" class="btn btn-primary">+ Tambah Skill</a>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--border-color); color: var(--primary-blue);">
                            <th style="padding: 12px;">ID</th>
                            <th style="padding: 12px;">Nama Skill</th>
                            <th style="padding: 12px;">Tingkat (%)</th>
                            <th style="padding: 12px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($skills as $skill)
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 12px;">{{ $skill->id }}</td>
                                <td style="padding: 12px;">{{ $skill->nama_skill }}</td>
                                <td style="padding: 12px;">{{ $skill->tingkat }}%</td>
                                <td style="padding: 12px; text-align: center; white-space: nowrap;">
                                    <a href="{{ route('admin.skills.edit', $skill) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem;">Edit</a>
                                    <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem; border-color: #ef4444; color: #ef4444;" onclick="return confirm('Yakin ingin menghapus skill ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="padding: 15px; text-align: center; color: var(--text-muted);">Belum ada data skill.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <h2 class="card-title" style="margin-bottom: 20px;">Daftar Pesan Masuk</h2>
            @forelse ($messages as $message)
                <article style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                    <p style="margin-bottom: 5px;">
                        <strong>{{ $message->nama }}</strong>
                        (<a href="mailto:{{ $message->email }}" style="color: var(--primary-blue);">{{ $message->email }}</a>)
                        <span style="font-size: 0.75rem; color: var(--text-muted); margin-left: 10px;">{{ $message->tanggal }}</span>
                    </p>
                    <p class="card-text" style="white-space: pre-line;">{{ $message->pesan }}</p>
                </article>
            @empty
                <p class="card-text">Belum ada pesan yang masuk.</p>
            @endforelse
        </section>
    </main>
@endsection
