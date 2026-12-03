@extends('layouts.public')

@section('title', 'Tentang Kami - Nusa Indo Tech')

@section('content')
    <!-- ==============================================
         1. HERO SECTION
    =============================================== -->
    <section class="bg-nusaNavy text-white py-16 md:py-24 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#f5b73e_1px,transparent_1px)] [background-size:16px_16px]"></div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div class="text-center lg:text-left">
                    <span class="inline-block px-4 py-1.5 bg-nusaYellow/20 text-nusaYellow font-bold text-xs tracking-wider uppercase rounded-full mb-6">
                        Tentang Perusahaan
                    </span>
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-6 leading-tight tracking-tight">
                        {!! nl2br(e($tentang->judul ?? 'Transformasi Digital Bersama Kami')) !!}
                    </h1>
                    <p class="text-gray-300 text-base md:text-lg leading-relaxed mb-8 max-w-2xl mx-auto lg:mx-0">
                        {{ $tentang->deskripsi ?? 'Nusa Indo Tech hadir memberikan solusi teknologi inovatif, terstruktur, dan andal untuk membantu bisnis Anda berkembang secara eksponensial di era digital modern.' }}
                    </p>
                    <a href="#kolaborasi" class="inline-flex items-center justify-center px-8 py-3.5 bg-nusaYellow hover:bg-nusaYellowHover text-nusaNavyDark font-bold rounded-xl transition-all shadow-lg hover:-translate-y-0.5">
                        Kenali Kami Lebih Dekat
                        <i class="fas fa-arrow-down ml-2"></i>
                    </a>
                </div>

                <div class="relative mt-10 lg:mt-0 px-4 sm:px-0">
                    <img src="{{ asset('images/tim-diskusi.jpg') }}"
                         alt="Tim Nusa Indo Tech Berdiskusi"
                         class="rounded-3xl shadow-2xl relative z-10 w-full h-[300px] md:h-[400px] object-cover border border-white/10">

                    <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-nusaYellow/50 rounded-xl blur-xl -z-10 hidden sm:block"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================================
         2. VISI & MISI SECTION
    =============================================== -->
    <section class="py-16 md:py-20 bg-gray-50 border-b border-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-nusaNavy/5 rounded-full blur-2xl group-hover:bg-nusaNavy/10 transition-colors"></div>
                    <div class="w-14 h-14 bg-nusaNavy text-nusaYellow rounded-xl flex items-center justify-center mb-6 text-2xl group-hover:scale-110 transition-transform">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-nusaNavy mb-4">Visi Kami</h3>
                    <p class="text-gray-600 leading-relaxed text-sm md:text-base relative z-10">
                        {{ $tentang->visi ?? 'Menjadi perusahaan konsultan IT terkemuka yang mendorong transformasi digital.' }}
                    </p>
                </div>

                <div class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group relative overflow-hidden">
                    <div class="absolute -left-10 -top-10 w-32 h-32 bg-nusaYellow/5 rounded-full blur-2xl group-hover:bg-nusaYellow/10 transition-colors"></div>
                    <div class="w-14 h-14 bg-nusaYellow text-nusaNavy rounded-xl flex items-center justify-center mb-6 text-2xl group-hover:scale-110 transition-transform">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-nusaNavy mb-4">Misi Kami</h3>
                    <p class="text-gray-600 leading-relaxed text-sm md:text-base relative z-10">
                        {!! nl2br(e($tentang->misi ?? 'Memberikan solusi perangkat lunak terbaik.')) !!}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================================
         3. STRUKTUR TIM KAMI
    =============================================== -->
    <section id="struktur-tim" class="relative py-20 md:py-24 bg-gradient-to-b from-white via-slate-50/70 to-white overflow-hidden">
    <style>
        .nit-team-card {
            position: relative;
            border-radius: 1.25rem;
            background: #ffffff;
            border: 1px solid rgba(37, 66, 97, 0.10);
            box-shadow: 0 12px 32px -14px rgba(15, 33, 54, 0.18);
            transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.38s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.3s ease;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
        }
        .nit-team-card:focus-visible { outline: 2px solid #f59e0b; outline-offset: 3px; }
        .nit-team-photo { transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), filter 0.4s ease; }
        .nit-social-drawer { opacity: 0; transform: translateY(18px); pointer-events: none; transition: opacity 0.32s ease, transform 0.36s cubic-bezier(0.22, 1, 0.36, 1); }
        .nit-accent-bar { width: 2.25rem; transition: width 0.35s ease; }
        .nit-toggle-icon { transition: transform 0.3s ease, background-color 0.3s ease, color 0.3s ease; }
        @media (hover: hover) and (pointer: fine) {
            .nit-team-card:hover { transform: translateY(-8px); box-shadow: 0 24px 48px -16px rgba(15, 33, 54, 0.30); border-color: rgba(245, 158, 11, 0.55); }
            .nit-team-card:hover .nit-team-photo { transform: scale(1.07); }
            .nit-team-card:hover .nit-social-drawer { opacity: 1; transform: translateY(0); pointer-events: auto; }
            .nit-team-card:hover .nit-accent-bar { width: 4.5rem; }
            .nit-team-card:hover .nit-toggle-icon { background-color: #f59e0b; color: #ffffff; transform: rotate(15deg) scale(1.06); }
        }
        .nit-team-card.is-active { transform: translateY(-8px); box-shadow: 0 24px 48px -16px rgba(15, 33, 54, 0.32); border-color: rgba(245, 158, 11, 0.7); }
        .nit-team-card.is-active .nit-team-photo { transform: scale(1.07); filter: brightness(0.92); }
        .nit-team-card.is-active .nit-social-drawer { opacity: 1; transform: translateY(0); pointer-events: auto; }
        .nit-team-card.is-active .nit-accent-bar { width: 4.5rem; }
        .nit-team-card.is-active .nit-toggle-icon { background-color: #f59e0b; color: #ffffff; transform: rotate(45deg); }
        .nit-social-btn { transition: transform 0.22s ease, background-color 0.22s ease, border-color 0.22s ease, color 0.22s ease; }
        .nit-social-btn:hover { transform: translateY(-2px); }
        .nit-social-ig:hover { background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); border-color: transparent; color: #ffffff; }
        .nit-social-li:hover { background-color: #0a66c2; border-color: #0a66c2; color: #ffffff; }
        .nit-social-gh:hover { background-color: #181717; border-color: rgba(255, 255, 255, 0.45); color: #ffffff; }
        .nit-social-tt:hover { background: linear-gradient(135deg, #010101 0%, #1f1f1f 65%, #fe2c55 100%); border-color: rgba(37, 244, 238, 0.55); color: #ffffff; }
    </style>

    <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-amber-400/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-[#254261]/10 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-50 border border-amber-200/70 text-[#f59e0b] text-xs font-bold tracking-[0.18em] uppercase mb-3">
                <i class="fas fa-users text-[11px]"></i> Di Balik Layar
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-[#152a42] tracking-tight">Struktur Tim Kami</h2>
            <div class="w-16 h-1 bg-gradient-to-r from-[#f59e0b] to-amber-300 rounded-full mx-auto mt-4 mb-5"></div>
            <p class="text-slate-600 text-sm md:text-base leading-relaxed">
                Digerakkan oleh para talenta terbaik di bidang rekayasa perangkat lunak, manajemen IT, dan desain kreatif.
                <span class="block mt-1 text-xs text-slate-400">Klik atau sentuh foto anggota untuk melihat profil media sosial.</span>
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
            @forelse($tim as $anggota)
                @php
                    $rawFoto = trim((string) ($anggota->foto ?? ''));
                    if ($rawFoto === '') {
                        $photoUrl = 'https://ui-avatars.com/api/?name=' . urlencode($anggota->nama ?? 'Tim') . '&background=254261&color=ffffff&size=600&bold=true';
                    } elseif (str_starts_with($rawFoto, 'data:') || preg_match('/^https?:\/\//i', $rawFoto)) {
                        $photoUrl = $rawFoto;
                    } elseif (str_starts_with($rawFoto, 'images/') || str_starts_with($rawFoto, '/images/')) {
                        $photoUrl = asset(ltrim($rawFoto, '/'));
                    } else {
                        $photoUrl = asset('storage/' . ltrim($rawFoto, '/'));
                    }

                    $safeUrl = fn (?string $u): ?string => (($u = trim((string) $u)) !== '' && preg_match('/^https?:\/\//i', $u)) ? $u : null;
                    $igUrl = $safeUrl($anggota->instagram ?? null);
                    $liUrl = $safeUrl($anggota->linkedin ?? null);
                    $ghUrl = $safeUrl($anggota->github ?? null);
                    $ttUrl = $safeUrl($anggota->tiktok ?? null);
                    $hasAnySocial = (bool) ($igUrl || $liUrl || $ghUrl || $ttUrl);

                    $ratioKey = (string) ($anggota->rasio_foto ?? '3/4');
                    $ratioClass = match ($ratioKey) {
                        '1/1'  => 'aspect-square',
                        '4/5'  => 'aspect-[4/5]',
                        '4/3'  => 'aspect-[4/3]',
                        '16/9' => 'aspect-video',
                        'auto' => 'aspect-auto min-h-[260px]',
                        default => 'aspect-[3/4]',
                    };
                    $imgFitClass = $ratioKey === 'auto'
                        ? 'nit-team-photo w-full h-auto max-h-[420px] object-cover object-[50%_22%]'
                        : 'nit-team-photo w-full h-full object-cover object-[50%_22%]';
                @endphp

                <article
                    class="nit-team-card group flex flex-col overflow-hidden"
                    role="button"
                    tabindex="0"
                    aria-expanded="false"
                    aria-label="Lihat media sosial {{ $anggota->nama }}"
                    onclick="nitToggleTeamCard(this, event)"
                    onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();nitToggleTeamCard(this,event);}"
                >
                    <div class="relative {{ $ratioClass }} w-full overflow-hidden bg-gradient-to-br from-[#1b314a] via-[#254261] to-[#0f2136]">
                        <img
                            src="{{ $photoUrl }}"
                            alt="{{ $anggota->nama }}"
                            loading="lazy"
                            class="{{ $imgFitClass }}"
                        >
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-[#0b192b]/95 via-[#0b192b]/35 to-transparent"></div>

                        <div class="nit-toggle-icon absolute top-3.5 right-3.5 w-9 h-9 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white flex items-center justify-center shadow-md" title="Lihat Media Sosial">
                            <i class="fas fa-share-nodes text-xs"></i>
                        </div>

                        <div class="nit-social-drawer absolute inset-x-3 bottom-3 rounded-xl bg-[#0e2036]/85 backdrop-blur-md border border-white/15 p-3.5 text-white shadow-xl">
                            <div class="flex items-center justify-between mb-2.5">
                                <span class="text-[10px] font-bold tracking-[0.16em] uppercase text-amber-300">Media Sosial</span>
                                <span class="text-[10px] text-slate-300/90">{{ $hasAnySocial ? 'Klik ikon' : 'Segera hadir' }}</span>
                            </div>

                            <div class="grid {{ $ttUrl ? 'grid-cols-4 gap-1.5' : 'grid-cols-3 gap-2' }}">
                                @if($igUrl)
                                    <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()"
                                       class="nit-social-btn nit-social-ig flex flex-col items-center justify-center gap-1 py-2 px-1 rounded-lg bg-white/10 border border-white/15 text-white"
                                       title="Instagram {{ $anggota->nama }}">
                                        <i class="fab fa-instagram text-base"></i>
                                        <span class="text-[10px] font-semibold tracking-wide">IG</span>
                                    </a>
                                @else
                                    <span onclick="event.stopPropagation()" class="flex flex-col items-center justify-center gap-1 py-2 px-1 rounded-lg bg-white/5 border border-white/10 text-white/40 cursor-not-allowed" title="Instagram belum ditautkan">
                                        <i class="fab fa-instagram text-base"></i>
                                        <span class="text-[10px] font-medium">IG</span>
                                    </span>
                                @endif

                                @if($liUrl)
                                    <a href="{{ $liUrl }}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()"
                                       class="nit-social-btn nit-social-li flex flex-col items-center justify-center gap-1 py-2 px-1 rounded-lg bg-white/10 border border-white/15 text-white"
                                       title="LinkedIn {{ $anggota->nama }}">
                                        <i class="fab fa-linkedin-in text-base"></i>
                                        <span class="text-[10px] font-semibold tracking-wide">LinkedIn</span>
                                    </a>
                                @else
                                    <span onclick="event.stopPropagation()" class="flex flex-col items-center justify-center gap-1 py-2 px-1 rounded-lg bg-white/5 border border-white/10 text-white/40 cursor-not-allowed" title="LinkedIn belum ditautkan">
                                        <i class="fab fa-linkedin-in text-base"></i>
                                        <span class="text-[10px] font-medium">LinkedIn</span>
                                    </span>
                                @endif

                                @if($ghUrl)
                                    <a href="{{ $ghUrl }}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()"
                                       class="nit-social-btn nit-social-gh flex flex-col items-center justify-center gap-1 py-2 px-1 rounded-lg bg-white/10 border border-white/15 text-white"
                                       title="GitHub {{ $anggota->nama }}">
                                        <i class="fab fa-github text-base"></i>
                                        <span class="text-[10px] font-semibold tracking-wide">GitHub</span>
                                    </a>
                                @else
                                    <span onclick="event.stopPropagation()" class="flex flex-col items-center justify-center gap-1 py-2 px-1 rounded-lg bg-white/5 border border-white/10 text-white/40 cursor-not-allowed" title="GitHub belum ditautkan">
                                        <i class="fab fa-github text-base"></i>
                                        <span class="text-[10px] font-medium">GitHub</span>
                                    </span>
                                @endif

                                @if($ttUrl)
                                    <a href="{{ $ttUrl }}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()"
                                       class="nit-social-btn nit-social-tt flex flex-col items-center justify-center gap-1 py-2 px-1 rounded-lg bg-white/10 border border-white/15 text-white"
                                       title="TikTok {{ $anggota->nama }}">
                                        <i class="fab fa-tiktok text-base"></i>
                                        <span class="text-[10px] font-semibold tracking-wide">TikTok</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-5 text-center flex-1 flex flex-col items-center justify-between bg-white">
                        <div>
                            <div class="nit-accent-bar h-1 bg-gradient-to-r from-[#f59e0b] to-amber-300 rounded-full mx-auto mb-3"></div>
                            <h3 class="text-base md:text-lg font-extrabold text-[#152a42] leading-snug">{{ $anggota->nama }}</h3>
                        </div>
                        <div class="mt-3 flex flex-col items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-[#d97706] border border-amber-200/70 text-xs font-semibold">
                                <i class="fas fa-briefcase text-[11px] text-[#f59e0b]"></i>
                                {{ $anggota->jabatan }}
                            </span>
                            <span class="text-[11px] text-slate-400 font-medium flex items-center gap-1">
                                <i class="fas fa-hand-pointer text-[10px]"></i>
                                <span>Ketuk foto untuk medsos</span>
                            </span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12 text-slate-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    Belum ada data anggota tim yang ditampilkan.
                </div>
            @endforelse
        </div>
    </div>

    <script>
        function nitToggleTeamCard(card, event) {
            if (event && event.target.closest('a')) return;
            const willOpen = !card.classList.contains('is-active');
            document.querySelectorAll('#struktur-tim .nit-team-card.is-active').forEach(function (other) {
                other.classList.remove('is-active');
                other.setAttribute('aria-expanded', 'false');
            });
            if (willOpen) {
                card.classList.add('is-active');
                card.setAttribute('aria-expanded', 'true');
            }
        }
        document.addEventListener('click', function (e) {
            if (!e.target.closest('#struktur-tim .nit-team-card')) {
                document.querySelectorAll('#struktur-tim .nit-team-card.is-active').forEach(function (c) {
                    c.classList.remove('is-active');
                    c.setAttribute('aria-expanded', 'false');
                });
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('#struktur-tim .nit-team-card.is-active').forEach(function (c) {
                    c.classList.remove('is-active');
                    c.setAttribute('aria-expanded', 'false');
                });
            }
        });
    </script>
</section>

    <!-- ==============================================
         4. KOLABORASI PENGEMBANGAN (Slider)
    =============================================== -->
    <section id="kolaborasi" class="py-16 md:py-20 bg-gray-50 border-t border-gray-100">
        <div class="px-4">
            <div class="text-center mb-10">
                <span class="text-nusaYellow font-bold text-sm tracking-wider uppercase">Sinergi Akademis & Industri</span>
                <h2 class="text-3xl font-extrabold text-[#254261] mt-3">Kolaborasi Pengembangan Sistem</h2>
                <div class="w-16 h-1.5 bg-nusaYellow mx-auto mt-4 rounded-full"></div>
                <p class="text-gray-500 mt-6 max-w-2xl mx-auto">Platform ini merupakan hasil dedikasi dan kerja sama strategis antara Nusa Indo Technology dengan insan akademis.</p>
            </div>

            <div class="relative max-w-5xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden" id="collab-carousel">
                <div class="flex transition-transform duration-700 ease-in-out" id="carousel-inner">

                    <!-- SLIDE 1: Tim Kolaborasi -->
                    <div class="w-full flex-shrink-0 flex flex-col md:flex-row">
                        <div class="md:w-1/2 h-72 md:h-auto bg-gray-200 relative group">
                            <img src="{{ $tentang->foto_kolaborasi_tim ? (str_starts_with($tentang->foto_kolaborasi_tim, 'data:') ? $tentang->foto_kolaborasi_tim : asset('storage/' . $tentang->foto_kolaborasi_tim)) : asset('images/default-kolaborasi.jpg') }}" alt="Tim Mahasiswa Polije PSDKU Sidoarjo" class="absolute inset-0 w-full h-full object-contain transition-transform duration-500 group-hover:scale-105" style="object-fit: contain !important; background-color: #ffffff; padding: 16px;">
                        </div>
                        <div class="md:w-1/2 p-8 md:p-12 flex flex-col justify-center bg-[#254261] text-white">
                            <div class="text-[#f7bd55] mb-2 font-bold uppercase tracking-wider text-xs flex items-center gap-2">
                                <i class="fas fa-code"></i> Tim Pengembang
                            </div>
                            <h3 class="text-3xl font-bold mb-4 leading-tight">Politeknik Negeri Jember PSDKU Sidoarjo</h3>
                            <p class="text-gray-300 leading-relaxed text-sm">
                                {!! nl2br(e($tentang->teks_kolaborasi_tim ?? 'Sistem Informasi web dan aplikasi mobile native Nusa Indo Technology ini dirancang dan dikembangkan secara khusus melalui kerja sama dengan tim mahasiswa Teknik Informatika dari Politeknik Negeri Jember (Polije) PSDKU Kampus 4 Sidoarjo. Kolaborasi ini merupakan bentuk nyata penerapan ilmu rekayasa perangkat lunak untuk menghadirkan solusi teknologi industri yang terintegrasi.')) !!}
                            </p>
                        </div>
                    </div>

                    <!-- SLIDE 2: Serah Terima -->
                    <div class="w-full flex-shrink-0 flex flex-col md:flex-row">
                        <div class="md:w-1/2 h-72 md:h-auto bg-gray-200 relative group">
                            <img src="{{ $tentang->foto_kolaborasi_serah_terima ? (str_starts_with($tentang->foto_kolaborasi_serah_terima, 'data:') ? $tentang->foto_kolaborasi_serah_terima : asset('storage/' . $tentang->foto_kolaborasi_serah_terima)) : asset('images/default-serah-terima.jpg') }}" alt="Serah Terima Sistem" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="md:w-1/2 p-8 md:p-12 flex flex-col justify-center bg-[#254261] text-white">
                            <div class="text-[#f7bd55] mb-2 font-bold uppercase tracking-wider text-xs flex items-center gap-2">
                                <i class="fas fa-handshake"></i> Implementasi & Serah Terima
                            </div>
                            <h3 class="text-3xl font-bold mb-4 leading-tight">Membangun Ekosistem Digital</h3>
                            <p class="text-gray-300 leading-relaxed text-sm">
                                {!! nl2br(e($tentang->teks_kolaborasi_serah_terima ?? 'Sistem ini dibuat bertujuan untuk mengoptimalkan proses bisnis dan manajemen layanan klien melalui digitalisasi terpusat. Momen serah terima ini menjadi tonggak sejarah kerja sama yang sukses, menghasilkan ekosistem digital yang modern, aman, dan siap beroperasi penuh untuk melayani klien Nusa Indo Technology.')) !!}
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Navigasi -->
                <button id="prev-btn" class="absolute left-0 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-[#f7bd55] text-white w-12 h-12 flex items-center justify-center rounded-r-xl transition-all duration-300 shadow-lg">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button id="next-btn" class="absolute right-0 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-[#f7bd55] text-white w-12 h-12 flex items-center justify-center rounded-l-xl transition-all duration-300 shadow-lg">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-3">
                    <button class="dot w-3 h-3 rounded-full bg-[#f7bd55] transition-all duration-300 scale-125" data-index="0"></button>
                    <button class="dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="1"></button>
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================================
         5. LOKASI & GOOGLE MAPS
    =============================================== -->
    <section id="kontak" class="py-16 md:py-20 bg-white border-t border-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="text-center mb-12">
                <span class="text-nusaYellow font-bold text-sm tracking-wider uppercase">Kunjungi Kami</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-nusaNavy mt-3">Lokasi Kantor Kami</h2>
                <div class="w-16 h-1.5 bg-nusaYellow mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch">
                <!-- Info Kontak Kotak Kiri -->
                <div class="bg-nusaNavy text-white p-8 md:p-10 rounded-3xl shadow-lg flex flex-col justify-center relative overflow-hidden">
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 border-4 border-white/5 rounded-full"></div>
                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#f5b73e_1px,transparent_1px)] [background-size:16px_16px]"></div>

                    <h3 class="text-2xl font-extrabold mb-8 text-white relative z-10 border-b border-white/10 pb-4">Hubungi Kami</h3>

                    <div class="flex items-start mb-6 relative z-10">
                        <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center shrink-0 mr-4">
                            <i class="fa-solid fa-location-dot text-nusaYellow text-lg"></i>
                        </div>
                        <div class="pt-1">
                            <h4 class="font-bold text-nusaYellow mb-1">Alamat</h4>
                            <p class="text-gray-300 text-sm leading-relaxed">{{ $tentang->alamat ?? 'Alamat belum diatur.' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start mb-6 relative z-10">
                        <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center shrink-0 mr-4">
                            <i class="fa-solid fa-phone text-nusaYellow text-lg"></i>
                        </div>
                        <div class="pt-1">
                            <h4 class="font-bold text-nusaYellow mb-1">Telepon</h4>
                            <p class="text-gray-300 text-sm">{{ $tentang->telepon ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start relative z-10">
                        <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center shrink-0 mr-4">
                            <i class="fa-solid fa-envelope text-nusaYellow text-lg"></i>
                        </div>
                        <div class="pt-1">
                            <h4 class="font-bold text-nusaYellow mb-1">Email</h4>
                            <p class="text-gray-300 text-sm">{{ $tentang->email ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Google Maps -->
                <div class="lg:col-span-2 rounded-3xl overflow-hidden shadow-lg h-[400px] lg:h-auto relative bg-gray-50 flex items-center justify-center border border-gray-200">
                    @if($tentang->gmaps_embed)
                        <iframe
                            src="{{ $tentang->gmaps_embed }}"
                            class="absolute top-0 left-0 w-full h-full border-0 grayscale hover:grayscale-0 transition-all duration-700"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    @else
                        <div class="text-gray-400 flex flex-col items-center gap-3">
                            <i class="fas fa-map-marked-alt text-5xl"></i>
                            <p>Peta belum diatur di Profil Perusahaan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Script Slider -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inner = document.getElementById('carousel-inner');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const dots = document.querySelectorAll('.dot');
            let currentIndex = 0;
            const totalSlides = 2;

            function updateCarousel() {
                if(!inner) return; // Mencegah error jika elemen tidak ditemukan
                inner.style.transform = `translateX(-${currentIndex * 100}%)`;
                dots.forEach((dot, index) => {
                    if (index === currentIndex) {
                        dot.classList.remove('bg-white/50');
                        dot.classList.add('bg-[#f7bd55]', 'scale-125');
                    } else {
                        dot.classList.remove('bg-[#f7bd55]', 'scale-125');
                        dot.classList.add('bg-white/50');
                    }
                });
            }

            if(nextBtn && prevBtn) {
                nextBtn.addEventListener('click', () => {
                    currentIndex = (currentIndex + 1) % totalSlides;
                    updateCarousel();
                });

                prevBtn.addEventListener('click', () => {
                    currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
                    updateCarousel();
                });
            }

            dots.forEach(dot => {
                dot.addEventListener('click', (e) => {
                    currentIndex = parseInt(e.target.getAttribute('data-index'));
                    updateCarousel();
                });
            });

            // Auto slide
            if(inner) {
                setInterval(() => {
                    currentIndex = (currentIndex + 1) % totalSlides;
                    updateCarousel();
                }, 6000);
            }
        });
    </script>
@endsection
