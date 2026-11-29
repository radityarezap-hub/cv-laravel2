@extends('layouts.app')

@section('content')
    <header class="navbar">
        <div class="logo"><span>RADITYA</span>.CV</div>
        <nav id="mainNav">
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#education">Education</a></li>
                <li><a href="#experience">Experience</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
        <div class="nav-actions">
            <button type="button" id="themeToggle" class="theme-toggle">☀️ Light Mode</button>
            <button type="button" id="hamburger" class="hamburger" aria-label="Buka menu" aria-expanded="false">☰</button>
        </div>
    </header>

    <main class="container">
        <section id="about" class="hero-section">
            <div class="hero-content">
                <form action="{{ route('home') }}#about" method="GET" style="margin-bottom: 20px;">
                    <label for="inputNama" style="font-size: 0.85rem; color: var(--text-muted);">Uji GET Nama:</label>
                    <input type="text" id="inputNama" name="nama" placeholder="Masukkan nama..." value="{{ $name }}" class="form-input" style="display:inline-block; width:auto; padding: 6px 12px;">
                    <button type="submit" class="btn btn-secondary" style="padding: 6px 14px; font-size: 0.8rem;">Uji GET</button>
                </form>

                <h1 class="hero-title">Halo, saya {{ $name }}</h1>
                <h2 class="hero-headline">Illustrator &amp; Graphic Designer</h2>
                <p class="hero-summary">A Multimedia Engineering Technology student at Politeknik Elektronika Negeri Surabaya (PENS) with a focus on visual identity and creative communication. Driven by strong creative thinking and problem solving skills, I create unique illustration and graphic design works embedded with compelling storytelling. I am committed to delivering innovative and impactful visual solutions that resonate with the modern multimedia industry.</p>
                <div class="status-badge" style="margin-bottom: 25px;">
                    <span>Status: </span><strong style="color: var(--primary-blue);">Mahasiswa Aktif</strong>
                </div>
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary">Contact Me</a>
                    <a href="#projects" class="btn btn-secondary">View Projects</a>
                </div>
            </div>
            <div class="hero-avatar-wrapper">
                <div class="avatar-card">
                    <img src="{{ asset('assets/profil.jpg') }}" alt="Profile Picture of Raditya Reza Pratama" class="avatar-img">
                </div>
            </div>
        </section>

        <section id="education" class="section">
            <h2 class="section-title">Educational <span>Background</span></h2>
            <div class="grid-container grid-2">
                @foreach ($education as $edu)
                    <article class="card accordion-card">
                        <button type="button" class="accordion-trigger" aria-expanded="false">
                            <div>
                                <span class="year-badge">{{ $edu['tahun'] }}</span>
                                <h3 class="card-title">{{ $edu['institusi'] }}</h3>
                            </div>
                            <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-details">
                            <p class="card-subtitle">{{ $edu['jurusan'] }}</p>
                            <p class="card-text">{{ $edu['deskripsi'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="experience" class="section">
            <h2 class="section-title">Experience &amp; <span>Organizations</span></h2>
            <div class="grid-container grid-2">
                @foreach ($experience as $exp)
                    <article class="card accordion-card">
                        <button type="button" class="accordion-trigger" aria-expanded="false">
                            <div>
                                <span class="year-badge">{{ $exp['tahun'] }}</span>
                                <h3 class="card-title">{{ $exp['posisi'] }}</h3>
                            </div>
                            <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-details">
                            <p class="card-subtitle">{{ $exp['organisasi'] }}</p>
                            <p class="card-text">{{ $exp['deskripsi'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="skills" class="section">
            <h2 class="section-title">Visual <span>Skills</span></h2>
            <div class="skills-wrapper">
                @forelse ($skills as $skill)
                    <div class="skill-item">
                        <div class="skill-info">
                            <span class="skill-name">{{ $skill->nama_skill }}</span>
                            <span class="skill-percentage">{{ $skill->tingkat }}%</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: {{ $skill->tingkat }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="card-text" style="text-align: center;">Belum ada data skill.</p>
                @endforelse
            </div>
        </section>

        <section id="projects" class="section">
            <h2 class="section-title">Featured <span>Projects</span></h2>
            <form action="{{ route('home') }}#projects" method="GET" class="project-filter-form" style="margin-bottom: 35px; display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; align-items: center;">
                <input type="text" name="search" placeholder="Cari judul project..." value="{{ $search }}" class="form-input" style="max-width: 260px;">
                <select name="kategori" class="form-input" style="max-width: 220px;">
                    <option value="">-- Semua Kategori --</option>
                    @foreach ($categories as $projectCategory)
                        <option value="{{ $projectCategory }}" @selected($category === $projectCategory)>{{ $projectCategory }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary" style="padding: 12px 20px;">Filter &amp; Cari</button>
                @if ($category !== '' || $search !== '')
                    <a href="{{ route('home') }}#projects" class="btn btn-secondary" style="padding: 12px 20px;">Reset</a>
                @endif
            </form>

            @if ($projects !== [])
                <div class="grid-container grid-2">
                    @foreach ($projects as $project)
                        <article class="card">
                            <span class="year-badge">{{ $project['tahun'] }} | {{ $project['kategori'] }}</span>
                            <h3 class="card-title">{{ $project['judul'] }}</h3>
                            <p class="card-text" style="margin-top: 10px;">{{ $project['deskripsi'] }}</p>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="card" style="text-align: center; padding: 40px; border-color: rgba(239, 68, 68, 0.4);">
                    <p class="card-text" style="font-size: 1rem; color: #ef4444;">
                        ⚠️ Project tidak ditemukan untuk pencarian "<strong>{{ $search }}</strong>"
                        @if ($category !== '')
                            dengan kategori <strong>{{ $category }}</strong>
                        @endif.
                    </p>
                    <a href="{{ route('home') }}#projects" class="btn btn-secondary" style="margin-top: 16px;">Tampilkan Semua Project</a>
                </div>
            @endif
        </section>

        <section id="contact" class="section">
            <h2 class="section-title">Contact <span>Me</span></h2>
            <div class="grid-container grid-2">
                <div class="contact-card">
                    <div class="contact-item">
                        <div class="contact-icon">✉</div>
                        <div>
                            <h4>Email</h4>
                            <a href="mailto:radityarezap@gmail.com">radityarezap@gmail.com</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📱</div>
                        <div>
                            <h4>Phone / WhatsApp</h4>
                            <a href="tel:+6285712345678">(+62) 857 1234 5678</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div>
                            <h4>Location</h4>
                            <p>Surabaya / Mojokerto, Indonesia</p>
                        </div>
                    </div>
                </div>

                <form id="formKontak" class="contact-form" action="{{ route('contact.send') }}#contact" method="POST">
                    @csrf
                    @if (session('success'))
                        <p class="form-status success" style="display: block; margin-bottom: 15px;">{{ session('success') }}</p>
                    @endif
                    <div class="form-group">
                        <input type="text" id="nama" name="nama" placeholder="Your Name" value="{{ old('nama') }}" class="form-input @error('nama') input-error @enderror" required>
                        @error('nama')<small class="error-message">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <input type="email" id="email" name="email" placeholder="Your Email" value="{{ old('email') }}" class="form-input @error('email') input-error @enderror" required>
                        @error('email')<small class="error-message">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <input type="text" id="subjek" name="subjek" placeholder="Subject" value="{{ old('subjek') }}" class="form-input @error('subjek') input-error @enderror" required>
                        @error('subjek')<small class="error-message">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <textarea id="pesan" name="pesan" rows="4" placeholder="Your Message..." class="form-input @error('pesan') input-error @enderror" required>{{ old('pesan') }}</textarea>
                        @error('pesan')<small class="error-message">{{ $message }}</small>@enderror
                    </div>
                    <button type="submit" name="kirim" class="btn btn-primary btn-block">Send Message</button>
                </form>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p><strong>Raditya Reza Pratama</strong>. All rights reserved.</p>
    </footer>
@endsection

@push('scripts')
    <script src="{{ asset('script.js') }}"></script>
@endpush
