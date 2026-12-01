<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD &amp; E-Learning | SMP Negeri 2 Subang</title>

    <!-- Meta Description & SEO -->
    <meta name="description" content="Portal Resmi Sistem Informasi Akademik dan E-Learning Terpadu SMP Negeri 2 Subang, Kabupaten Kuningan, Jawa Barat.">
    <meta name="author" content="SMP Negeri 2 Subang">

    <!-- Editorial & Civic Typography (Crimson Pro + Public Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,500;0,600;0,700;1,500&family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F9FAF8] text-[#0F1E36] antialiased font-ui flex flex-col min-h-screen selection:bg-[#1D4ED8] selection:text-white">

    <!-- MOBILE NAVIGATION DRAWER (Top-Layer Modal Dialog + Scroll Snap) -->
    <dialog class="Drawer" id="mobile-drawer" aria-label="Menu navigasi">
        <div class="Drawer-scroller">
            <nav class="Drawer-sheet" aria-label="Navigasi seluler">
                <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b border-slate-200">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <img
                            src="{{ asset('images/logo-smpn2.png') }}"
                            alt=""
                            width="273"
                            height="294"
                            class="h-8 w-auto object-contain flex-shrink-0"
                        >
                        <div class="min-w-0">
                            <p class="font-editorial font-bold text-sm text-[#0F1E36] leading-tight truncate">SMP Negeri 2 Subang</p>
                            <p class="text-[11px] text-slate-600 truncate">NPSN {{ $stats['npsn'] ?? '20212952' }}</p>
                        </div>
                    </div>
                    <button
                        id="drawer-close"
                        type="button"
                        aria-label="Tutup menu"
                        autofocus
                        class="w-11 h-11 inline-flex items-center justify-center rounded-lg text-slate-700 hover:text-[#1D4ED8] hover:bg-blue-50 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D4ED8]"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <ul class="px-3 py-4 space-y-1 text-sm font-medium text-slate-700">
                    <li><a href="#beranda" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-blue-50 hover:text-[#1D4ED8] transition-colors">Beranda</a></li>
                    <li><a href="#sambutan" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-blue-50 hover:text-[#1D4ED8] transition-colors">Sambutan Pimpinan</a></li>
                    <li><a href="#data-pokok" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-blue-50 hover:text-[#1D4ED8] transition-colors">Data Pokok Sekolah</a></li>
                    <li><a href="#pengumuman" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-blue-50 hover:text-[#1D4ED8] transition-colors">Informasi &amp; Jadwal</a></li>
                    <li><a href="#layanan" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-blue-50 hover:text-[#1D4ED8] transition-colors">Layanan Akademik</a></li>
                    <li><a href="#kontak" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-blue-50 hover:text-[#1D4ED8] transition-colors">Alamat &amp; Kontak</a></li>
                </ul>

                <div class="p-4 border-t border-slate-200 bg-[#EFF6FF]/60 space-y-2.5">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 bg-[#1D4ED8] hover:bg-[#1E40AF] text-white rounded-lg text-sm font-semibold transition-colors">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 bg-[#1D4ED8] hover:bg-[#1E40AF] text-white rounded-lg text-sm font-semibold transition-colors">
                                Masuk ke SIAKAD
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 bg-white hover:bg-slate-50 text-[#0F1E36] border border-slate-300 rounded-lg text-sm font-semibold transition-colors">
                                    Daftar Siswa Baru
                                </a>
                            @endif
                        @endauth
                    @endif
                    <p class="text-[11px] text-slate-600 text-center">
                        T.A. {{ $stats['active_year']->name ?? '2026/2027' }} ({{ ($stats['active_year']?->semester ?? 'odd') == 'odd' ? 'Semester Ganjil' : 'Semester Genap' }})
                    </p>
                </div>
            </nav>
        </div>
    </dialog>

    <!-- 1. COMPACT INSTITUTIONAL HEADER -->
    <header class="bg-[#F9FAF8]/95 backdrop-blur-md border-b border-slate-200/90 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-2 sm:gap-4">

            <!-- Left: Mobile Drawer Trigger + Official Brand -->
            <div class="flex items-center gap-1.5 sm:gap-3 flex-1 min-w-0">
                <button
                    id="drawer-open"
                    type="button"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                    class="lg:hidden w-11 h-11 -ml-1.5 inline-flex items-center justify-center rounded-lg text-[#0F1E36] hover:bg-blue-50 hover:text-[#1D4ED8] flex-shrink-0 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D4ED8]"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                </button>

                <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                    <img
                        src="{{ asset('images/logo-smpn2.png') }}"
                        alt="Logo SMP Negeri 2 Subang"
                        width="273"
                        height="294"
                        class="h-9 sm:h-10 w-auto object-contain flex-shrink-0 transition-transform duration-200 group-hover:scale-105"
                    >
                    <div class="min-w-0">
                        <span class="block font-editorial font-bold text-base sm:text-lg text-[#0F1E36] leading-tight truncate group-hover:text-[#1D4ED8] transition-colors">
                            SMP Negeri 2 Subang
                        </span>
                        <span class="block text-[11px] sm:text-xs font-medium text-slate-600 leading-tight truncate">
                            Portal SIAKAD &middot; Disdikbud Kab. Kuningan
                        </span>
                    </div>
                </a>
            </div>

            <!-- Center: Desktop Navigation -->
            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6 text-sm font-medium text-slate-700 flex-shrink-0">
                <a href="#beranda" class="hover:text-[#1D4ED8] transition-colors py-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D4ED8] rounded">Beranda</a>
                <a href="#sambutan" class="hover:text-[#1D4ED8] transition-colors py-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D4ED8] rounded">Sambutan</a>
                <a href="#data-pokok" class="hover:text-[#1D4ED8] transition-colors py-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D4ED8] rounded">Data Pokok</a>
                <a href="#pengumuman" class="hover:text-[#1D4ED8] transition-colors py-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D4ED8] rounded">Pengumuman</a>
                <a href="#layanan" class="hover:text-[#1D4ED8] transition-colors py-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D4ED8] rounded">Layanan</a>
                <a href="#kontak" class="hover:text-[#1D4ED8] transition-colors py-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D4ED8] rounded">Kontak</a>
            </nav>

            <!-- Right: Portal Auth Actions -->
            <div class="flex items-center gap-2 flex-shrink-0">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-4 min-h-[40px] sm:min-h-[42px] bg-[#1D4ED8] hover:bg-[#1E40AF] text-white rounded-lg text-xs sm:text-sm font-semibold transition-colors whitespace-nowrap focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1D4ED8]">
                            <span>Dashboard</span>
                        </a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center justify-center px-3.5 min-h-[42px] text-slate-700 hover:text-[#1D4ED8] hover:bg-blue-50/70 rounded-lg text-sm font-semibold transition-colors whitespace-nowrap focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D4ED8]">
                                Daftar Siswa
                            </a>
                        @endif
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-4 min-h-[40px] sm:min-h-[42px] bg-[#1D4ED8] hover:bg-[#1E40AF] text-white rounded-lg text-xs sm:text-sm font-semibold shadow-sm transition-colors whitespace-nowrap focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1D4ED8]">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                            </svg>
                            <span>Masuk</span>
                        </a>
                    @endauth
                @endif
            </div>

        </div>
    </header>

    <main class="flex-1">

        <!-- 2. EDITORIAL HERO & AUTHENTIC CAMPUS SHOWCASE -->
        <section id="beranda" class="scroll-mt-20 relative overflow-hidden bg-[#F9FAF8] pt-6 pb-10 sm:pt-10 sm:pb-14 lg:pt-14 lg:pb-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Subtle Live Civic Metadata Line -->
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600 pb-5 sm:pb-7 border-b border-slate-200/80">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#1E40AF]">
                        <span class="w-2 h-2 rounded-full bg-[#1D4ED8]" aria-hidden="true"></span>
                        T.A. {{ $stats['active_year']->name ?? '2026/2027' }} ({{ ($stats['active_year']?->semester ?? 'odd') == 'odd' ? 'Semester Ganjil' : 'Semester Genap' }})
                    </span>
                    <span class="text-slate-300" aria-hidden="true">/</span>
                    <span>NPSN <strong class="font-semibold text-[#0F1E36] tabular-nums">{{ $stats['npsn'] ?? '20212952' }}</strong></span>
                    <span class="text-slate-300" aria-hidden="true">/</span>
                    <span>Akreditasi <strong class="font-semibold text-[#B45309]">{{ $stats['accreditation'] ?? 'A (Unggul)' }}</strong></span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center pt-6 sm:pt-8">

                    <!-- Left Editorial Narrative & Direct Portal Entry (7 Cols) -->
                    <div class="lg:col-span-7 space-y-5 hero-stagger-1">
                        <h1 class="font-editorial font-bold text-3xl sm:text-5xl lg:text-[3.35rem] text-[#0F1E36] leading-[1.08] tracking-tight">
                            Sistem Informasi Akademik &amp; E-Learning SMP Negeri 2 Subang
                        </h1>

                        <p class="text-sm sm:text-base text-slate-700 leading-relaxed max-w-xl">
                            Platform terpadu pelayanan belajar mengajar untuk memantau presensi harian, mengelola jadwal pelajaran, mendistribusikan bahan ajar, dan mengakses capaian nilai siswa secara resmi.
                        </p>

                        <!-- Primary & Secondary Actions -->
                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center gap-2 px-6 min-h-[44px] bg-[#1D4ED8] hover:bg-[#1E40AF] text-white rounded-lg text-sm font-semibold shadow-sm transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1D4ED8]">
                                    <span>Buka Dashboard SIAKAD</span>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-6 min-h-[44px] bg-[#1D4ED8] hover:bg-[#1E40AF] text-white rounded-lg text-sm font-semibold shadow-sm transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1D4ED8]">
                                    <span>Masuk ke Portal SIAKAD</span>
                                </a>
                            @endauth

                            @if (Route::has('register'))
                                @guest
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 min-h-[44px] bg-white hover:bg-blue-50 text-[#0F1E36] border border-slate-300 hover:border-blue-300 rounded-lg text-sm font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D4ED8]">
                                        Pendaftaran Siswa Baru
                                    </a>
                                @endguest
                            @endif

                            <a href="#pengumuman" class="inline-flex items-center justify-center px-3 min-h-[44px] text-sm font-semibold text-[#1D4ED8] hover:text-[#1E40AF] underline-offset-4 hover:underline transition-colors">
                                Jadwal &amp; Informasi
                            </a>
                        </div>

                        <!-- Sleek Role Gateway Bar (Unified Container, No Generic Multi-Color Card Spam) -->
                        <div class="pt-3">
                            <p class="text-xs font-semibold text-slate-600 mb-2.5">
                                Akses sesuai peran akun:
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-3 bg-white border border-slate-200 rounded-xl divide-y sm:divide-y-0 sm:divide-x divide-slate-200 overflow-hidden shadow-sm">
                                <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-3.5 min-h-[44px] hover:bg-[#EFF6FF] transition-colors group focus-visible:outline focus-visible:outline-2 focus-visible:outline-inset focus-visible:outline-[#1D4ED8]">
                                    <span class="w-9 h-9 rounded-lg bg-blue-50 text-[#1D4ED8] border border-blue-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <span class="block text-sm font-bold text-[#0F1E36] group-hover:text-[#1D4ED8] transition-colors">Portal Siswa</span>
                                        <span class="block text-xs text-slate-600">Tugas &amp; nilai rapor</span>
                                    </div>
                                </a>

                                <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-3.5 min-h-[44px] hover:bg-[#EFF6FF] transition-colors group focus-visible:outline focus-visible:outline-2 focus-visible:outline-inset focus-visible:outline-[#1D4ED8]">
                                    <span class="w-9 h-9 rounded-lg bg-blue-50 text-[#1D4ED8] border border-blue-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <span class="block text-sm font-bold text-[#0F1E36] group-hover:text-[#1D4ED8] transition-colors">Portal Guru</span>
                                        <span class="block text-xs text-slate-600">Presensi &amp; olah nilai</span>
                                    </div>
                                </a>

                                <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-3.5 min-h-[44px] hover:bg-[#EFF6FF] transition-colors group focus-visible:outline focus-visible:outline-2 focus-visible:outline-inset focus-visible:outline-[#1D4ED8]">
                                    <span class="w-9 h-9 rounded-lg bg-blue-50 text-[#1D4ED8] border border-blue-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <span class="block text-sm font-bold text-[#0F1E36] group-hover:text-[#1D4ED8] transition-colors">Tata Usaha</span>
                                        <span class="block text-xs text-slate-600">Master rombel &amp; KBM</span>
                                    </div>
                                </a>
                            </div>

                            <p class="mt-3 text-xs text-slate-600 flex items-start gap-2 leading-relaxed">
                                <svg class="w-4 h-4 text-[#1D4ED8] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                                </svg>
                                <span>Masuk menggunakan <strong class="font-semibold text-[#0F1E36]">Username (NISN bagi Siswa, NIP bagi Guru)</strong> dan kata sandi resmi yang diterbitkan Bagian Tata Usaha SMPN 2 Subang.</span>
                            </p>
                        </div>
                    </div>

                    <!-- Right Authentic School Campus Frame (5 Cols) -->
                    <div class="lg:col-span-5 hero-stagger-2">
                        <figure class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                            <div class="relative bg-slate-100">
                                <img
                                    src="{{ asset('images/hero-school.jpg') }}"
                                    alt="Gedung kampus utama SMP Negeri 2 Subang di Kecamatan Subang, Kabupaten Kuningan"
                                    fetchpriority="high"
                                    width="1024"
                                    height="768"
                                    class="w-full aspect-[4/3] object-cover object-center"
                                >
                            </div>
                            <figcaption class="px-4 py-3.5 sm:px-5 border-t border-slate-100 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-[#0F1E36] leading-snug">Gedung Pembelajaran SMPN 2 Subang</p>
                                    <p class="text-xs text-slate-600 mt-0.5">Jl. Raya Pamulihan - Tangkolo, Kec. Subang, Kab. Kuningan</p>
                                </div>
                                <span class="text-xs font-semibold text-[#1E40AF] bg-blue-50 border border-blue-200 px-2.5 py-1 rounded-md flex-shrink-0">
                                    Sekolah Negeri
                                </span>
                            </figcaption>
                        </figure>
                    </div>

                </div>
            </div>
        </section>

        <!-- 3. PRAKATA PIMPINAN & DATA POKOK PENDIDIKAN (SOFT CIVIC BLUE WASH) -->
        <section id="sambutan" class="scroll-mt-20 bg-[#EFF6FF] border-y border-blue-200/80 py-10 sm:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                    <!-- Left: Principal Statement (Editorial Blockquote, 7 Cols) -->
                    <div class="lg:col-span-7">
                        <p class="text-xs font-semibold text-[#1E40AF] mb-2">
                            Prakata Pimpinan Satuan Pendidikan
                        </p>
                        <h2 class="font-editorial font-bold text-2xl sm:text-3xl text-[#0F1E36] leading-snug">
                            Mewujudkan tata kelola pendidikan yang transparan, akuntabel, dan berkarakter
                        </h2>

                        <blockquote class="mt-5 border-l-2 border-[#1D4ED8] pl-4 sm:pl-6 space-y-4">
                            <p class="text-sm sm:text-base text-slate-700 leading-relaxed max-w-prose">
                                &ldquo;{{ $stats['principal_speech'] ?? 'Penerapan Sistem Informasi Akademik (SIAKAD) ini merupakan langkah strategis SMP Negeri 2 Subang dalam mendigitalisasi layanan pendidikan. Melalui platform ini, kami memastikan keterbukaan informasi capaian belajar siswa, ketertiban administrasi mengajar dewan guru, serta kemudahan orang tua dalam mendampingi perkembangan putra-putrinya menuju insan yang cerdas dan berakhlak mulia.' }}&rdquo;
                            </p>

                            <footer class="pt-1 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="font-bold text-sm text-[#0F1E36]">{{ $stats['principal_name'] ?? 'Kepala Sekolah' }}</p>
                                    <p class="text-xs text-slate-600">SMP Negeri 2 Subang &middot; Disdikbud Kab. Kuningan</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 text-xs font-medium text-[#1E40AF]">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-blue-200">
                                        <svg class="w-3.5 h-3.5 text-[#1D4ED8]" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>Kurikulum Merdeka</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-blue-200">
                                        <svg class="w-3.5 h-3.5 text-[#1D4ED8]" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>Manajemen Berbasis Sekolah</span>
                                    </span>
                                </div>
                            </footer>
                        </blockquote>
                    </div>

                    <!-- Right: Official Dapodik Census Ledger (5 Cols) -->
                    <div id="data-pokok" class="scroll-mt-24 lg:col-span-5 bg-white border border-blue-200/90 rounded-2xl p-5 sm:p-6 shadow-sm">
                        <div class="flex items-baseline justify-between gap-2 pb-4 border-b border-slate-200">
                            <div>
                                <h2 class="font-editorial font-bold text-xl sm:text-2xl text-[#0F1E36]">Data Pokok Sekolah</h2>
                                <p class="text-xs text-slate-600 mt-0.5">Rekapitulasi operasional terverifikasi SIAKAD</p>
                            </div>
                            <span class="text-xs font-semibold text-[#1E40AF] flex-shrink-0">Dapodik</span>
                        </div>

                        <dl class="grid grid-cols-2 gap-x-5 gap-y-6 pt-5">
                            <div>
                                <dt class="text-xs font-semibold text-slate-700">Peserta Didik</dt>
                                <dd class="mt-1 font-editorial font-bold text-3xl sm:text-4xl text-[#1D4ED8] tabular-nums leading-none">
                                    {{ $stats['total_students'] ?? 648 }}
                                </dd>
                                <dd class="mt-1.5 text-xs text-slate-600">{{ $stats['students_label'] ?? 'Siswa aktif terdaftar' }}</dd>
                            </div>

                            <div>
                                <dt class="text-xs font-semibold text-slate-700">Tenaga Pendidik</dt>
                                <dd class="mt-1 font-editorial font-bold text-3xl sm:text-4xl text-[#1D4ED8] tabular-nums leading-none">
                                    {{ $stats['total_teachers'] ?? 38 }}
                                </dd>
                                <dd class="mt-1.5 text-xs text-slate-600">{{ $stats['teachers_label'] ?? 'Guru pengampu bersertifikasi' }}</dd>
                            </div>

                            <div class="pt-4 border-t border-slate-100">
                                <dt class="text-xs font-semibold text-slate-700">Rombel Kelas</dt>
                                <dd class="mt-1 font-editorial font-bold text-3xl sm:text-4xl text-[#1D4ED8] tabular-nums leading-none">
                                    {{ $stats['total_classes'] ?? 18 }}
                                </dd>
                                <dd class="mt-1.5 text-xs text-slate-600">{{ $stats['classes_label'] ?? 'Tingkat VII, VIII, dan IX' }}</dd>
                            </div>

                            <div class="pt-4 border-t border-slate-100">
                                <dt class="text-xs font-semibold text-slate-700">Mata Pelajaran</dt>
                                <dd class="mt-1 font-editorial font-bold text-3xl sm:text-4xl text-[#1D4ED8] tabular-nums leading-none">
                                    {{ $stats['total_subjects'] ?? 11 }}
                                </dd>
                                <dd class="mt-1.5 text-xs text-slate-600">{{ $stats['subjects_label'] ?? 'Kurikulum Nasional' }}</dd>
                            </div>
                        </dl>
                    </div>

                </div>
            </div>
        </section>

        <!-- 4. PAPAN INFORMASI & JAM PELAYANAN SEKOLAH -->
        <section id="pengumuman" class="scroll-mt-20 py-10 sm:py-16 bg-[#F9FAF8]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                    <!-- Left: Papan Informasi Akademik Terkini (Clean Hairline Rows, 7 Cols) -->
                    <div class="lg:col-span-7">
                        <div class="flex flex-wrap items-baseline justify-between gap-2 pb-4 border-b border-slate-300">
                            <div>
                                <h2 class="font-editorial font-bold text-2xl sm:text-3xl text-[#0F1E36]">
                                    Papan Informasi Akademik
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                                    Ketentuan resmi penyelenggaraan pembelajaran dan evaluasi berkala
                                </p>
                            </div>
                            <span class="text-xs font-semibold text-[#1E40AF] bg-blue-50 border border-blue-200 px-2.5 py-1 rounded-md">
                                T.A. {{ $stats['active_year']->name ?? '2026/2027' }} Aktif
                            </span>
                        </div>

                        <div class="divide-y divide-slate-200 border-b border-slate-200">
                            <article class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-4 items-baseline">
                                <div class="sm:col-span-3">
                                    <span class="inline-block text-xs font-semibold text-[#1D4ED8]">Edaran Sekolah</span>
                                </div>
                                <div class="sm:col-span-9">
                                    <h3 class="font-bold text-base text-[#0F1E36]">
                                        Kegiatan Belajar Mengajar Semester {{ ($stats['active_year']?->semester ?? 'odd') == 'odd' ? 'Ganjil' : 'Genap' }}
                                    </h3>
                                    <p class="text-sm text-slate-700 mt-1.5 leading-relaxed">
                                        KBM berlangsung pukul <strong class="font-semibold text-[#0F1E36]">07:00 - 14:00 WIB</strong> (Senin s/d Kamis) dan pukul <strong class="font-semibold text-[#0F1E36]">07:00 - 11:15 WIB</strong> (khusus Jumat). Peserta didik wajib hadir tepat waktu dengan ketertiban kehadiran minimum 85%.
                                    </p>
                                </div>
                            </article>

                            <article class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-4 items-baseline">
                                <div class="sm:col-span-3">
                                    <span class="inline-block text-xs font-semibold text-[#1D4ED8]">E-Learning</span>
                                </div>
                                <div class="sm:col-span-9">
                                    <h3 class="font-bold text-base text-[#0F1E36]">
                                        Pemanfaatan Bahan Ajar &amp; Pengumpulan Tugas Daring
                                    </h3>
                                    <p class="text-sm text-slate-700 mt-1.5 leading-relaxed">
                                        Materi pembelajaran berbasis dokumen (PDF) dan lembar penugasan diunggah langsung oleh guru mata pelajaran. Siswa dapat mengunggah pekerjaan sebelum tenggat waktu berakhir.
                                    </p>
                                </div>
                            </article>

                            <article class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-4 items-baseline">
                                <div class="sm:col-span-3">
                                    <span class="inline-block text-xs font-semibold text-[#1D4ED8]">Kurikulum</span>
                                </div>
                                <div class="sm:col-span-9">
                                    <h3 class="font-bold text-base text-[#0F1E36]">
                                        Transparansi Penilaian Harian, Formatif, dan Sumatif
                                    </h3>
                                    <p class="text-sm text-slate-700 mt-1.5 leading-relaxed">
                                        Perhitungan akumulasi nilai tugas, kehadiran, PTS, dan PAS diproses otomatis sesuai bobot persentase kurikulum yang berlaku di SMP Negeri 2 Subang.
                                    </p>
                                </div>
                            </article>
                        </div>
                    </div>

                    <!-- Right: Operational Hours + Helpdesk Card (5 Cols) -->
                    <div class="lg:col-span-5 space-y-5">
                        <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm">
                            <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-200">
                                <svg class="w-5 h-5 text-[#1D4ED8] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                                <h3 class="font-editorial font-bold text-xl text-[#0F1E36]">Jam Pelayanan &amp; KBM</h3>
                            </div>

                            <dl class="divide-y divide-slate-100 text-sm mt-1">
                                <div class="py-3 flex justify-between items-center gap-4">
                                    <dt class="font-medium text-slate-700">Senin s/d Kamis</dt>
                                    <dd class="font-semibold text-[#0F1E36] tabular-nums">07:00 - 14:00 WIB</dd>
                                </div>
                                <div class="py-3 flex justify-between items-center gap-4">
                                    <dt class="font-medium text-slate-700">Jumat</dt>
                                    <dd class="font-semibold text-[#0F1E36] tabular-nums">07:00 - 11:15 WIB</dd>
                                </div>
                                <div class="py-3 flex justify-between items-center gap-4">
                                    <dt class="font-medium text-slate-700">Layanan Tata Usaha</dt>
                                    <dd class="font-semibold text-[#0F1E36] tabular-nums">07:30 - 15:00 WIB</dd>
                                </div>
                                <div class="py-3 flex justify-between items-center gap-4">
                                    <dt class="font-medium text-slate-700">Sabtu &amp; Minggu</dt>
                                    <dd class="font-semibold text-red-700">Libur KBM</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="bg-[#1D4ED8] text-white rounded-2xl p-5 sm:p-6 shadow-sm">
                            <div class="flex items-center gap-2.5 pb-2.5 border-b border-blue-500/50">
                                <svg class="w-5 h-5 text-blue-100 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
                                </svg>
                                <h3 class="font-bold text-base text-white">Bantuan Akun &amp; Tata Usaha</h3>
                            </div>
                            <p class="text-sm text-blue-50 leading-relaxed mt-3 mb-4">
                                Siswa baru atau guru yang mengalami kendala masuk akun dapat menghubungi Ruang Tata Usaha Gedung Utama SMPN 2 Subang pada jam operasional.
                            </p>
                            <a href="{{ route('login') }}" class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 bg-white hover:bg-blue-50 text-[#1E40AF] rounded-lg text-sm font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                Buka Halaman Masuk Portal
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 5. VISI SEKOLAH & MODUL LAYANAN AKADEMIK -->
        <section id="layanan" class="scroll-mt-20 py-10 sm:py-16 bg-white border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12 sm:space-y-16">

                <!-- Visi Pendidikan (No Numbered SaaS Boxes) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <div class="lg:col-span-5 space-y-3">
                        <p class="text-xs font-semibold text-[#1E40AF]">Visi Sekolah</p>
                        <h2 class="font-editorial font-bold text-2xl sm:text-3xl text-[#0F1E36] leading-snug">
                            &ldquo;Terwujudnya Insan Berakhlak Mulia, Cerdas, Terampil, dan Berwawasan Lingkungan&rdquo;
                        </h2>
                        <p class="text-sm text-slate-700 leading-relaxed max-w-prose">
                            SMP Negeri 2 Subang berkomitmen mencetak generasi berintegritas tinggi, menguasai ilmu pengetahuan dan teknologi, serta berakar teguh pada budaya dan nilai Pancasila.
                        </p>
                    </div>

                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                        <div class="border-t-2 border-[#1D4ED8] pt-3">
                            <h3 class="font-bold text-base text-[#0F1E36]">Penguatan Karakter</h3>
                            <p class="text-sm text-slate-700 mt-1 leading-relaxed">
                                Membina keimanan, ketakwaan, serta pembiasaan budi pekerti luhur dalam keseharian KBM.
                            </p>
                        </div>

                        <div class="border-t-2 border-[#1D4ED8] pt-3">
                            <h3 class="font-bold text-base text-[#0F1E36]">Kecakapan Akademik</h3>
                            <p class="text-sm text-slate-700 mt-1 leading-relaxed">
                                Menyelenggarakan pembelajaran aktif, kritis, dan berbasis penguatan literasi serta numerasi.
                            </p>
                        </div>

                        <div class="border-t-2 border-slate-300 pt-3">
                            <h3 class="font-bold text-base text-[#0F1E36]">Transformasi Digital</h3>
                            <p class="text-sm text-slate-700 mt-1 leading-relaxed">
                                Mengintegrasikan teknologi informasi dalam KBM, presensi daring, dan pengelolaan nilai rapor.
                            </p>
                        </div>

                        <div class="border-t-2 border-slate-300 pt-3">
                            <h3 class="font-bold text-base text-[#0F1E36]">Pelestarian Lingkungan</h3>
                            <p class="text-sm text-slate-700 mt-1 leading-relaxed">
                                Mewujudkan lingkungan sekolah yang bersih, hijau, asri, dan mendukung kenyamanan belajar.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 4 Pilar Layanan Terpadu -->
                <div class="pt-10 sm:pt-12 border-t border-slate-200">
                    <div class="max-w-2xl mb-7 sm:mb-9">
                        <p class="text-xs font-semibold text-[#1E40AF]">Modul Terintegrasi</p>
                        <h2 class="font-editorial font-bold text-2xl sm:text-3xl text-[#0F1E36] mt-1">
                            Layanan Sistem Informasi Akademik
                        </h2>
                        <p class="text-sm text-slate-600 mt-1.5">
                            Fasilitas terpadu yang mendukung mutu tata kelola pendidikan di SMP Negeri 2 Subang
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-slate-200 border border-slate-200 rounded-2xl overflow-hidden">
                        <div class="p-5 sm:p-6 bg-[#F9FAF8]">
                            <span class="w-10 h-10 rounded-lg bg-blue-50 text-[#1D4ED8] border border-blue-100 inline-flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z"/>
                                </svg>
                            </span>
                            <h3 class="font-bold text-base text-[#0F1E36]">Administrasi Rombel</h3>
                            <p class="text-sm text-slate-700 mt-1.5 leading-relaxed">
                                Pengelolaan master data siswa, guru, pembagian rombongan belajar, dan penataan jadwal pelajaran resmi.
                            </p>
                        </div>

                        <div class="p-5 sm:p-6 bg-[#F9FAF8]">
                            <span class="w-10 h-10 rounded-lg bg-blue-50 text-[#1D4ED8] border border-blue-100 inline-flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                            </span>
                            <h3 class="font-bold text-base text-[#0F1E36]">Presensi Digital Harian</h3>
                            <p class="text-sm text-slate-700 mt-1.5 leading-relaxed">
                                Pencatatan sesi kehadiran siswa per mata pelajaran dengan rekapitulasi status Hadir, Sakit, Izin, dan Alpa.
                            </p>
                        </div>

                        <div class="p-5 sm:p-6 bg-[#F9FAF8]">
                            <span class="w-10 h-10 rounded-lg bg-blue-50 text-[#1D4ED8] border border-blue-100 inline-flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
                                </svg>
                            </span>
                            <h3 class="font-bold text-base text-[#0F1E36]">Buku Nilai &amp; Rapor</h3>
                            <p class="text-sm text-slate-700 mt-1.5 leading-relaxed">
                                Pengolahan komponen nilai Tugas, Harian, UTS, dan UAS dengan pembobotan persentase serta kalkulasi otomatis.
                            </p>
                        </div>

                        <div class="p-5 sm:p-6 bg-[#F9FAF8]">
                            <span class="w-10 h-10 rounded-lg bg-blue-50 text-[#1D4ED8] border border-blue-100 inline-flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                                </svg>
                            </span>
                            <h3 class="font-bold text-base text-[#0F1E36]">E-Learning &amp; Bahan Ajar</h3>
                            <p class="text-sm text-slate-700 mt-1.5 leading-relaxed">
                                Distribusi bahan ajar digital, penugasan berbatas tenggat waktu, serta umpan balik langsung dari guru mapel.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <!-- 6. OFFICIAL INSTITUTIONAL FOOTER -->
    <footer id="kontak" class="scroll-mt-20 bg-[#132A4A] text-slate-200 py-10 sm:py-12 border-t-4 border-[#1D4ED8] mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-8 border-b border-blue-900/70 text-xs sm:text-sm">

                <!-- Col 1: School Identity -->
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <img
                            src="{{ asset('images/logo-smpn2.png') }}"
                            alt="Logo SMP Negeri 2 Subang"
                            loading="lazy"
                            width="273"
                            height="294"
                            class="h-10 w-auto object-contain flex-shrink-0"
                        >
                        <div>
                            <span class="font-editorial font-bold text-white text-base block leading-tight">SMP Negeri 2 Subang</span>
                            <span class="text-blue-200 text-xs">Kabupaten Kuningan, Jawa Barat</span>
                        </div>
                    </div>
                    <p class="text-slate-300 text-xs leading-relaxed">
                        Portal Resmi Sistem Informasi Akademik dan E-Learning untuk peningkatan mutu tata kelola dan transparansi pendidikan sekolah.
                    </p>
                </div>

                <!-- Col 2: Alamat & Kontak -->
                <div class="space-y-2.5 text-xs">
                    <h2 class="font-semibold text-white text-sm">Alamat &amp; Kontak Resmi</h2>
                    <p class="leading-relaxed text-slate-300">
                        <strong class="text-white font-semibold">Kampus:</strong> {{ $stats['school_address'] ?? 'Jl. Raya Pamulihan - Tangkolo, Kec. Subang, Kab. Kuningan' }}<br>
                        <strong class="text-white font-semibold">Email TU:</strong> {{ $stats['school_email'] ?? 'tu@smpn2subang.sch.id' }}<br>
                        <strong class="text-white font-semibold">Helpdesk:</strong> {{ $stats['school_phone'] ?? '(0232) 8892-SMPN2' }}
                    </p>
                </div>

                <!-- Col 3: Identitas Pendidikan -->
                <div class="space-y-2.5 text-xs">
                    <h2 class="font-semibold text-white text-sm">Identitas Satuan Pendidikan</h2>
                    <p class="leading-relaxed text-slate-300">
                        <strong class="text-white font-semibold">NPSN:</strong> {{ $stats['npsn'] ?? '20212952' }}<br>
                        <strong class="text-white font-semibold">Bentuk Pendidikan:</strong> SMP Negeri<br>
                        <strong class="text-white font-semibold">Status:</strong> Terakreditasi {{ $stats['accreditation'] ?? 'A (Unggul)' }}<br>
                        <strong class="text-white font-semibold">Naungan:</strong> Disdikbud Kabupaten Kuningan
                    </p>
                </div>

                <!-- Col 4: Tautan Kedinasan -->
                <div class="space-y-2.5 text-xs">
                    <h2 class="font-semibold text-white text-sm">Tautan Kedinasan Terkait</h2>
                    <ul class="space-y-2 text-slate-300">
                        <li>
                            <a href="https://kemdikbud.go.id" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                                <span>Kemendikbudristek RI</span>
                                <span class="sr-only">(buka di tab baru)</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://dapo.kemdikbud.go.id" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                                <span>Portal Dapodikdasmen</span>
                                <span class="sr-only">(buka di tab baru)</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://kuningankab.go.id" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                                <span>Pemerintah Kab. Kuningan</span>
                                <span class="sr-only">(buka di tab baru)</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://disdikbud.kuningankab.go.id" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                                <span>Disdikbud Kab. Kuningan</span>
                                <span class="sr-only">(buka di tab baru)</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Copyright Strip -->
            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-400 gap-2 text-center sm:text-left">
                <p>&copy; {{ date('Y') }} SMP Negeri 2 Subang, Kabupaten Kuningan. Hak cipta dilindungi.</p>
                <p>Dikelola oleh Tim TIK &amp; Bagian Tata Usaha SMPN 2 Subang</p>
            </div>
        </div>
    </footer>

    <!-- Navigation Drawer Controller -->
    <script>
        (() => {
            const drawer = document.getElementById('mobile-drawer');
            const openBtn = document.getElementById('drawer-open');
            const closeBtn = document.getElementById('drawer-close');
            if (!drawer || !openBtn || !closeBtn) return;

            const scroller = drawer.querySelector('.Drawer-scroller');
            const sheet = drawer.querySelector('.Drawer-sheet');
            if (!scroller || !sheet) return;

            async function openDrawer() {
                drawer.showModal();
                if (!CSS.supports('scroll-initial-target', 'nearest')) {
                    scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'instant' });
                    await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
                }
                scroller.scrollTo({ left: 0, behavior: 'auto' });
            }

            function closeDrawer() {
                scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'auto' });
            }

            function onDrawerOpened() {
                openBtn.setAttribute('aria-expanded', 'true');
            }

            function onDrawerClosed() {
                if (drawer.open) drawer.close();
                openBtn.setAttribute('aria-expanded', 'false');
            }

            const visibleThreshold = 1 / Math.max(window.innerWidth, 1);
            const observer = new IntersectionObserver(
                (entries) => {
                    const entry = entries.at(-1);
                    if (!entry) return;
                    if (entry.intersectionRatio < visibleThreshold) onDrawerClosed();
                    if (entry.intersectionRatio === 1) onDrawerOpened();
                },
                { root: drawer, threshold: [visibleThreshold, 1] }
            );
            observer.observe(sheet);

            if (!CSS.supports('animation-timeline: scroll()')) {
                scroller.addEventListener('scroll', () => {
                    const width = sheet.offsetWidth || 1;
                    const ratio = Math.max(0, Math.min(1, 1 - scroller.scrollLeft / width));
                    drawer.style.setProperty('--drawer-backdrop', String(ratio));
                }, { passive: true });
            }

            openBtn.addEventListener('click', openDrawer);
            closeBtn.addEventListener('click', closeDrawer);

            drawer.addEventListener('click', (event) => {
                if (!sheet.contains(event.target)) closeDrawer();
            });

            drawer.addEventListener('cancel', (event) => {
                if (event.cancelable) {
                    event.preventDefault();
                    closeDrawer();
                }
            });

            sheet.querySelectorAll('a[href^="#"]').forEach((link) => {
                link.addEventListener('click', (event) => {
                    const targetId = link.getAttribute('href');
                    const target = targetId ? document.querySelector(targetId) : null;
                    if (!target) return;
                    event.preventDefault();
                    drawer.addEventListener('close', () => {
                        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        target.scrollIntoView({ behavior: prefersReduced ? 'auto' : 'smooth' });
                    }, { once: true });
                    closeDrawer();
                });
            });
        })();
    </script>

</body>
</html>
