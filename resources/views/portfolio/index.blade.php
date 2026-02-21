@extends('layouts.app')

@section('content')

<!-- HERO / PROFILE SECTION -->
<section class="hero" id="profile">
    <div class="container">
        <div class="hero-content">
            
            <div class="hero-text fade-up">
                <h1 class="hero-title">I'm <span class="cursive" style="color: var(--accent);">Nik Intan Elyana</span></h1>
                <p class="hero-desc">
                    Mahasiswa Informatika semester 4 dengan minat pada pengembangan perangkat lunak dan Internet of Things (IoT). 
                    Berpengalaman mengerjakan proyek berbasis IoT serta pengembangan aplikasi dengan pendekatan analisis dan pengujian sistem. 
                    Aktif mengembangkan solusi digital yang fungsional dan aplikatif. Memiliki kemampuan problem solving dan kemauan belajar yang tinggi.
                </p>
                <div style="display: flex; gap: 15px;">
                    <a href="#projects" class="btn">View Projects</a>
                    <a href="#contact" class="btn btn-outline">Contact Me</a>
                </div>
            </div>

            <div class="profile-img-wrapper fade-up delay-1">
                <div class="profile-img">
                    <img src="{{ asset('images/foto.jpg') }}" alt="Nik Intan Elyana">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- PROJECTS SECTION -->
<section class="section" id="projects">
    <div class="container">
        <h2 class="section-title fade-up">Featured <span class="cursive">Projects</span></h2>
        
        @if($projects->count() > 0)
            <div class="project-grid">
                @foreach($projects as $index => $project)
                    <div class="project-card fade-up delay-{{ ($index % 3) + 1 }}">
                        <h3 class="project-title">{{ $project->title }}</h3>
                        <p class="project-desc">{{ $project->description }}</p>
                        
                        <div class="tech-stack">
                            @foreach(explode(',', $project->tech_stack) as $tech)
                                <span class="tech-tag">{{ trim($tech) }}</span>
                            @endforeach
                        </div>

                        <div class="project-links">
                            @if($project->live_url)
                                <a href="{{ $project->live_url }}" target="_blank" class="link-icon">👁️ Live Demo</a>
                            @endif
                            @if($project->github_url)
                                <a href="{{ $project->github_url }}" target="_blank" class="link-icon">📂 Repository</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="fade-up" style="text-align: center; color: var(--text-secondary); padding: 4rem 0; background: var(--bg-card); border-radius: var(--radius); box-shadow: var(--shadow);">
                <p style="font-size: 1.2rem;">Belum ada project yang ditambahkan.</p>
            </div>
        @endif
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="section" id="contact">
    <div class="container">
        <div class="contact-wrapper fade-up">
            <div class="contact-content">
                <h2 class="section-title" style="margin-bottom: 1.5rem;">Let's <span class="cursive">Connect</span></h2>
                <p class="contact-text">
                    Tertarik untuk berkolaborasi, mendiskusikan project baru, atau sekadar menyapa? 
                    Jangan ragu untuk menghubungi saya melalui tautan di bawah ini.
                </p>
                
                <div class="social-links" style="flex-wrap: wrap; gap: 1.5rem 2.5rem; justify-content: center;">
                    <a href="mailto:intanelyana28@gmail.com" class="social-link"><i class="fas fa-envelope"></i> intanelyana28@gmail.com</a>
                    <a href="https://github.com/intanel" target="_blank" class="social-link"><i class="fab fa-github"></i> github.com/intanel</a>
                    <a href="https://www.linkedin.com/in/nik-intan-elyana" target="_blank" class="social-link"><i class="fab fa-linkedin"></i> linkedin.com/in/nik-intan-elyana</a>
                </div>
                
                <div style="margin-top: 4rem; font-size: 0.85rem; color: var(--text-secondary); letter-spacing: 1px;">
                    &copy; {{ date('Y') }} INTAN PORTFOLIO / CRAFTED WITH LARAVEL
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
