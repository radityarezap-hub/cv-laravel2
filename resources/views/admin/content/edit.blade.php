@extends('layouts.app')

@section('title', 'Edit Isi Dashboard User')

@section('content')
    <main class="container" style="padding-top: 40px; padding-bottom: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap; margin-bottom: 24px;">
            <h1>Edit Isi Dashboard User</h1>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard Admin</a>
                <a href="{{ route('role.select') }}" class="btn btn-secondary">Pilih Peran</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">Logout</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <p class="form-status success" style="display: block; margin-bottom: 20px;">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="card" role="alert" style="margin-bottom: 20px; color: #ef4444;">
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        <form action="{{ route('admin.content.update') }}" method="POST" class="contact-form">
            @csrf
            @method('PUT')

            <section class="card">
                <h2 class="card-title" style="margin-bottom: 20px;">Profil dan Kontak</h2>
                <div class="grid-container grid-2">
                    <div class="form-group">
                        <label for="profile-name">Nama</label>
                        <input id="profile-name" class="form-input" name="profile[name]" value="{{ old('profile.name', $profile['name']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="profile-headline">Headline</label>
                        <input id="profile-headline" class="form-input" name="profile[headline]" value="{{ old('profile.headline', $profile['headline']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="profile-status">Status</label>
                        <input id="profile-status" class="form-input" name="profile[status]" value="{{ old('profile.status', $profile['status']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="profile-email">Email</label>
                        <input id="profile-email" type="email" class="form-input" name="profile[email]" value="{{ old('profile.email', $profile['email']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="profile-phone">Telepon</label>
                        <input id="profile-phone" class="form-input" name="profile[phone]" value="{{ old('profile.phone', $profile['phone']) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="profile-location">Lokasi</label>
                        <input id="profile-location" class="form-input" name="profile[location]" value="{{ old('profile.location', $profile['location']) }}" required>
                    </div>
                </div>
                <div class="form-group" style="margin-top: 16px;">
                    <label for="profile-description">Deskripsi</label>
                    <textarea id="profile-description" class="form-input" name="profile[description]" rows="5" required>{{ old('profile.description', $profile['description']) }}</textarea>
                </div>
            </section>

            <section class="card">
                <h2 class="card-title" style="margin-bottom: 20px;">Pendidikan</h2>
                @foreach ($education as $index => $item)
                    <fieldset class="card" style="margin-bottom: 16px;">
                        <legend class="card-subtitle">Pendidikan {{ $index + 1 }}</legend>
                        <div class="grid-container grid-2">
                            <div class="form-group">
                                <label>Tahun</label>
                                <input class="form-input" name="education[{{ $index }}][tahun]" value="{{ old("education.{$index}.tahun", $item['tahun']) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Institusi</label>
                                <input class="form-input" name="education[{{ $index }}][institusi]" value="{{ old("education.{$index}.institusi", $item['institusi']) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Jurusan</label>
                                <input class="form-input" name="education[{{ $index }}][jurusan]" value="{{ old("education.{$index}.jurusan", $item['jurusan']) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi</label>
                                <textarea class="form-input" name="education[{{ $index }}][deskripsi]" rows="3" required>{{ old("education.{$index}.deskripsi", $item['deskripsi']) }}</textarea>
                            </div>
                        </div>
                    </fieldset>
                @endforeach
            </section>

            <section class="card">
                <h2 class="card-title" style="margin-bottom: 20px;">Pengalaman</h2>
                @foreach ($experience as $index => $item)
                    <fieldset class="card" style="margin-bottom: 16px;">
                        <legend class="card-subtitle">Pengalaman {{ $index + 1 }}</legend>
                        <div class="grid-container grid-2">
                            <div class="form-group">
                                <label>Tahun</label>
                                <input class="form-input" name="experience[{{ $index }}][tahun]" value="{{ old("experience.{$index}.tahun", $item['tahun']) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Posisi</label>
                                <input class="form-input" name="experience[{{ $index }}][posisi]" value="{{ old("experience.{$index}.posisi", $item['posisi']) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Organisasi</label>
                                <input class="form-input" name="experience[{{ $index }}][organisasi]" value="{{ old("experience.{$index}.organisasi", $item['organisasi']) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi</label>
                                <textarea class="form-input" name="experience[{{ $index }}][deskripsi]" rows="3" required>{{ old("experience.{$index}.deskripsi", $item['deskripsi']) }}</textarea>
                            </div>
                        </div>
                    </fieldset>
                @endforeach
            </section>

            <section class="card">
                <h2 class="card-title" style="margin-bottom: 20px;">Proyek</h2>
                @foreach ($projects as $index => $item)
                    <fieldset class="card" style="margin-bottom: 16px;">
                        <legend class="card-subtitle">Proyek {{ $index + 1 }}</legend>
                        <div class="grid-container grid-2">
                            <div class="form-group">
                                <label>Judul</label>
                                <input class="form-input" name="projects[{{ $index }}][judul]" value="{{ old("projects.{$index}.judul", $item['judul']) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Kategori</label>
                                <input class="form-input" name="projects[{{ $index }}][kategori]" value="{{ old("projects.{$index}.kategori", $item['kategori']) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Tahun</label>
                                <input type="number" min="1900" max="2100" class="form-input" name="projects[{{ $index }}][tahun]" value="{{ old("projects.{$index}.tahun", $item['tahun']) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi</label>
                                <textarea class="form-input" name="projects[{{ $index }}][deskripsi]" rows="3" required>{{ old("projects.{$index}.deskripsi", $item['deskripsi']) }}</textarea>
                            </div>
                        </div>
                    </fieldset>
                @endforeach
            </section>

            <button type="submit" class="btn btn-primary btn-block">Simpan Perubahan</button>
        </form>
    </main>
@endsection
