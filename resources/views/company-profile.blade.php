@extends('layouts.app')

@section('title', 'CreatioX IT Indonesia')

@section('main')
    <main>
        <section id="home" class="relative scroll-mt-24 overflow-hidden bg-[#01030a] pb-24 pt-28 sm:pt-32">
            <div class="absolute inset-0 bg-gradient-to-br from-sky-500/20 via-indigo-500/10 to-transparent opacity-70 pointer-events-none" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(59,130,246,0.35),transparent_55%)] opacity-80 pointer-events-none" aria-hidden="true"></div>
            <div class="absolute -top-20 left-1/2 h-[480px] w-[480px] -translate-x-1/2 rounded-full bg-white/10 blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="relative mx-auto flex max-w-6xl flex-col items-center px-4 text-center">
                <div class="w-full max-w-3xl">
                    <p class="inline-flex items-center justify-center rounded-full border border-white/10 bg-black/40 px-4 py-1 text-xs font-semibold text-white/80">
                        Konsultan IT
                    </p>

                    <h1 class="mt-8 text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Visi Anda, Keahlian <span class="text-sky-300">Kami</span>
                        <span class="block"><span class="underline decoration-sky-300/70 decoration-4 underline-offset-4">Mari Bangun Bersama</span></span>
                    </h1>

                    <p class="mt-6 text-base text-slate-200 sm:text-lg">
                        Wujudkan ide Anda menjadi produk digital yang siap pakai. Dari strategi hingga pengembangan, kami hadir untuk memastikan peluncuran Anda berjalan mulus dan berdampak.
                    </p>

                    <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                        <a href="#kontak" class="inline-flex items-center justify-center rounded-full bg-sky-500 px-8 py-4 text-sm font-semibold text-black shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                            Hubungi Kami
                            <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10.293 15.707a1 1 0 010-1.414L13.586 11H4a1 1 0 110-2h9.586l-3.293-3.293a1 1 0 011.414-1.414l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#layanan" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-black/40 px-8 py-4 text-sm font-semibold text-white/90 shadow-sm transition hover:bg-black/60">
                            Pelajari lebih lanjut
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why choose us -->
        <section id="why" class="scroll-mt-24 bg-[#050a14] py-24">
            <div class="mx-auto max-w-6xl px-4">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-3xl font-semibold text-white">Mengapa Kami Pilihan Tepat untuk Startup Anda</h2>
                    <p class="mt-4 text-base text-slate-200">
                        Kami bukan sekadar konsultan; kami adalah partner yang bekerja bersama Anda dari ide hingga produk siap pakai. Semua langkah dikawal agar hasilnya maksimal.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 md:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <h3 class="text-lg font-semibold text-white">End-to-End Partnership</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            We work as an extension of your team, offering continuous collaboration from planning to launch.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <h3 class="text-lg font-semibold text-white">Unrivaled Design Expertise</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Our UI/UX focus ensures your product is intuitive, polished, and delightful to use.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <h3 class="text-lg font-semibold text-white">Smart, Scalable Development</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Built with performance and maintainability in mind, so your product can grow without limits.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tentang Kami -->
        <section id="tentang-kami" class="scroll-mt-24 bg-[#050a14] py-20">
            <div class="mx-auto max-w-6xl px-4">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-3xl font-semibold text-white">Tentang Kami</h2>
                    <p class="mt-4 text-base text-slate-200">
                        CreatioX IT Indonesia adalah software house yang berdedikasi untuk menghadirkan produk digital berkualitas tinggi, keamanan, dan pengalaman pengguna luar biasa. Kami berfokus pada solusi yang dapat berkembang bersama bisnis Anda.
                    </p>
                </div>

                <div class="mt-14 grid gap-8 md:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-sky-500/20 text-sky-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.966a1 1 0 00.95.69h4.166c.969 0 1.371 1.24.588 1.81l-3.37 2.446a1 1 0 00-.364 1.118l1.287 3.966c.3.921-.755 1.688-1.54 1.118l-3.37-2.446a1 1 0 00-1.176 0l-3.37 2.446c-.784.57-1.838-.197-1.539-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.049 9.393c-.783-.57-.38-1.81.588-1.81h4.166a1 1 0 00.95-.69l1.286-3.966z" />
                                </svg>
                            </span>
                            <h3 class="text-lg font-semibold text-white">Visi</h3>
                        </div>
                        <p class="mt-3 text-sm text-slate-200">
                            Menjadi mitra teknologi yang membantu pelaku usaha bertransformasi digital dengan solusi yang scalable dan berkelanjutan.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-sky-500/20 text-sky-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3a1 1 0 00.293.707l2 2a1 1 0 001.414-1.414L11 9.586V7z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <h3 class="text-lg font-semibold text-white">Misi</h3>
                        </div>
                        <ul class="mt-3 space-y-2 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-2 w-2 flex-shrink-0 rounded-full bg-sky-300"></span> Membangun aplikasi yang andal dan mudah dikembangkan</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-2 w-2 flex-shrink-0 rounded-full bg-sky-300"></span> Memberikan konsultasi yang jelas dan transparan</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-2 w-2 flex-shrink-0 rounded-full bg-sky-300"></span> Menjaga kualitas, keamanan, dan kepuasan klien</li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-sky-500/20 text-sky-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 2a8 8 0 100 16 8 8 0 000-16zm1.168 11.684a1 1 0 01-1.366.366l-3-1.714a1 1 0 01.999-1.732l2.25 1.286 4.25-7.5A1 1 0 0116.5 6.5l-5.332 7.184z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <h3 class="text-lg font-semibold text-white">Nilai Inti</h3>
                        </div>
                        <ul class="mt-3 space-y-2 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-2 w-2 flex-shrink-0 rounded-full bg-sky-300"></span> Profesional</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-2 w-2 flex-shrink-0 rounded-full bg-sky-300"></span> Inovatif</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-2 w-2 flex-shrink-0 rounded-full bg-sky-300"></span> Terpercaya</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-2 w-2 flex-shrink-0 rounded-full bg-sky-300"></span> Cepat dan tepat</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Layanan -->
        <section id="layanan" class="scroll-mt-24 bg-[#071127] py-20">
            <div class="mx-auto max-w-6xl px-4">
                <div class="text-center">
                    <h2 class="text-3xl font-semibold text-white">Layanan / Jasa</h2>
                    <p class="mt-4 max-w-2xl mx-auto text-base text-slate-200">
                        Kami menawarkan layanan development end-to-end yang mencakup desain, implementasi, hingga deployment dan support.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-6">
                        <h3 class="text-lg font-semibold text-white">Pengembangan Web App</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Laravel, React, Vue, Next.js, Nuxt — dari MVP sampai sistem enterprise.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-6">
                        <h3 class="text-lg font-semibold text-white">Mobile App</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            React Native & Flutter untuk aplikasi iOS dan Android yang responsif.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-6">
                        <h3 class="text-lg font-semibold text-white">Sistem Enterprise / ERP</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Otomatisasi workflow bisnis, dashboard KPI, dan integrasi backend.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-6">
                        <h3 class="text-lg font-semibold text-white">UI/UX Design</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Dari wireframe ke prototype hingga desain pixel-perfect yang mudah dipakai.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-6">
                        <h3 class="text-lg font-semibold text-white">Integrasi Sistem & API</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Integrasi payment gateway, CRM, ERP, serta otomatisasi melalui API.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-6">
                        <h3 class="text-lg font-semibold text-white">Maintenance & Support</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Perbaikan bug, update fitur, monitoring, dan paket support lanjutan.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Promo Event -->
        <section id="event" class="scroll-mt-24 bg-[#040712] py-20">
            <div class="mx-auto max-w-6xl px-4">
                <div class="text-center">
                    <h2 class="text-3xl font-semibold text-white">Event Spesial: 3 Website Gratis + 3 Diskon 50%</h2>
                    <p class="mt-4 max-w-2xl mx-auto text-base text-slate-200">
                        Kami membagikan 3 paket website gratis untuk usaha kecil dan kreator pilihan, serta 3 potongan 50% bagi pemenang pilihan lainnya. Cari paket yang paling cocok untuk kebutuhan bisnismu.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    <div class="event-card rounded-2xl border border-white/10 bg-black/30 p-8 cursor-pointer transition hover:shadow-lg" role="button" tabindex="0" data-package="landing" aria-expanded="false">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-sky-500/20 text-sky-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 3.5A1.5 1.5 0 015.5 2h7A1.5 1.5 0 0114 3.5v13A1.5 1.5 0 0112.5 18h-7A1.5 1.5 0 014 16.5v-13zM6 4v4h4V4H6zm0 6v8h8v-8H6z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <h3 class="text-lg font-semibold text-white">Landing Page Simple</h3>
                        </div>
                        <p class="mt-3 text-sm text-slate-200">
                            Cocok untuk UMKM, usaha rumahan, atau promosi 1 produk/jasa dengan cepat dan profesional.
                        </p>
                    </div>

                    <div class="event-card rounded-2xl border border-white/10 bg-black/30 p-8 cursor-pointer transition hover:shadow-lg" role="button" tabindex="0" data-package="company" aria-expanded="false">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-sky-500/20 text-sky-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 5.5A1.5 1.5 0 014.5 4h11A1.5 1.5 0 0117 5.5v12A1.5 1.5 0 0115.5 19h-11A1.5 1.5 0 013 17.5v-12zM7 7a1 1 0 011-1h4a1 1 0 011 1v1H7V7zm0 3h6v1H7V10zm0 3h6v1H7v-1z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <h3 class="text-lg font-semibold text-white">Company Profile Mini</h3>
                        </div>
                        <p class="mt-3 text-sm text-slate-200">
                            Ideal untuk bisnis kecil, toko offline, atau freelancer yang ingin menunjukkan identitas dan layanan secara profesional.
                        </p>
                    </div>

                    <div class="event-card rounded-2xl border border-white/10 bg-black/30 p-8 cursor-pointer transition hover:shadow-lg" role="button" tabindex="0" data-package="portfolio" aria-expanded="false">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-sky-500/20 text-sky-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 4a1 1 0 011-1h10a1 1 0 011 1v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4zm2 2h8v2H6V6zm0 4h8v2H6v-2z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <h3 class="text-lg font-semibold text-white">Portfolio Mini</h3>
                        </div>
                        <p class="mt-3 text-sm text-slate-200">
                            Solusi ringkas untuk freelance, desainer, developer, atau fotografer yang ingin memamerkan karya.
                        </p>
                    </div>

                    <div class="event-card rounded-2xl border border-white/10 bg-black/30 p-8 cursor-pointer transition hover:shadow-lg" role="button" tabindex="0" data-package="catalog" aria-expanded="false">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-sky-500/20 text-sky-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5 7a1 1 0 011-1h8a1 1 0 011 1v10a1 1 0 01-1 1H6a1 1 0 01-1-1V7zm2 0v1a3 3 0 006 0V7H7z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <h3 class="text-lg font-semibold text-white">Katalog Produk Simple</h3>
                        </div>
                        <p class="mt-3 text-sm text-slate-200">
                            Pilihan tepat untuk toko kecil, reseller, atau distributor untuk menampilkan produk dengan rapi.
                        </p>
                    </div>
                </div>

                <div id="event-detail" class="mt-10 overflow-hidden max-h-0 opacity-0 transition-all duration-300">
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <h3 id="event-detail-title" class="text-2xl font-semibold text-white"></h3>
                                <p id="event-detail-desc" class="mt-2 text-sm text-slate-200"></p>
                            </div>
                            {{-- <button id="event-detail-close" class="text-sm font-medium text-slate-300 transition hover:text-white">Tutup</button> --}}
                        </div>

                        <div id="event-detail-content" class="mt-6 text-sm text-slate-200"></div>
                    </div>
                </div>

                <div class="mt-10 text-center">
                    <a href="#kontak" class="inline-flex items-center justify-center rounded-full bg-sky-500 px-8 py-4 text-sm font-semibold text-black shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </section>

        <!-- Portfolio -->
        {{-- <section id="portfolio" class="scroll-mt-24 bg-[#040712] py-20">
            <div class="mx-auto max-w-6xl px-4">
                <div class="text-center">
                    <h2 class="text-3xl font-semibold text-white">Portfolio / Project</h2>
                    <p class="mt-4 max-w-2xl mx-auto text-base text-slate-200">
                        Contoh project yang kami kerjakan. Hubungi kami untuk request studi kasus yang sesuai kebutuhanmu.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 md:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <h3 class="text-xl font-semibold text-white">Project 1: Dashboard Manajemen</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Aplikasi web manajemen internal dengan fitur otorisasi multi-level, laporan otomatis, dan panel admin. Teknologi: Laravel + Vue + PostgreSQL.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <h3 class="text-xl font-semibold text-white">Project 2: Aplikasi Mobile</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Aplikasi mobile iOS/Android dengan notifikasi real-time, login OTP, dan integrasi pembayaran. Teknologi: Flutter + Firebase.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <h3 class="text-xl font-semibold text-white">Project 3: Integrasi & Dashboard</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Dashboard KPI + sinkronisasi data antara ERP dan sistem internal. Teknologi: Node.js + React.
                        </p>
                    </div>
                </div>
            </div>
        </section> --}}

        <!-- Testimoni -->
        {{-- <section id="testimoni" class="scroll-mt-24 bg-[#071127] py-20">
            <div class="mx-auto max-w-6xl px-4">
                <div class="text-center">
                    <h2 class="text-3xl font-semibold text-white">Testimoni</h2>
                    <p class="mt-4 max-w-2xl mx-auto text-base text-slate-200">
                        Pendapat klien membantu kami meningkatkan kualitas layanan. Berikut beberapa komentar mereka.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 md:grid-cols-3">
                    <blockquote class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <p class="text-sm text-slate-200">
                            “Tim CreatioX memahami kebutuhan bisnis kami dan membangun sistem yang jauh melebihi ekspektasi. Support-nya cepat dan komunikasinya jelas.”
                        </p>
                        <footer class="mt-5 text-xs font-medium text-slate-400">— Nama Klien, Posisi</footer>
                    </blockquote>

                    <blockquote class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <p class="text-sm text-slate-200">
                            “Proyek selesai tepat waktu dan hasilnya profesional. Mereka sangat responsif terhadap perubahan selama development.”
                        </p>
                        <footer class="mt-5 text-xs font-medium text-slate-400">— Nama Klien, Perusahaan</footer>
                    </blockquote>

                    <blockquote class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <p class="text-sm text-slate-200">
                            “Kualitas kodenya rapi, dan dokumentasi baik membuat tim kami mudah untuk lanjutkan pengembangan.”
                        </p>
                        <footer class="mt-5 text-xs font-medium text-slate-400">— Nama Klien, Startup</footer>
                    </blockquote>
                </div>
            </div>
        </section> --}}

        <!-- FAQ -->
        {{-- <section id="faq" class="scroll-mt-24 bg-[#040712] py-20">
            <div class="mx-auto max-w-6xl px-4">
                <div class="text-center">
                    <h2 class="text-3xl font-semibold text-white">FAQ</h2>
                    <p class="mt-4 max-w-2xl mx-auto text-base text-slate-200">
                        Pertanyaan umum untuk membantu Anda memahami proses kerja kami.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 md:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <h3 class="text-lg font-semibold text-white">Berapa lama proses development?</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Durasi tergantung cakupan fitur. Biasanya 4–12 minggu untuk MVP dengan 1–2 iterasi.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <h3 class="text-lg font-semibold text-white">Bagaimana metode kerja Anda?</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Kami menggunakan pendekatan Agile/Scrum dengan sprint 1–2 minggu, sehingga progres bisa dipantau dan disesuaikan secara berkala.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <h3 class="text-lg font-semibold text-white">Apakah ada support setelah rilis?</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Ya, kami menyediakan maintenance 1–3 bulan setelah rilis. Paket support lanjutan tersedia sesuai kebutuhan.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-8">
                        <h3 class="text-lg font-semibold text-white">Apa yang dibutuhkan untuk memulai?</h3>
                        <p class="mt-3 text-sm text-slate-200">
                            Brief fitur, sumber daya terkait (misalnya API docs), dan informasi target pengguna. Kami akan bantu membuat spesifikasi teknis dan estimasi biaya.
                        </p>
                    </div>
                </div>
            </div>
        </section> --}}

        <!-- Kontak -->
        <section id="kontak" class="scroll-mt-24 bg-[#071127] py-20">
            <div class="mx-auto max-w-6xl px-4">
                <div class="text-center">
                    <h2 class="text-3xl font-semibold text-white">Kontak</h2>
                    <p class="mt-4 max-w-2xl mx-auto text-base text-slate-200">
                        Siap berdiskusi tentang kebutuhan proyek Anda? Silakan hubungi kami melalui salah satu kanal di bawah.
                    </p>
                </div>

                <div class="mt-14 grid gap-10 lg:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-black/30 p-10">
                        <h3 class="text-xl font-semibold text-white">Informasi Kontak</h3>
                        <dl class="mt-6 space-y-4 text-sm text-slate-200">
                            <div>
                                <dt class="font-semibold text-slate-100">Alamat</dt>
                                <dd>Banyuwangi, Jawa Timur, Indonesia (kantor pusat)</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-slate-100">Email</dt>
                                <dd><a href="mailto:hi@creatiox.id" class="text-sky-200 hover:text-sky-100">creatiox.indonesia@gmail.com</a></dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-slate-100">Telepon / WA</dt>
                                <dd><a href="tel:+628120000000" class="text-sky-200 hover:text-sky-100">+62 896-1636-6135</a></dd>
                            </div>
                            {{-- <div>
                                <dt class="font-semibold text-slate-100">Website</dt>
                                <dd><a href="#" class="text-sky-200 hover:text-sky-100">www.creatiox.id</a></dd>
                            </div> --}}
                        </dl>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-black/30 p-10">
                        <h3 class="text-xl font-semibold text-white">Kirim Pesan</h3>
                        <form action="{{ route('contact.send', [], false) }}" method="post" class="mt-6 space-y-4">
                            @csrf

                            @if(session('success'))
                                <div class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-200">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="rounded-lg border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-200">
                                    <ul class="list-disc space-y-1 pl-5">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <label class="block text-sm font-medium text-slate-200">
                                Nama
                                <input name="name" type="text" value="{{ old('name') }}" placeholder="Nama lengkap" required class="mt-2 w-full rounded-lg border border-white/15 bg-black/40 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30" />
                            </label>
                            <label class="block text-sm font-medium text-slate-200">
                                Email
                                <input name="email" type="email" value="{{ old('email') }}" placeholder="email@domain.com" required class="mt-2 w-full rounded-lg border border-white/15 bg-black/40 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30" />
                            </label>
                            <label class="block text-sm font-medium text-slate-200">
                                Pesan
                                <textarea name="message" rows="4" placeholder="Ceritakan kebutuhan Anda" required class="mt-2 w-full resize-none rounded-lg border border-white/15 bg-black/40 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30">{{ old('message') }}</textarea>
                            </label>
                            <button type="submit" class="w-full rounded-lg bg-sky-500 px-5 py-3 text-sm font-semibold text-black shadow-lg shadow-sky-500/25 transition hover:bg-sky-400">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <footer class="border-t border-white/10 bg-black/80 py-8">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 text-sm text-slate-400 sm:flex-row">
                <p>© {{ now()->year }} CreatioX IT Indonesia. All rights reserved.</p>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="#" class="hover:text-white">Privacy Policy</a>
                    <a href="#" class="hover:text-white">Terms</a>
                    <a href="#" class="hover:text-white">Sitemap</a>
                </div>
            </div>
        </footer>
    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuToggle = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');

            if (menuToggle && mobileMenu) {
                menuToggle.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                });
            }

            const eventCards = document.querySelectorAll('.event-card');
            const detailPanel = document.getElementById('event-detail');
            const detailTitle = document.getElementById('event-detail-title');
            const detailDesc = document.getElementById('event-detail-desc');
            const detailContent = document.getElementById('event-detail-content');
            const detailClose = document.getElementById('event-detail-close');

            if (!detailPanel || !detailTitle || !detailDesc || !detailContent) {
                // If any required elements do not exist, skip setup to avoid JS errors.
                return;
            }

            const eventDetails = {
                landing: {
                    title: 'Landing Page Simple',
                    desc: 'Sebuah website satu halaman yang fokus pada konversi dan brand visibility.',
                    content: `
                        <ul class="list-disc space-y-2 pl-5">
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
                        <ul class="list-disc space-y-2 pl-5">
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
                        <ul class="list-disc space-y-2 pl-5">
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
                        <ul class="list-disc space-y-2 pl-5">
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
                detailPanel.classList.add('opacity-0');
                eventCards.forEach(card => card.setAttribute('aria-expanded', 'false'));
            };

            const openEventDetail = (key, { scroll = true } = {}) => {
                const detail = eventDetails[key];
                if (!detail) return;

                cancelClose();

                detailTitle.textContent = detail.title;
                detailDesc.textContent = detail.desc;
                detailContent.innerHTML = detail.content;

                detailPanel.classList.add('open');
                detailPanel.classList.remove('opacity-0');

                eventCards.forEach(card => {
                    card.setAttribute('aria-expanded', card.dataset.package === key ? 'true' : 'false');
                });

                if (scroll) {
                    detailPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            };

            eventCards.forEach((card) => {
                const handleOpen = (opts = {}) => openEventDetail(card.dataset.package, opts);
                const handleClose = scheduleClose;

                card.addEventListener('mouseenter', () => handleOpen({ scroll: false }));
                card.addEventListener('mouseleave', handleClose);

                // keyboard + click accessibility
                card.addEventListener('click', () => handleOpen({ scroll: true }));
                card.addEventListener('keypress', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        handleOpen({ scroll: true });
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
