@extends('layouts.app')

@section('title', 'CreatioX IT Indonesia')@push('style')
<link rel="stylesheet" href="{{ asset('css/company-profile/company-profile.css') }}">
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
                                <svg xmlns="http://www.w3.org/2000/svg" class="cp-icon-pill__icon" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path
                                        d="M10 3c-5 0-8.27 4.11-9 7 .73 2.89 4 7 9 7s8.27-4.11 9-7c-.73-2.89-4-7-9-7zm0 11a4 4 0 110-8 4 4 0 010 8z" />
                                    <path d="M10 8a2 2 0 100 4 2 2 0 000-4z" />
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
                                <svg xmlns="http://www.w3.org/2000/svg" class="cp-icon-pill__icon" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path
                                        d="M10 2a8 8 0 100 16 8 8 0 000-16zm0 3a5 5 0 110 10 5 5 0 010-10zm0 2a3 3 0 100 6 3 3 0 000-6z" />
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

    <section id="event" class="cp-section cp-event">
        <div class="cp-container">
            <div class="cp-section__header">
                <h2 class="cp-section__title">Event Spesial: 3 Website Gratis + 3 Diskon 50%</h2>
                <p class="cp-section__desc">
                    Kami membagikan 3 paket website gratis untuk usaha kecil dan kreator pilihan, serta 3 potongan 50%
                    bagi pemenang pilihan lainnya. Cari paket yang paling cocok untuk kebutuhan bisnis Anda.
                </p>
            </div>

            <div class="cp-event__grid">
                <article class="cp-card cp-event__card event-card" role="button" tabindex="0"
                    data-package="landing" aria-expanded="false">
                    <div class="cp-card__heading">
                        <span class="cp-icon-pill cp-event-icon cp-event-icon--landing">
                            <svg xmlns="http://www.w3.org/2000/svg" class="cp-icon-pill__icon" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M14.2 3.6a1 1 0 01.9-.28 8.7 8.7 0 016.58 6.58 1 1 0 01-.28.9l-4.04 4.04a4.5 4.5 0 01-6.36 0L9.16 13l-.92.92a1 1 0 00-.25.43l-.55 2.18a2 2 0 01-1.46 1.46l-2.18.55a1 1 0 01-1.22-1.22l.55-2.18a2 2 0 011.46-1.46l2.18-.55a1 1 0 00.43-.25l.92-.92-1.84-1.84a4.5 4.5 0 010-6.36L14.2 3.6zM16 8a1 1 0 100 2 1 1 0 000-2z" />
                            </svg>
                        </span>
                        <h3 class="cp-card__title">Landing Page Simple</h3>
                    </div>
                    <p class="cp-card__text">
                        Cocok untuk UMKM, usaha rumahan, atau promosi satu produk/jasa dengan cepat dan profesional.
                    </p>
                </article>

                <article class="cp-card cp-event__card event-card" role="button" tabindex="0"
                    data-package="company" aria-expanded="false">
                    <div class="cp-card__heading">
                        <span class="cp-icon-pill cp-event-icon cp-event-icon--company">
                            <svg xmlns="http://www.w3.org/2000/svg" class="cp-icon-pill__icon" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M4 4a2 2 0 012-2h6a2 2 0 012 2v16h3a1 1 0 110 2H3a1 1 0 110-2h1V4zm2 0v16h6V4H6zm2 3a1 1 0 100 2h2a1 1 0 100-2H8zm0 4a1 1 0 100 2h2a1 1 0 100-2H8zm0 4a1 1 0 100 2h2a1 1 0 100-2H8zm8-7h2a2 2 0 012 2v10h1a1 1 0 110 2h-7a1 1 0 110-2h1V10a2 2 0 012-2zm0 12h2V10h-2v10z" />
                            </svg>
                        </span>
                        <h3 class="cp-card__title">Company Profile Mini</h3>
                    </div>
                    <p class="cp-card__text">
                        Ideal untuk bisnis kecil, toko offline, atau freelancer yang ingin menunjukkan identitas dan
                        layanan secara profesional.
                    </p>
                </article>

                <article class="cp-card cp-event__card event-card" role="button" tabindex="0"
                    data-package="portfolio" aria-expanded="false">
                    <div class="cp-card__heading">
                        <span class="cp-icon-pill cp-event-icon cp-event-icon--portfolio">
                            <svg xmlns="http://www.w3.org/2000/svg" class="cp-icon-pill__icon" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M7 4a3 3 0 00-3 3v11a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H7zm0 2h10a1 1 0 011 1v2H6V7a1 1 0 011-1zm-1 5h12v7a1 1 0 01-1 1H7a1 1 0 01-1-1v-7zm3 2a1 1 0 100 2h6a1 1 0 100-2H9z" />
                            </svg>
                        </span>
                        <h3 class="cp-card__title">Portfolio Mini</h3>
                    </div>
                    <p class="cp-card__text">
                        Solusi ringkas untuk freelance, desainer, developer, atau fotografer yang ingin memamerkan
                        karya.
                    </p>
                </article>

                <article class="cp-card cp-event__card event-card" role="button" tabindex="0"
                    data-package="catalog" aria-expanded="false">
                    <div class="cp-card__heading">
                        <span class="cp-icon-pill cp-event-icon cp-event-icon--catalog">
                            <svg xmlns="http://www.w3.org/2000/svg" class="cp-icon-pill__icon" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M7 5a3 3 0 00-3 3v9a3 3 0 003 3h10a3 3 0 003-3V8a3 3 0 00-3-3h-1.17A3 3 0 0013 3h-2a3 3 0 00-2.83 2H7zm3.17 0h3.66A1 1 0 0013 5h-2a1 1 0 00-.83 0zM6 10h12v7a1 1 0 01-1 1H7a1 1 0 01-1-1v-7zm4 2a1 1 0 100 2h4a1 1 0 100-2h-4z" />
                            </svg>
                        </span>
                        <h3 class="cp-card__title">Katalog Produk Simple</h3>
                    </div>
                    <p class="cp-card__text">
                        Pilihan tepat untuk toko kecil, reseller, atau distributor untuk menampilkan produk dengan rapi.
                    </p>
                </article>
            </div>

            <div id="event-detail" class="cp-event__detail" aria-live="polite">
                <div class="cp-card cp-event__detail-card">
                    <div class="cp-event__detail-header">
                        <div>
                            <h3 id="event-detail-title" class="cp-event__detail-title"></h3>
                            <p id="event-detail-desc" class="cp-event__detail-desc"></p>
                        </div>
                        {{-- <button id="event-detail-close" class="cp-event__detail-close">Tutup</button> --}}
                    </div>

                    <div id="event-detail-content" class="cp-event__detail-content"></div>
                </div>
            </div>

            <div class="cp-event__cta">
                <a href="#kontak" class="cp-btn cp-btn--primary">
                    Daftar Sekarang
                </a>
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
                const eventCards = document.querySelectorAll('.event-card');
                const detailPanel = document.getElementById('event-detail');
                const detailTitle = document.getElementById('event-detail-title');
                const detailDesc = document.getElementById('event-detail-desc');
                const detailContent = document.getElementById('event-detail-content');
                const detailClose = document.getElementById('event-detail-close');

                if (!detailPanel || !detailTitle || !detailDesc || !detailContent) {
                    return;
                }

                const eventDetails = {
                    landing: {
                        title: 'Landing Page Simple',
                        desc: 'Sebuah website satu halaman yang fokus pada konversi dan brand visibility.',
                        content: `
                        <ul class="cp-event-detail-list">
                            <li>Satu halaman (single-page) yang responsif</li>
                            <li>Hero section yang kuat + CTA</li>
                            <li>Tentang singkat + keunggulan</li>
                            <li>Bagian layanan/produk</li>
                            <li>Kontak / WhatsApp + tombol aksi</li>
                        </ul>
                    `,
                    },
                    company: {
                        title: 'Company Profile Mini',
                        desc: 'Website profil perusahaan dengan struktur halaman yang jelas untuk membangun kepercayaan.',
                        content: `
                        <ul class="cp-event-detail-list">
                            <li>Halaman Home</li>
                            <li>Halaman Tentang Kami</li>
                            <li>Halaman Layanan</li>
                            <li>Halaman Kontak</li>
                        </ul>
                    `,
                    },
                    portfolio: {
                        title: 'Paket Portfolio Mini',
                        desc: 'Foundation portfolio untuk menampilkan karya terbaik dan memudahkan calon klien menghubungi.',
                        content: `
                        <ul class="cp-event-detail-list">
                            <li>Halaman Home</li>
                            <li>Halaman About</li>
                            <li>Halaman Portfolio</li>
                            <li>Halaman Contact</li>
                        </ul>
                    `,
                    },
                    catalog: {
                        title: 'Katalog Produk Simple',
                        desc: 'Katalog produk ringan untuk memperkenalkan produk dan memudahkan pembeli menghubungi Anda.',
                        content: `
                        <ul class="cp-event-detail-list">
                            <li>Halaman Home</li>
                            <li>Halaman Produk</li>
                            <li>Halaman Tentang Kami</li>
                            <li>Halaman Kontak</li>
                        </ul>
                    `,
                    },
                };

                let closeTimeout = null;

                const cancelClose = () => {
                    if (closeTimeout) {
                        clearTimeout(closeTimeout);
                        closeTimeout = null;
                    }
                };

                const scheduleClose = () => {
                    cancelClose();
                    closeTimeout = setTimeout(() => {
                        closeEventDetail();
                    }, 250);
                };

                const closeEventDetail = () => {
                    detailPanel.classList.remove('open');
                    eventCards.forEach((card) => card.setAttribute('aria-expanded', 'false'));
                };

                const openEventDetail = (key, {
                    scroll = true
                } = {}) => {
                    const detail = eventDetails[key];
                    if (!detail) return;

                    cancelClose();

                    detailTitle.textContent = detail.title;
                    detailDesc.textContent = detail.desc;
                    detailContent.innerHTML = detail.content;

                    detailPanel.classList.add('open');

                    eventCards.forEach((card) => {
                        card.setAttribute('aria-expanded', card.dataset.package === key ? 'true' : 'false');
                    });

                    if (scroll) {
                        detailPanel.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                };

                eventCards.forEach((card) => {
                    const handleOpen = (opts = {}) => openEventDetail(card.dataset.package, opts);
                    const handleClose = scheduleClose;

                    card.addEventListener('mouseenter', () => handleOpen({
                        scroll: false
                    }));
                    card.addEventListener('mouseleave', handleClose);

                    card.addEventListener('click', () => handleOpen({
                        scroll: true
                    }));
                    card.addEventListener('keydown', (event) => {
                            start ' });
                        }
                    };

                    eventCards.forEach((card) => {
                        const handleOpen = (opts = {}) => openEventDetail(card.dataset.package, opts);
                        const handleClose = scheduleClose;

                        card.addEventListener('mouseenter', () => handleOpen({
                            scroll: false
                        }));
                        card.addEventListener('mouseleave', handleClose);

                        // keyboard + click accessibility
                        card.addEventListener('click', () => handleOpen({
                            scroll: true
                        }));
                        card.addEventListener('keypress', (event) => {
                            if (event.key === 'Enter' || event.key === ' ') {
                                event.preventDefault();
                                handleOpen({
                                    scroll: true
                                });
                            }
                        });
                    });

                    detailPanel.addEventListener('mouseenter', cancelClose);
                    detailPanel.addEventListener('mouseleave', scheduleClose);

                    detailClose?.addEventListener('click', closeEventDetail);

                    document.addEventListener('keydown', (event) => {
                        if (event.key === 'Escape') {
                            closeEventDetail();
                        }
                    });
                });
</script>
@endpush
