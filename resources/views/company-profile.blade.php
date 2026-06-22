@extends('layouts.app')

@section('title', 'CreatioX IT Indonesia')@push('style')
<link rel="stylesheet" href="{{ asset('css/company-profile/company-profile.css') }}?v={{ filemtime(public_path('css/company-profile/company-profile.css')) }}">
@endpush

@section('main')
<main class="company-profile-page">
    <section id="home" class="cp-section cp-home">
        <div class="cp-home__layer cp-home__layer--gradient" aria-hidden="true"></div>
        <div class="cp-home__layer cp-home__layer--radial" aria-hidden="true"></div>
        <div class="cp-home__layer cp-home__layer--glow" aria-hidden="true"></div>

        <div class="cp-container cp-home__container">
            <div class="cp-home__content">
                <p class="cp-badge">Konsultan IT</p>

                <h1 class="cp-home__title">
                    Visi Anda, Keahlian <span class="cp-home__title-highlight">Kami</span>
                    <span class="cp-home__title-line">
                        <span class="cp-home__title-underline">Mari Bangun Bersama</span>
                    </span>
                </h1>

                <p class="cp-home__subtitle">
                    Wujudkan ide Anda menjadi produk digital yang siap pakai. Dari strategi hingga pengembangan, kami
                    hadir untuk memastikan peluncuran Anda berjalan mulus dan berdampak.
                </p>

                <div class="cp-home__actions">
                    <a href="#kontak" class="cp-btn cp-btn--primary">
                        Hubungi Kami
                        <svg xmlns="http://www.w3.org/2000/svg" class="cp-btn__icon" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10.293 15.707a1 1 0 010-1.414L13.586 11H4a1 1 0 110-2h9.586l-3.293-3.293a1 1 0 011.414-1.414l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#layanan" class="cp-btn cp-btn--secondary">
                        Pelajari lebih lanjut
                    </a>
                </div>
                <div class="cp-stack-container" aria-label="Teknologi utama yang kami gunakan">
                    {{-- <div class="cp-stack-header">
                        <p class="cp-stack-eyebrow">Tech Arsenal</p>
                        <p class="cp-stack-desc">Stack modern untuk produk yang cepat, aman, dan siap scale.</p>
                    </div> --}}
                    <div class="cp-stack-marquee">
                        <div class="cp-stack-track">
                            <div class="cp-stack-group">
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="fab fa-laravel"></i>
                                    </div>
                                    <span class="cp-tech-item">Laravel</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="fab fa-react"></i>
                                    </div>
                                    <span class="cp-tech-item">React</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="fab fa-vuejs"></i>
                                    </div>
                                    <span class="cp-tech-item">Vue</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="cib-next-js"></i>
                                    </div>
                                    <span class="cp-tech-item">Next.js</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="cib-python"></i>
                                    </div>
                                    <span class="cp-tech-item">Python</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="cib-django"></i>
                                    </div>
                                    <span class="cp-tech-item">Django</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="cib-flutter"></i>
                                    </div>
                                    <span class="cp-tech-item">Flutter</span>
                                </div>
                            </div>
                            <div class="cp-stack-group" aria-hidden="true">
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="fab fa-laravel"></i>
                                    </div>
                                    <span class="cp-tech-item">Laravel</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="fab fa-react"></i>
                                    </div>
                                    <span class="cp-tech-item">React</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="fab fa-vuejs"></i>
                                    </div>
                                    <span class="cp-tech-item">Vue</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="cib-next-js"></i>
                                    </div>
                                    <span class="cp-tech-item">Next.js</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="cib-python"></i>
                                    </div>
                                    <span class="cp-tech-item">Python</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="cib-django"></i>
                                    </div>
                                    <span class="cp-tech-item">Django</span>
                                </div>
                                <div class="cp-tech-list">
                                    <div class="cp-tech-icon">
                                        <i class="cib-flutter"></i>
                                    </div>
                                    <span class="cp-tech-item">Flutter</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang-kami" class="cp-section cp-about">
        <div class="cp-container">
            <div class="cp-about-container">
                <div class="cp-about-header">
                    <h2 class="cp-section__title">Tentang Kami</h2>
                    <p class="cp-section__desc">
                        Kami membantu bisnis membangun produk digital yang stabil, aman, dan siap berkembang.
                        Pendekatan kami sederhana: pahami kebutuhan, bangun solusi yang tepat, lalu jaga kualitasnya
                        secara konsisten.
                    </p>
                </div>

                <div class="cp-grid cp-about__grid">
                    <article class="cp-card cp-about__card">
                        <div class="cp-card__heading">
                            <span class="cp-icon-pill cp-event-icon cp-event-icon--company">
                                <svg xmlns="http://www.w3.org/2000/svg" class="cp-icon-pill__icon" viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path
                                        d="M12 2a10 10 0 100 20 10 10 0 000-20zm3.7 6.3l-1.55 5.42a1 1 0 01-.68.68L8.05 15.95a.75.75 0 01-.92-.92l1.55-5.42a1 1 0 01.68-.68l5.42-1.55a.75.75 0 01.92.92z" />
                                    <path d="M11.88 10.12l-1.35.39-.39 1.35 1.35-.39.39-1.35z" />
                                </svg>
                            </span>
                            <h3 class="cp-card__title">Visi</h3>
                        </div>
                        <p class="cp-card__text">
                            Menjadi partner teknologi terpercaya bagi bisnis yang ingin tumbuh melalui produk digital.
                        </p>
                    </article>

                    <article class="cp-card cp-about__card">
                        <div class="cp-card__heading">
                            <span class="cp-icon-pill cp-event-icon cp-event-icon--landing">
                                <svg xmlns="http://www.w3.org/2000/svg" class="cp-icon-pill__icon" viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path
                                        d="M6 3a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V8.83a2 2 0 00-.59-1.42l-3.82-3.82A2 2 0 0014.17 3H6zm7 2.5V9a1 1 0 001 1h3.5v9H6V5h7v.5zm3.09 9.21a1 1 0 00-1.42-1.42L11 16.96l-1.67-1.67a1 1 0 00-1.42 1.42l2.38 2.38a1 1 0 001.42 0l4.38-4.38z" />
                                </svg>
                            </span>
                            <h3 class="cp-card__title">Misi</h3>
                        </div>
                        <ul class="cp-feature-list">
                            <li class="cp-feature-list__item"><span class="cp-dot"></span> Mengubah kebutuhan bisnis menjadi solusi yang relevan.</li>
                            <li class="cp-feature-list__item"><span class="cp-dot"></span> Menjaga kualitas dengan proses engineering yang disiplin.</li>
                            <li class="cp-feature-list__item"><span class="cp-dot"></span> Menjalankan kolaborasi yang terbuka dan terukur.</li>
                        </ul>
                    </article>

                    <article class="cp-card cp-about__card">
                        <div class="cp-card__heading">
                            <span class="cp-icon-pill cp-event-icon cp-event-icon--portfolio">
                                <svg xmlns="http://www.w3.org/2000/svg" class="cp-icon-pill__icon" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path
                                        d="M4 5a2 2 0 012-2h3a1 1 0 010 2H6v3h3a1 1 0 010 2H6v3h3a1 1 0 110 2H6a2 2 0 01-2-2V5zm11 1a1 1 0 011.414 0l2 2a1 1 0 010 1.414l-2 2a1 1 0 11-1.414-1.414L15.586 10H11a1 1 0 110-2h4.586l-1.587-1.586A1 1 0 0115 6zm0 8a1 1 0 011.414 0l2 2a1 1 0 010 1.414l-2 2a1 1 0 11-1.414-1.414L15.586 18H11a1 1 0 110-2h4.586l-1.587-1.586A1 1 0 0115 14z" />
                                </svg>
                            </span>
                            <h3 class="cp-card__title">Cara Kerja</h3>
                        </div>
                        <ul class="cp-feature-list">
                            <li class="cp-feature-list__item"><span class="cp-dot"></span> Discovery kebutuhan dan prioritas bisnis.</li>
                            <li class="cp-feature-list__item"><span class="cp-dot"></span> Desain solusi, implementasi, dan pengujian.</li>
                            <li class="cp-feature-list__item"><span class="cp-dot"></span> Rilis terkontrol dan perbaikan berkelanjutan.</li>
                        </ul>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section id="why" class="cp-section cp-why">
        <div class="cp-container">
            <div class="cp-section__header">
                <h2 class="cp-section__title">Mengapa Kami Pilihan Tepat untuk Startup Anda</h2>
                <p class="cp-section__desc">
                    Kami bukan sekadar konsultan, kami adalah partner yang bekerja bersama Anda dari ide hingga produk
                    siap pakai. Semua langkah dikawal agar hasilnya maksimal.
                </p>
            </div>

            <div class="cp-grid cp-grid--three cp-why__grid">
                <article class="cp-card cp-why__card">
                    <h3 class="cp-card__title">End-to-End Partnership</h3>
                    <p class="cp-card__text">
                        Kami bekerja sebagai bagian inti dari tim Anda sendiri, dengan kolaborasi yang berkelanjutan
                        mulai dari tahap perencanaan hingga peluncuran.
                    </p>
                </article>

                <article class="cp-card cp-why__card">
                    <h3 class="cp-card__title">Keahlian Desain Unggul</h3>
                    <p class="cp-card__text">
                        Fokus kami pada UI/UX memastikan produk Anda intuitif, rapi, dan menyenangkan untuk digunakan.
                    </p>
                </article>

                <article class="cp-card cp-why__card">
                    <h3 class="cp-card__title">Pengembangan yang Cerdas dan Skalabel</h3>
                    <p class="cp-card__text">
                        Dibangun dengan mempertimbangkan performa dan kemudahan pemeliharaan, sehingga produk Anda dapat
                        berkembang tanpa batas.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section id="layanan" class="cp-section cp-services">
        <div class="cp-container">
            <div class="cp-section__header">
                <h2 class="cp-section__title">Layanan / Jasa</h2>
                <p class="cp-section__desc">
                    Kami menawarkan layanan development end-to-end yang mencakup desain, implementasi, hingga deployment
                    dan support.
                </p>
            </div>

            <div class="cp-services__grid">
                <article class="cp-card cp-services__card">
                    <h3 class="cp-card__title">Pengembangan Web App</h3>
                    <p class="cp-card__text">
                        Laravel, React, Vue, Next.js, Nuxt - dari MVP sampai sistem enterprise.
                    </p>
                </article>
                <article class="cp-card cp-services__card">
                    <h3 class="cp-card__title">Mobile App</h3>
                    <p class="cp-card__text">
                        React Native dan Flutter untuk aplikasi iOS dan Android yang responsif.
                    </p>
                </article>
                <article class="cp-card cp-services__card">
                    <h3 class="cp-card__title">Sistem Enterprise / ERP</h3>
                    <p class="cp-card__text">
                        Otomatisasi workflow bisnis, dashboard KPI, dan integrasi backend.
                    </p>
                </article>
                <article class="cp-card cp-services__card">
                    <h3 class="cp-card__title">UI/UX Design</h3>
                    <p class="cp-card__text">
                        Dari wireframe ke prototype hingga desain pixel-perfect yang mudah dipakai.
                    </p>
                </article>
                <article class="cp-card cp-services__card">
                    <h3 class="cp-card__title">Integrasi Sistem &amp; API</h3>
                    <p class="cp-card__text">
                        Integrasi payment gateway, CRM, ERP, serta otomatisasi melalui API.
                    </p>
                </article>
                <article class="cp-card cp-services__card">
                    <h3 class="cp-card__title">Maintenance &amp; Support</h3>
                    <p class="cp-card__text">
                        Perbaikan bug, update fitur, monitoring, dan paket support lanjutan.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section id="event" class="cp-section cp-event cp-testimonials">
        <div class="cp-container">
            <div class="cp-testimonials__header">
                <div class="cp-section__header">
                    <h2 class="cp-section__title">Testimoni</h2>
                    <p class="cp-section__desc">
                        Cerita dan penilaian dari mereka yang sudah bekerja bersama kami.
                    </p>
                </div>

                <button type="button" class="cp-btn cp-btn--primary" id="review-modal-open">
                    Berikan review anda
                </button>
            </div>

            @if (session('review_success'))
                <div class="cp-alert cp-alert--success cp-review-alert">
                    {{ session('review_success') }}
                </div>
            @endif

            <div class="cp-event__grid cp-testimonials__grid" id="testimonial-list" aria-live="polite">
                @forelse ($testimonials as $testimonial)
                    <article class="cp-card cp-event__card cp-testimonial-card">
                        <div class="cp-testimonial-card__top">
                            <span class="cp-testimonial-card__quote">&ldquo;</span>
                            <span class="cp-testimonial-card__rating" aria-label="Rating {{ $testimonial->rating }} dari 5">
                                @for ($star = 1; $star <= 5; $star++)
                                    {{ $star <= $testimonial->rating ? '★' : '☆' }}
                                @endfor
                            </span>
                        </div>
                        <p class="cp-card__text">{{ $testimonial->comment }}</p>
                        <div class="cp-testimonial-card__author">
                            <span>{{ $testimonial->name }}</span>
                            <small>{{ $testimonial->role ?: 'Review Pengunjung' }}</small>
                        </div>
                    </article>
                @empty
                    <article class="cp-card cp-event__card cp-testimonial-card cp-testimonial-card--empty">
                        <div class="cp-testimonial-card__top">
                            <span class="cp-testimonial-card__quote">&ldquo;</span>
                            <span class="cp-testimonial-card__rating" aria-label="Belum ada rating">☆☆☆☆☆</span>
                        </div>
                        <p class="cp-card__text">
                            Belum ada testimoni. Jadilah yang pertama membagikan pengalaman anda bersama CreatioX.
                        </p>
                        <div class="cp-testimonial-card__author">
                            <span>CreatioX IT Indonesia</span>
                            <small>Menunggu review</small>
                        </div>
                    </article>
                @endforelse
            </div>

        </div>

        <div class="cp-review-modal {{ $errors->review->any() ? 'open' : '' }}" id="review-modal"
            aria-hidden="{{ $errors->review->any() ? 'false' : 'true' }}">
            <div class="cp-review-modal__backdrop" data-review-close></div>
            <div class="cp-review-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="review-modal-title">
                <div class="cp-review-modal__header">
                    <div>
                        <p class="cp-review-modal__eyebrow">Review</p>
                        <h3 id="review-modal-title" class="cp-review-modal__title">Berikan review anda</h3>
                    </div>
                    <button type="button" class="cp-review-modal__close" aria-label="Tutup modal" data-review-close>
                        &times;
                    </button>
                </div>

                <form class="cp-review-form" id="review-form" action="{{ route('testimonials.store', [], false) }}"
                    method="post">
                    @csrf

                    @if ($errors->review->any())
                        <div class="cp-alert cp-alert--error">
                            <ul>
                                @foreach ($errors->review->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <label class="cp-field">
                        <span class="cp-field__label">Nama</span>
                        <input type="text" name="review_name" value="{{ old('review_name') }}"
                            class="cp-field__input" placeholder="Nama anda" required>
                    </label>

                    <fieldset class="cp-rating-field">
                        <legend>Rating</legend>
                        <div class="cp-rating-options">
                            @for ($rating = 1; $rating <= 5; $rating++)
                                <label>
                                    <input type="radio" name="review_rating" value="{{ $rating }}"
                                        {{ (int) old('review_rating', 5) === $rating ? 'checked' : '' }}>
                                    <span>{{ $rating }}</span>
                                </label>
                            @endfor
                        </div>
                    </fieldset>

                    <label class="cp-field">
                        <span class="cp-field__label">Komentar</span>
                        <textarea name="review_comment" rows="4" class="cp-field__input cp-field__input--textarea"
                            placeholder="Bagikan pengalaman anda" required>{{ old('review_comment') }}</textarea>
                    </label>

                    <button type="submit" class="cp-btn cp-btn--primary cp-btn--full">
                        Kirim Review
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section id="kontak" class="cp-section cp-contact">
        <div class="cp-container">
            <div class="cp-section__header">
                <h2 class="cp-section__title">Kontak</h2>
                <p class="cp-section__desc">
                    Siap berdiskusi tentang kebutuhan proyek Anda? Silakan hubungi kami melalui salah satu kanal di
                    bawah.
                </p>
            </div>

            <div class="cp-contact__grid">
                <article class="cp-card cp-contact__panel">
                    <h3 class="cp-contact__title">Informasi Kontak</h3>
                    <dl class="cp-contact__list">
                        <div>
                            <dt>Alamat</dt>
                            <dd>Banyuwangi, Jawa Timur, Indonesia (kantor pusat)</dd>
                        </div>
                        <div>
                            <dt>Email</dt>
                            <dd><a href="mailto:creatiox.indonesia@gmail.com"
                                    class="cp-contact__link">creatiox.indonesia@gmail.com</a></dd>
                        </div>
                        <div>
                            <dt>Telepon / WA</dt>
                            <dd><a href="tel:+6289616366135" class="cp-contact__link">+62 896-1636-6135</a></dd>
                        </div>
                        {{-- <div>
                                <dt>Website</dt>
                                <dd><a href="#" class="cp-contact__link">www.creatiox.id</a></dd>
                            </div> --}}
                    </dl>
                </article>

                <article class="cp-card cp-contact__panel">
                    <h3 class="cp-contact__title">Kirim Pesan</h3>
                    <form action="{{ route('contact.send', [], false) }}" method="post" class="cp-form">
                        @csrf

                        @if (session('success'))
                            <div class="cp-alert cp-alert--success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="cp-alert cp-alert--error">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <label class="cp-field">
                            <span class="cp-field__label">Nama</span>
                            <input name="name" type="text" value="{{ old('name') }}"
                                placeholder="Nama lengkap" required class="cp-field__input" />
                        </label>
                        <label class="cp-field">
                            <span class="cp-field__label">Email</span>
                            <input name="email" type="email" value="{{ old('email') }}"
                                placeholder="email@domain.com" required class="cp-field__input" />
                        </label>
                        <label class="cp-field">
                            <span class="cp-field__label">Pesan</span>
                            <textarea name="message" rows="4" placeholder="Ceritakan kebutuhan Anda" required
                                class="cp-field__input cp-field__input--textarea">{{ old('message') }}</textarea>
                        </label>
                        <button type="submit" class="cp-btn cp-btn--primary cp-btn--full cp-btn--soft-shadow">
                            Kirim Pesan
                        </button>
                    </form>
                </article>
            </div>
        </div>
    </section>

    <footer class="cp-footer">
        <div class="cp-container cp-footer__content">
            <p>&copy; {{ now()->year }} CreatioX IT Indonesia. All rights reserved.</p>
            <div class="cp-footer__links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms</a>
                <a href="#">Sitemap</a>
            </div>
        </div>
    </footer>
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('review-modal');
        const openModalButton = document.getElementById('review-modal-open');
        const reviewForm = document.getElementById('review-form');
        const closeButtons = document.querySelectorAll('[data-review-close]');

        if (!modal || !openModalButton || !reviewForm) {
            return;
        }

        const reviewAlert = document.querySelector('.cp-review-alert');

        if (reviewAlert) {
            setTimeout(() => {
                reviewAlert.classList.add('is-hiding');
                reviewAlert.addEventListener('transitionend', () => reviewAlert.remove(), { once: true });
            }, 5000);
        }

        openModalButton.addEventListener('click', () => {
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('cp-modal-open');
            reviewForm.elements.review_name.focus();
        });

        closeButtons.forEach((button) => {
            button.addEventListener('click', () => {
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('cp-modal-open');
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal.classList.contains('open')) {
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('cp-modal-open');
            }
        });

        if (modal.classList.contains('open')) {
            document.body.classList.add('cp-modal-open');
        }

        return;

        const escapeHtml = (value) => String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');

        const renderStars = (rating) => {
            const safeRating = Math.max(1, Math.min(5, Number(rating) || 1));
            return Array.from({ length: 5 }, (_, index) => index < safeRating ? '★' : '☆').join('');
        };

        const renderTestimonials = () => {
            const testimonials = [...userTestimonials, ...defaultTestimonials];

            testimonialList.innerHTML = testimonials.map((testimonial) => `
                <article class="cp-card cp-event__card cp-testimonial-card">
                    <div class="cp-testimonial-card__top">
                        <span class="cp-testimonial-card__quote">“</span>
                        <span class="cp-testimonial-card__rating" aria-label="Rating ${testimonial.rating} dari 5">
                            ${renderStars(testimonial.rating)}
                        </span>
                    </div>
                    <p class="cp-card__text">${escapeHtml(testimonial.comment)}</p>
                    <div class="cp-testimonial-card__author">
                        <span>${escapeHtml(testimonial.name)}</span>
                        <small>${escapeHtml(testimonial.role || 'Review Pengunjung')}</small>
                    </div>
                </article>
            `).join('');
        };

        const openModal = () => {
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('cp-modal-open');
            reviewForm.elements.name.focus();
        };

        const closeModal = () => {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('cp-modal-open');
        };

        openModalButton.addEventListener('click', openModal);
        closeButtons.forEach((button) => button.addEventListener('click', closeModal));

        reviewForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const formData = new FormData(reviewForm);
            const testimonial = {
                name: formData.get('name').toString().trim(),
                role: 'Review Pengunjung',
                rating: Number(formData.get('rating')),
                comment: formData.get('comment').toString().trim(),
            };

            if (!testimonial.name || !testimonial.comment) {
                return;
            }

            userTestimonials = [testimonial, ...userTestimonials];
            saveStoredTestimonials(userTestimonials);
            renderTestimonials();
            reviewForm.reset();
            reviewForm.querySelector('input[name="rating"][value="5"]').checked = true;
            closeModal();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal.classList.contains('open')) {
                closeModal();
            }
        });

        renderTestimonials();
    });
</script>
@endpush
