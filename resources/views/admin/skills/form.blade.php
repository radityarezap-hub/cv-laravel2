@extends('layouts.app')

@section('title', $skill ? 'Edit Skill - Admin' : 'Tambah Skill - Admin')

@section('content')
    <main style="display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px;">
        <section class="card" style="width: 100%; max-width: 450px; padding: 30px;">
            <div style="display: flex; justify-content: space-between; gap: 10px; margin-bottom: 20px;">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
                <a href="{{ route('role.select') }}" class="btn btn-secondary">Pilih Peran</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">Logout</button>
                </form>
            </div>
            <h1 class="card-title" style="margin-bottom: 20px;">{{ $skill ? 'Edit Skill' : 'Tambah Skill Baru' }}</h1>
            <form action="{{ $skill ? route('admin.skills.update', $skill) : route('admin.skills.store') }}" method="POST" class="contact-form">
                @csrf
                @if ($skill)
                    @method('PUT')
                @endif
                <div class="form-group">
                    <label for="nama_skill" style="font-size: 0.85rem; color: var(--text-muted);">Nama Skill</label>
                    <input id="nama_skill" type="text" name="nama_skill" value="{{ old('nama_skill', $skill->nama_skill ?? '') }}" placeholder="Contoh: Blender 3D" class="form-input @error('nama_skill') input-error @enderror" required>
                    @error('nama_skill')<small class="error-message">{{ $message }}</small>@enderror
                </div>
                <div class="form-group">
                    <label for="tingkat" style="font-size: 0.85rem; color: var(--text-muted);">Tingkat Persentase (%)</label>
                    <input id="tingkat" type="number" name="tingkat" value="{{ old('tingkat', $skill->tingkat ?? '') }}" placeholder="0 - 100" min="0" max="100" class="form-input @error('tingkat') input-error @enderror" required>
                    @error('tingkat')<small class="error-message">{{ $message }}</small>@enderror
                </div>
                <button type="submit" class="btn btn-primary btn-block">{{ $skill ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-block" style="text-align: center; margin-top: 10px;">Batal</a>
            </form>
        </section>
    </main>
@endsection
