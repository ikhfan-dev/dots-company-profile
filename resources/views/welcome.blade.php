@php
    $addressLines = is_array($contactInfo['address'] ?? null) && count($contactInfo['address']) > 0
        ? $contactInfo['address']
        : [
            'TRIO Building',
            'Jl. Mampang Prapatan Raya No.17E-F',
            'RT.004/RW 006, Mampang Prapatan',
            'Jakarta Selatan 12790',
        ];

    $contactEmail = is_string($contactInfo['email'] ?? null) && $contactInfo['email'] !== ''
        ? $contactInfo['email']
        : 'marketing@dotscorporate.com';

    $contactPhones = is_array($contactInfo['phones'] ?? null) && count($contactInfo['phones']) > 0
        ? $contactInfo['phones']
        : ['+62 878-3811-3470', '+62 813-1538-8229'];

    $mapLabel = is_string($contactInfo['map_label'] ?? null) && $contactInfo['map_label'] !== ''
        ? $contactInfo['map_label']
        : 'TRIO Building, Mampang Prapatan, Jakarta Selatan';

    $mapUrl = is_string($contactInfo['map_url'] ?? null) && preg_match('/^https?:\/\//i', $contactInfo['map_url'])
        ? $contactInfo['map_url']
        : 'https://www.google.com/maps/search/?api=1&query=TRIO+Building+Jl+Mampang+Prapatan+Raya+No+17E-F+Jakarta+Selatan+12790';

    $featuredImageUrl = $featuredProject?->image_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($featuredProject->image_path)
        : null;

    $flagshipCapabilities = $capabilities->take(2);
    $ledgerCapabilities = $capabilities->slice(2);
    $aiSolutionsCount = $solutions->where('category', 'ai')->count();
    $iotSolutionsCount = $solutions->where('category', 'iot_automation')->count();
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PT. Digital Otentikasi Teknologi Semesta (DOTS) | Smart Innovation for a Connected World</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('dots-theme');
                if (saved === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen font-sans antialiased overflow-x-hidden bg-[var(--bg-canvas)] text-[var(--text-primary)]"
    x-data="{
        scrolled: false,
        langOpen: false,
        mobileMenu: false,
        dark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            try { localStorage.setItem('dots-theme', this.dark ? 'dark' : 'light'); } catch (e) {}
        }
    }"
    @scroll.window="scrolled = (window.scrollY > 40)"
    @keydown.escape.window="langOpen = false; mobileMenu = false"
>
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[120] focus:px-4 focus:py-3 focus:rounded-lg focus:bg-[var(--brand-primary)] focus:text-[var(--brand-on-primary)] focus:font-semibold">
        {{ $lang === 'id' ? 'Lompat ke konten utama' : 'Skip to main content' }}
    </a>

    @if(session('success'))
        <div
            role="status"
            aria-live="polite"
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 7000)"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="fixed top-24 right-4 sm:right-6 z-[100] max-w-md bg-[var(--bg-surface)] border-2 border-[var(--brand-primary)] rounded-xl p-4 shadow-lg flex items-start gap-3"
            style="display: none;"
        >
            <i data-lucide="check-circle" aria-hidden="true" class="w-5 h-5 text-[var(--brand-primary)] shrink-0 mt-0.5"></i>
            <div class="flex-grow">
                <p class="font-bold text-sm text-[var(--text-primary)] mb-0.5">
                    {{ $lang === 'id' ? 'Pesan Terkirim' : 'Message Sent' }}
                </p>
                <p class="text-xs text-[var(--text-secondary)] leading-relaxed">
                    {{ $lang === 'id' ? 'Terima kasih telah menghubungi DOTS. Tim kami akan merespons pesan Anda pada jam kerja.' : 'Thank you for contacting DOTS. Our team will respond to your inquiry during business hours.' }}
                </p>
            </div>
            <button
                type="button"
                @click="show = false"
                aria-label="{{ $lang === 'id' ? 'Tutup notifikasi' : 'Close notification' }}"
                class="min-h-[44px] min-w-[44px] -mt-2 -mr-2 flex items-center justify-center rounded-lg text-[var(--text-muted)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] active:scale-95 transition-colors"
            >
                <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    <header>
        <nav
            aria-label="{{ $lang === 'id' ? 'Navigasi Utama' : 'Main Navigation' }}"
            :class="scrolled ? 'bg-[var(--nav-scrolled)] backdrop-blur-md border-b border-[var(--border-subtle)]' : 'bg-[var(--bg-canvas)] border-b border-transparent'"
            class="fixed top-0 left-0 right-0 z-50 transition-colors duration-200"
        >
            <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-4">
                <a
                    href="#main-content"
                    @click.prevent="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="inline-flex items-center min-h-[44px] rounded-lg px-1 py-1.5"
                >
                    <img src="{{ asset('logo.svg') }}" alt="DOTS Logo" width="112" height="28" class="h-7 w-auto object-contain dark:hidden" />
                    <img src="{{ asset('logo-dark.svg') }}" alt="DOTS Logo" width="112" height="28" class="h-7 w-auto object-contain hidden dark:block" />
                </a>

                <div class="hidden lg:flex items-center gap-6">
                    <a href="#about" class="py-2 text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--brand-primary)] active:opacity-80 transition-colors">{{ $lang === 'id' ? 'Tentang' : 'About' }}</a>
                    <a href="#capabilities" class="py-2 text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--brand-primary)] active:opacity-80 transition-colors">{{ $lang === 'id' ? 'Kapabilitas' : 'Capabilities' }}</a>
                    <a href="#solutions" class="py-2 text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--brand-primary)] active:opacity-80 transition-colors">{{ $lang === 'id' ? 'Solusi' : 'Solutions' }}</a>
                    <a href="#portfolio" class="py-2 text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--brand-primary)] active:opacity-80 transition-colors">{{ $lang === 'id' ? 'Portofolio' : 'Portfolio' }}</a>
                    <a href="#platform" class="py-2 text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--brand-primary)] active:opacity-80 transition-colors">{{ $lang === 'id' ? 'Platform IoT' : 'IoT Platform' }}</a>
                    <a href="#contact" class="py-2 text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--brand-primary)] active:opacity-80 transition-colors">{{ $lang === 'id' ? 'Kontak' : 'Contact' }}</a>

                    <div class="flex items-center gap-2 pl-2 border-l border-[var(--border-subtle)]">
                        <button
                            type="button"
                            @click="toggleTheme()"
                            :aria-pressed="dark.toString()"
                            aria-label="{{ $lang === 'id' ? 'Ubah tema terang atau gelap' : 'Toggle light or dark theme' }}"
                            class="min-h-[44px] px-3 rounded-lg border border-[var(--border-control)] bg-[var(--bg-surface)] hover:bg-[var(--bg-subtle)] active:scale-95 text-xs font-semibold text-[var(--text-primary)] inline-flex items-center gap-2 transition-colors"
                        >
                            <span x-show="!dark">{{ $lang === 'id' ? 'Mode Gelap' : 'Dark' }}</span>
                            <span x-show="dark" style="display: none;">{{ $lang === 'id' ? 'Mode Terang' : 'Light' }}</span>
                        </button>

                        <div class="relative" @click.away="langOpen = false">
                            <button
                                type="button"
                                @click="langOpen = !langOpen"
                                :aria-expanded="langOpen.toString()"
                                aria-label="{{ $lang === 'id' ? 'Pilih Bahasa' : 'Select Language' }}"
                                class="min-h-[44px] px-3 rounded-lg border border-[var(--border-control)] bg-[var(--bg-surface)] hover:bg-[var(--bg-subtle)] active:scale-95 text-xs font-semibold text-[var(--text-primary)] inline-flex items-center gap-1.5 transition-colors"
                            >
                                <span>{{ strtoupper($lang) }}</span>
                                <i data-lucide="chevron-down" aria-hidden="true" class="w-3.5 h-3.5 transition-transform" :class="langOpen ? 'rotate-180' : ''"></i>
                            </button>

                            <div
                                x-show="langOpen"
                                x-transition
                                class="absolute right-0 mt-2 w-40 bg-[var(--bg-surface)] border border-[var(--border-control)] rounded-xl shadow-lg overflow-hidden z-50"
                                style="display: none;"
                            >
                                <a href="{{ route('lang.switch', 'en') }}" class="min-h-[44px] w-full flex items-center justify-between px-4 py-2.5 text-sm transition-colors {{ $lang === 'en' ? 'bg-[var(--bg-subtle)] text-[var(--brand-primary)] font-semibold' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}">
                                    <span>English (EN)</span>
                                </a>
                                <a href="{{ route('lang.switch', 'id') }}" class="min-h-[44px] w-full flex items-center justify-between px-4 py-2.5 text-sm transition-colors {{ $lang === 'id' ? 'bg-[var(--bg-subtle)] text-[var(--brand-primary)] font-semibold' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}">
                                    <span>Indonesia (ID)</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:hidden flex items-center gap-2">
                    <button
                        type="button"
                        @click="toggleTheme()"
                        :aria-pressed="dark.toString()"
                        aria-label="{{ $lang === 'id' ? 'Ubah tema terang atau gelap' : 'Toggle light or dark theme' }}"
                        class="min-h-[44px] min-w-[44px] px-3 rounded-lg border border-[var(--border-control)] bg-[var(--bg-surface)] text-xs font-semibold text-[var(--text-primary)] inline-flex items-center justify-center"
                    >
                        <span x-show="!dark">{{ $lang === 'id' ? 'Gelap' : 'Dark' }}</span>
                        <span x-show="dark" style="display: none;">{{ $lang === 'id' ? 'Terang' : 'Light' }}</span>
                    </button>
                    <a
                        href="{{ route('lang.switch', $lang === 'en' ? 'id' : 'en') }}"
                        aria-label="{{ $lang === 'id' ? 'Ganti bahasa ke Inggris' : 'Switch language to Indonesian' }}"
                        class="min-h-[44px] min-w-[44px] px-3 rounded-lg border border-[var(--border-control)] bg-[var(--bg-surface)] text-xs font-semibold text-[var(--text-primary)] inline-flex items-center justify-center"
                    >
                        {{ strtoupper($lang) }}
                    </a>
                    <button
                        type="button"
                        @click="mobileMenu = !mobileMenu"
                        :aria-expanded="mobileMenu.toString()"
                        aria-label="{{ $lang === 'id' ? 'Buka menu navigasi' : 'Toggle navigation menu' }}"
                        class="min-h-[44px] px-3 rounded-lg border border-[var(--border-control)] bg-[var(--bg-surface)] text-xs font-semibold text-[var(--text-primary)] inline-flex items-center gap-1.5"
                    >
                        <i data-lucide="menu" aria-hidden="true" class="w-4 h-4"></i>
                        <span x-text="mobileMenu ? '{{ $lang === 'id' ? 'Tutup' : 'Close' }}' : 'Menu'">Menu</span>
                    </button>
                </div>
            </div>

            <div
                x-show="mobileMenu"
                x-transition
                class="lg:hidden bg-[var(--bg-surface)] border-b border-[var(--border-control)] px-4 sm:px-6 py-4 flex flex-col gap-1"
                style="display: none;"
            >
                <a href="#about" @click="mobileMenu = false" class="min-h-[44px] flex items-center px-3 rounded-lg text-sm font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]">{{ $lang === 'id' ? 'Tentang' : 'About' }}</a>
                <a href="#capabilities" @click="mobileMenu = false" class="min-h-[44px] flex items-center px-3 rounded-lg text-sm font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]">{{ $lang === 'id' ? 'Kapabilitas' : 'Capabilities' }}</a>
                <a href="#solutions" @click="mobileMenu = false" class="min-h-[44px] flex items-center px-3 rounded-lg text-sm font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]">{{ $lang === 'id' ? 'Solusi' : 'Solutions' }}</a>
                <a href="#portfolio" @click="mobileMenu = false" class="min-h-[44px] flex items-center px-3 rounded-lg text-sm font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]">{{ $lang === 'id' ? 'Portofolio' : 'Portfolio' }}</a>
                <a href="#platform" @click="mobileMenu = false" class="min-h-[44px] flex items-center px-3 rounded-lg text-sm font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]">{{ $lang === 'id' ? 'Platform IoT' : 'IoT Platform' }}</a>
                <a href="#contact" @click="mobileMenu = false" class="min-h-[44px] flex items-center px-3 rounded-lg text-sm font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]">{{ $lang === 'id' ? 'Kontak' : 'Contact' }}</a>
            </div>
        </nav>
    </header>

    <main id="main-content" class="pt-20">
        <!-- Asymmetric Hero Section -->
        <section class="py-14 md:py-24 border-b border-[var(--border-subtle)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                    <div class="lg:col-span-7">
                        <p class="text-sm font-semibold text-[var(--accent-signal)] mb-4">
                            {{ $heroSetting['badge'][$lang] ?? 'PT. Digital Otentikasi Teknologi Semesta (DOTS)' }}
                        </p>
                        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-[var(--text-primary)] tracking-tight leading-[1.1] mb-6">
                            {{ $heroSetting['headline1'][$lang] ?? ($lang === 'id' ? 'Inovasi Cerdas untuk' : 'Smart Innovation for') }}
                            <span class="block text-[var(--brand-primary)]">
                                {{ $heroSetting['headline2'][$lang] ?? ($lang === 'id' ? 'Dunia yang Terkoneksi' : 'a Connected World') }}
                            </span>
                        </h1>

                        <p class="text-base sm:text-lg text-[var(--text-secondary)] leading-relaxed max-w-2xl mb-8">
                            {{ $heroSetting['desc'][$lang] ?? ($lang === 'id' ? 'DOTS mengembangkan sistem IoT, otomasi, dan AI vision untuk meningkatkan efisiensi bisnis dan keamanan pada properti korporat, operasional parkir, manufaktur, pertanian, hingga smart city.' : 'DOTS develops IoT, automation, and AI vision systems that improve business efficiency and security across corporate properties, parking operations, manufacturing, farming, and smart cities.') }}
                        </p>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <a
                                href="#solutions"
                                class="min-h-[48px] px-7 py-3.5 rounded-lg bg-[var(--brand-primary)] hover:bg-[var(--brand-primary-hover)] active:scale-[0.99] text-[var(--brand-on-primary)] font-semibold text-sm inline-flex items-center justify-center transition-colors"
                            >
                                {{ $heroSetting['primary'][$lang] ?? ($lang === 'id' ? 'Lihat Daftar Solusi' : 'View All Solutions') }}
                            </a>

                            <a
                                href="#contact"
                                class="min-h-[48px] px-7 py-3.5 rounded-lg border-2 border-[var(--border-control)] hover:border-[var(--brand-primary)] hover:bg-[var(--bg-subtle)] active:scale-[0.99] text-[var(--text-primary)] font-semibold text-sm inline-flex items-center justify-center transition-colors"
                            >
                                {{ $heroSetting['secondary'][$lang] ?? ($lang === 'id' ? 'Jadwalkan Konsultasi' : 'Schedule a Consultation') }}
                            </a>
                        </div>
                    </div>

                    <aside class="lg:col-span-5 bg-[var(--bg-surface)] border border-[var(--border-control)] rounded-2xl p-6 sm:p-7">
                        <div class="flex items-center justify-between border-b border-[var(--border-subtle)] pb-4 mb-5">
                            <p class="text-sm font-bold text-[var(--text-primary)]">
                                {{ $lang === 'id' ? '4 Pilar Kapabilitas DOTS' : '4 Core Capability Pillars' }}
                            </p>
                            <span class="text-xs font-semibold text-[var(--accent-signal)]">DOTS</span>
                        </div>

                        <ul class="divide-y divide-[var(--border-subtle)]">
                            <li class="py-3 first:pt-0 flex items-baseline gap-3">
                                <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">01</span>
                                <div>
                                    <p class="text-sm font-semibold text-[var(--text-primary)]">AI Engine</p>
                                    <p class="text-xs text-[var(--text-muted)] mt-0.5">{{ $lang === 'id' ? 'ANPR, OCR & Kode Kontainer, Vehicle Detection, Face Recognition, Object Detection (Pabrik & Tambang).' : 'ANPR, OCR & Container Codes, Vehicle Detection, Face Recognition, Object Detection (Factory & Mining).' }}</p>
                                </div>
                            </li>
                            <li class="py-3 flex items-baseline gap-3">
                                <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">02</span>
                                <div>
                                    <p class="text-sm font-semibold text-[var(--text-primary)]">{{ $lang === 'id' ? 'Integrasi IoT (DotsThing)' : 'IoT Integration (DotsThing)' }}</p>
                                    <p class="text-xs text-[var(--text-muted)] mt-0.5">{{ $lang === 'id' ? 'Perangkat sensor, konektivitas Wi-Fi/Zigbee/seluler, gateway, local/cloud server untuk Industrial IoT & Smart Farming.' : 'Field sensors, Wi-Fi/Zigbee/cellular links, gateways, local/cloud servers for Industrial IoT & Smart Farming.' }}</p>
                                </div>
                            </li>
                            <li class="py-3 flex items-baseline gap-3">
                                <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">03</span>
                                <div>
                                    <p class="text-sm font-semibold text-[var(--text-primary)]">{{ $lang === 'id' ? 'Solusi Otomasi' : 'Automation Solutions' }}</p>
                                    <p class="text-xs text-[var(--text-muted)] mt-0.5">{{ $lang === 'id' ? 'Otomasi proses end-to-end mulai dari robotika manufaktur hingga infrastruktur smart city.' : 'End-to-end workflow automation spanning manufacturing robotics to smart city operations.' }}</p>
                                </div>
                            </li>
                            <li class="py-3 last:pb-0 flex items-baseline gap-3">
                                <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">04</span>
                                <div>
                                    <p class="text-sm font-semibold text-[var(--text-primary)]">{{ $lang === 'id' ? 'Layanan Konsultasi' : 'Consultancy Services' }}</p>
                                    <p class="text-xs text-[var(--text-muted)] mt-0.5">{{ $lang === 'id' ? 'Perancangan strategi implementasi IoT dan otomasi yang selaras dengan target bisnis klien.' : 'Tailored implementation strategies for IoT and automation aligned with client business goals.' }}</p>
                                </div>
                            </li>
                        </ul>
                    </aside>
                </div>
            </div>
        </section>

        <!-- About & Official 4 Mission Points -->
        <section id="about" class="py-14 md:py-24 bg-[var(--bg-subtle)] border-b border-[var(--border-subtle)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
                    <div class="lg:col-span-5">
                        <p class="text-sm font-semibold text-[var(--accent-signal)] mb-2">
                            {{ $lang === 'id' ? 'Tentang Perusahaan & Misi Kami' : 'Our Company & Mission' }}
                        </p>
                        <h2 class="text-2xl sm:text-4xl font-bold text-[var(--text-primary)] mb-5 leading-tight">
                            {{ $lang === 'id' ? 'Sistem IoT, Otomasi, dan AI untuk Efisiensi & Keamanan Bisnis' : 'IoT, Automation, and AI Systems for Business Efficiency & Security' }}
                        </h2>
                        <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed mb-4">
                            {{ $lang === 'id' ? 'PT. Digital Otentikasi Teknologi Semesta (DOTS) berfokus pada pengembangan sistem Internet of Things (IoT), otomasi, serta ekspansi Kecerdasan Buatan (AI) untuk meningkatkan efisiensi dan keamanan operasional.' : 'PT. Digital Otentikasi Teknologi Semesta (DOTS) specializes in developing Internet of Things (IoT), automation, and Artificial Intelligence (AI) systems focused on business efficiency and security.' }}
                        </p>
                        <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed mb-6">
                            {{ $lang === 'id' ? 'DOTS didirikan dengan visi mengintegrasikan teknologi ke dalam operasional sehari-hari, menghadirkan solusi praktis dan andal yang dikerjakan oleh tim profesional berpengalaman.' : 'Founded with the vision of integrating practical technology into daily operations, our team delivers reliable systems adapted to evolving industrial and commercial requirements.' }}
                        </p>

                        @if(is_array($aboutStats[$lang] ?? null) && count($aboutStats[$lang]) > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 pt-6 border-t border-[var(--border-subtle)]">
                                @foreach($aboutStats[$lang] as $s)
                                    <div>
                                        <p class="text-2xl sm:text-3xl font-extrabold text-[var(--brand-primary)] tabular-nums">{{ $s['value'] ?? '' }}</p>
                                        <p class="text-xs text-[var(--text-muted)] mt-1">{{ $s['label'] ?? '' }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="lg:col-span-7 divide-y divide-[var(--border-subtle)] border-t border-b border-[var(--border-subtle)]">
                        @foreach($pillars as $index => $p)
                            <div class="py-6 flex items-start gap-5">
                                <span class="text-sm font-bold text-[var(--brand-primary)] tabular-nums shrink-0 pt-0.5">
                                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <div>
                                    <h3 class="text-base sm:text-lg font-bold text-[var(--text-primary)] mb-1.5">{{ $p->getTranslation('title', $lang) }}</h3>
                                    <p class="text-sm text-[var(--text-secondary)] leading-relaxed">{{ $p->getTranslation('description', $lang) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- Core Capabilities: Flagship 2-Up + Specification Ledger -->
        <section id="capabilities" class="py-14 md:py-24 border-b border-[var(--border-subtle)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="max-w-2xl mb-10 md:mb-14">
                    <p class="text-sm font-semibold text-[var(--accent-signal)] mb-2">
                        {{ $lang === 'id' ? 'Kapabilitas Teknis' : 'Our Capabilities' }}
                    </p>
                    <h2 class="text-2xl sm:text-4xl font-bold text-[var(--text-primary)] mb-3">
                        {{ $lang === 'id' ? 'AI Engine, Integrasi IoT, Otomasi, dan Konsultasi' : 'AI Engine, IoT Integration, Automation, and Consultancy' }}
                    </h2>
                    <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed">
                        {{ $lang === 'id' ? 'Kemampuan inti DOTS mencakup solusi kamera berbasis AI, integrasi sensor dan platform IoT DotsThing, otomasi manufaktur hingga smart city, serta konsultasi implementasi.' : 'Core technical capabilities spanning camera-based AI systems, DotsThing IoT integration, manufacturing-to-smart-city automation, and implementation consultancy.' }}
                    </p>
                </div>

                @if($capabilities->isEmpty())
                    <div class="rounded-xl border border-[var(--border-control)] bg-[var(--bg-surface)] p-8 text-center">
                        <p class="text-base font-semibold text-[var(--text-primary)] mb-2">
                            {{ $lang === 'id' ? 'Belum ada kapabilitas teknis yang dipublikasikan.' : 'No technical capabilities are published yet.' }}
                        </p>
                        <p class="text-sm text-[var(--text-secondary)] mb-5">
                            {{ $lang === 'id' ? 'Hubungi tim konsultan DOTS untuk mendapatkan dokumen spesifikasi teknis terbaru.' : 'Contact the DOTS engineering team to request the current technical specification sheet.' }}
                        </p>
                        <a href="#contact" class="min-h-[44px] inline-flex items-center px-5 py-2.5 rounded-lg bg-[var(--brand-primary)] text-[var(--brand-on-primary)] text-sm font-semibold">
                            {{ $lang === 'id' ? 'Minta Dokumen Teknis' : 'Request Technical Sheet' }}
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                        @foreach($flagshipCapabilities as $index => $cap)
                            <article class="bg-[var(--bg-surface)] border-2 border-[var(--border-control)] rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-3 mb-4">
                                        <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">
                                            {{ $cap->getTranslation('badge', $lang) ?: ($lang === 'id' ? 'Kapabilitas Utama' : 'Core Capability') }} · 0{{ $index + 1 }}
                                        </span>
                                        <i data-lucide="{{ $cap->icon ?? 'cpu' }}" aria-hidden="true" class="w-5 h-5 text-[var(--brand-primary)]"></i>
                                    </div>
                                    <h3 class="text-lg sm:text-xl font-bold text-[var(--text-primary)] mb-3 leading-snug">
                                        {{ $cap->getTranslation('title', $lang) }}
                                    </h3>
                                    <p class="text-sm text-[var(--text-secondary)] leading-relaxed">
                                        {{ $cap->getTranslation('description', $lang) }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($ledgerCapabilities->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 border-t border-[var(--border-subtle)]">
                            @foreach($ledgerCapabilities as $index => $cap)
                                <article class="py-6 border-b border-[var(--border-subtle)] flex items-start gap-4">
                                    <span class="text-xs font-bold text-[var(--text-muted)] tabular-nums pt-1 shrink-0">
                                        {{ str_pad((string) ($index + 3), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <div>
                                        <p class="text-xs font-semibold text-[var(--brand-primary)] mb-0.5">
                                            {{ $cap->getTranslation('badge', $lang) }}
                                        </p>
                                        <h3 class="text-base font-bold text-[var(--text-primary)] mb-1.5 leading-snug">
                                            {{ $cap->getTranslation('title', $lang) }}
                                        </h3>
                                        <p class="text-sm text-[var(--text-secondary)] leading-relaxed">
                                            {{ $cap->getTranslation('description', $lang) }}
                                        </p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>
        </section>

        <!-- Official 16 Solutions Catalog (AI & IoT/Automation) -->
        <section id="solutions" class="py-14 md:py-24 bg-[var(--bg-subtle)] border-b border-[var(--border-subtle)]" x-data="{ category: 'all' }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                    <div class="max-w-xl">
                        <p class="text-sm font-semibold text-[var(--accent-signal)] mb-2">
                            {{ $lang === 'id' ? 'Katalog Solusi Resmi' : 'Our Solutions' }}
                        </p>
                        <h2 class="text-2xl sm:text-4xl font-bold text-[var(--text-primary)] mb-2">
                            {{ $lang === 'id' ? 'Solusi AI serta IoT & Otomasi' : 'AI and IoT & Automation Solutions' }}
                        </h2>
                        <p class="text-sm text-[var(--text-secondary)]">
                            {{ $lang === 'id' ? 'Saring berdasarkan kategori AI atau IoT & Otomasi untuk melihat seluruh lini solusi yang disediakan DOTS.' : 'Filter by AI or IoT & Automation to review the complete DOTS solution catalog.' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="{{ $lang === 'id' ? 'Filter Kategori Solusi' : 'Solution Category Filter' }}">
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(category === 'all').toString()"
                            @click="category = 'all'"
                            :class="category === 'all' ? 'bg-[var(--brand-primary)] text-[var(--brand-on-primary)] border-[var(--brand-primary)] font-semibold' : 'bg-[var(--bg-surface)] text-[var(--text-primary)] border-[var(--border-control)] hover:bg-[var(--bg-canvas)]'"
                            class="min-h-[44px] px-4 py-2.5 rounded-lg border text-xs sm:text-sm transition-colors"
                        >
                            {{ $lang === 'id' ? 'Semua' : 'All' }} ({{ $solutions->count() }})
                        </button>
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(category === 'ai').toString()"
                            @click="category = 'ai'"
                            :class="category === 'ai' ? 'bg-[var(--brand-primary)] text-[var(--brand-on-primary)] border-[var(--brand-primary)] font-semibold' : 'bg-[var(--bg-surface)] text-[var(--text-primary)] border-[var(--border-control)] hover:bg-[var(--bg-canvas)]'"
                            class="min-h-[44px] px-4 py-2.5 rounded-lg border text-xs sm:text-sm transition-colors"
                        >
                            AI ({{ $aiSolutionsCount }})
                        </button>
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(category === 'iot_automation').toString()"
                            @click="category = 'iot_automation'"
                            :class="category === 'iot_automation' ? 'bg-[var(--brand-primary)] text-[var(--brand-on-primary)] border-[var(--brand-primary)] font-semibold' : 'bg-[var(--bg-surface)] text-[var(--text-primary)] border-[var(--border-control)] hover:bg-[var(--bg-canvas)]'"
                            class="min-h-[44px] px-4 py-2.5 rounded-lg border text-xs sm:text-sm transition-colors"
                        >
                            {{ $lang === 'id' ? 'IoT & Otomasi' : 'IoT & Automation' }} ({{ $iotSolutionsCount }})
                        </button>
                    </div>
                </div>

                @if($solutions->isEmpty())
                    <div class="rounded-xl border border-[var(--border-control)] bg-[var(--bg-surface)] p-8 text-center">
                        <p class="text-base font-semibold text-[var(--text-primary)] mb-2">
                            {{ $lang === 'id' ? 'Katalog solusi belum dipublikasikan.' : 'No solutions are published yet.' }}
                        </p>
                        <p class="text-sm text-[var(--text-secondary)]">
                            {{ $lang === 'id' ? 'Tambahkan daftar solusi AI dan IoT melalui CMS atau hubungi tim DOTS.' : 'Publish AI and IoT solutions in the CMS or contact the DOTS team directly.' }}
                        </p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach($solutions as $solution)
                            <article
                                x-show="category === 'all' || category === '{{ $solution->category }}'"
                                class="bg-[var(--bg-surface)] border border-[var(--border-control)] rounded-xl p-5 flex flex-col justify-between"
                            >
                                <div>
                                    <p class="text-xs font-semibold text-[var(--brand-primary)] mb-2">
                                        {{ $solution->category === 'ai' ? 'AI' : ($lang === 'id' ? 'IoT & Otomasi' : 'IoT & Automation') }}
                                    </p>
                                    <h3 class="text-sm sm:text-base font-bold text-[var(--text-primary)] mb-2 leading-snug">
                                        {{ $solution->getTranslation('title', $lang) }}
                                    </h3>
                                    <p class="text-xs text-[var(--text-secondary)] leading-relaxed">
                                        {{ $solution->getTranslation('description', $lang) }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- Interactive Core Operational Workflows -->
        <section id="brochure-workflows" class="py-14 md:py-24 border-b border-[var(--border-subtle)]" x-data="{ tab: 'ev' }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
                    <div class="max-w-xl">
                        <p class="text-sm font-semibold text-[var(--accent-signal)] mb-2">
                            {{ $lang === 'id' ? 'Alur Operasional AI Vision' : 'AI Vision Operational Flow' }}
                        </p>
                        <h2 class="text-2xl sm:text-4xl font-bold text-[var(--text-primary)] mb-2">
                            {{ $lang === 'id' ? 'Cara Kerja 4 Skenario Utama' : 'How 4 Core Scenarios Operate' }}
                        </h2>
                        <p class="text-sm text-[var(--text-secondary)]">
                            {{ $lang === 'id' ? 'Pilih skenario di bawah untuk meninjau tahapan deteksi dari kamera lapangan hingga aksi gerbang, basis data, atau notifikasi.' : 'Select a scenario below to inspect each stage from field camera capture to gate control, database indexing, or security alert.' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="{{ $lang === 'id' ? 'Skenario Alur Kerja' : 'Workflow Scenarios' }}">
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(tab === 'ev').toString()"
                            @click="tab = 'ev'"
                            :class="tab === 'ev' ? 'bg-[var(--brand-primary)] text-[var(--brand-on-primary)] border-[var(--brand-primary)] font-semibold' : 'bg-[var(--bg-surface)] text-[var(--text-primary)] border-[var(--border-control)] hover:bg-[var(--bg-canvas)]'"
                            class="min-h-[44px] px-4 py-2.5 rounded-lg border text-xs sm:text-sm transition-colors"
                        >
                            {{ $lang === 'id' ? '1. ANPR Mobil Listrik' : '1. Electric Vehicle ANPR' }}
                        </button>
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(tab === 'ladies').toString()"
                            @click="tab = 'ladies'"
                            :class="tab === 'ladies' ? 'bg-[var(--brand-primary)] text-[var(--brand-on-primary)] border-[var(--brand-primary)] font-semibold' : 'bg-[var(--bg-surface)] text-[var(--text-primary)] border-[var(--border-control)] hover:bg-[var(--bg-canvas)]'"
                            class="min-h-[44px] px-4 py-2.5 rounded-lg border text-xs sm:text-sm transition-colors"
                        >
                            {{ $lang === 'id' ? '2. Zona Parkir Wanita' : '2. Ladies Parking Zone' }}
                        </button>
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(tab === 'alert').toString()"
                            @click="tab = 'alert'"
                            :class="tab === 'alert' ? 'bg-[var(--brand-primary)] text-[var(--brand-on-primary)] border-[var(--brand-primary)] font-semibold' : 'bg-[var(--bg-surface)] text-[var(--text-primary)] border-[var(--border-control)] hover:bg-[var(--bg-canvas)]'"
                            class="min-h-[44px] px-4 py-2.5 rounded-lg border text-xs sm:text-sm transition-colors"
                        >
                            {{ $lang === 'id' ? '3. Alert Pelat Ganda' : '3. Double Plate Alert' }}
                        </button>
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(tab === 'ocr').toString()"
                            @click="tab = 'ocr'"
                            :class="tab === 'ocr' ? 'bg-[var(--brand-primary)] text-[var(--brand-on-primary)] border-[var(--brand-primary)] font-semibold' : 'bg-[var(--bg-surface)] text-[var(--text-primary)] border-[var(--border-control)] hover:bg-[var(--bg-canvas)]'"
                            class="min-h-[44px] px-4 py-2.5 rounded-lg border text-xs sm:text-sm transition-colors"
                        >
                            {{ $lang === 'id' ? '4. OCR Parkir & Kontainer' : '4. Parking & Container OCR' }}
                        </button>
                    </div>
                </div>

                <!-- Tab 1: EV ANPR -->
                <div role="tabpanel" x-show="tab === 'ev'" x-transition class="bg-[var(--bg-surface)] border border-[var(--border-control)] rounded-2xl p-6 sm:p-8">
                    <div class="border-b border-[var(--border-subtle)] pb-4 mb-6">
                        <h3 class="text-lg font-bold text-[var(--text-primary)]">Automatic Number Plate Recognition: Electric Vehicle (EV)</h3>
                        <p class="text-xs sm:text-sm text-[var(--text-secondary)] mt-1">
                            {{ $lang === 'id' ? 'Deteksi khusus garis biru pada pelat kendaraan listrik untuk pengarahan otomatis ke area EV Charging.' : 'Detects the blue-stripe EV license plate marker to route vehicles automatically to the EV Charging cluster.' }}
                        </p>
                    </div>

                    <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <li class="border-t-2 border-[var(--border-subtle)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">01</span>
                            <h4 class="text-sm font-bold text-[var(--text-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Scan Pelat EV' : 'Capture EV Plate' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Kamera mengambil gambar pelat kendaraan di gerbang masuk.' : 'Entry gate camera captures the approaching vehicle license plate.' }}</p>
                        </li>
                        <li class="border-t-2 border-[var(--border-subtle)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">02</span>
                            <h4 class="text-sm font-bold text-[var(--text-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Deteksi Garis Biru' : 'Blue-Stripe Vision Check' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Algoritma mengidentifikasi penanda khusus garis biru pelat EV.' : 'Vision model verifies the blue-line indicator unique to EV plates.' }}</p>
                        </li>
                        <li class="border-t-2 border-[var(--border-subtle)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">03</span>
                            <h4 class="text-sm font-bold text-[var(--text-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Validasi Cluster' : 'Cluster Validation' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Sistem memeriksa ketersediaan slot di EV Parking Zone.' : 'System checks available charging bays inside the EV Parking Zone.' }}</p>
                        </li>
                        <li class="border-t-2 border-[var(--brand-primary)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">04</span>
                            <h4 class="text-sm font-bold text-[var(--brand-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Buka Auto-Gate EV' : 'Open EV Auto-Gate' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Gerbang terbuka dan pengemudi diarahkan ke stasiun pengisian EV.' : 'Barrier opens and directs the driver to the dedicated EV charging area.' }}</p>
                        </li>
                    </ol>
                </div>

                <!-- Tab 2: Ladies Zone -->
                <div role="tabpanel" x-show="tab === 'ladies'" x-transition class="bg-[var(--bg-surface)] border border-[var(--border-control)] rounded-2xl p-6 sm:p-8" style="display: none;">
                    <div class="border-b border-[var(--border-subtle)] pb-4 mb-6">
                        <h3 class="text-lg font-bold text-[var(--text-primary)]">Face Recognition: Ladies Driver Zone Routing</h3>
                        <p class="text-xs sm:text-sm text-[var(--text-secondary)] mt-1">
                            {{ $lang === 'id' ? 'Pengenalan wajah pengemudi wanita di dispenser gerbang untuk mencetak tiket rute khusus Ladies Parking.' : 'Identifies female drivers at the entry dispenser to print tickets with Ladies Parking Zone guidance.' }}
                        </p>
                    </div>

                    <ol class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <li class="border-t-2 border-[var(--border-subtle)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">01</span>
                            <h4 class="text-sm font-bold text-[var(--text-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Deteksi Wajah Pengemudi' : 'Driver Face Capture' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Kamera dispenser tiket menangkap wajah pengemudi secara real-time.' : 'Ticket dispenser camera captures the driver face in real time.' }}</p>
                        </li>
                        <li class="border-t-2 border-[var(--border-subtle)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">02</span>
                            <h4 class="text-sm font-bold text-[var(--text-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Klasifikasi Pengemudi' : 'Driver Classification' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Model mengidentifikasi kelayakan akses zona parkir khusus wanita.' : 'Model verifies eligibility for the dedicated Ladies Parking Zone.' }}</p>
                        </li>
                        <li class="border-t-2 border-[var(--brand-primary)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">03</span>
                            <h4 class="text-sm font-bold text-[var(--brand-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Cetak Tiket & Rute Ladies Zone' : 'Print Ticket & Ladies Zone Route' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Tiket mencetak petunjuk lokasi menuju Zona Parkir Khusus Wanita.' : 'Ticket prints dedicated directions to the Ladies Parking Zone.' }}</p>
                        </li>
                    </ol>
                </div>

                <!-- Tab 3: Double Plate Alert -->
                <div role="tabpanel" x-show="tab === 'alert'" x-transition class="bg-[var(--bg-surface)] border border-[var(--border-control)] rounded-2xl p-6 sm:p-8" style="display: none;">
                    <div class="border-b border-[var(--border-subtle)] pb-4 mb-6">
                        <h3 class="text-lg font-bold text-[var(--text-primary)]">Double Number Plate Detection &amp; Blacklist Alert</h3>
                        <p class="text-xs sm:text-sm text-[var(--text-secondary)] mt-1">
                            {{ $lang === 'id' ? 'Pencegahan kecurangan pelat nomor ganda atau pemalsuan dan notifikasi otomatis ke petugas keamanan.' : 'Prevents cloned or duplicated plate entry and dispatches instant alerts to security officers.' }}
                        </p>
                    </div>

                    <ol class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <li class="border-t-2 border-[var(--border-subtle)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">01</span>
                            <h4 class="text-sm font-bold text-[var(--text-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Capture Pelat Masuk' : 'Capture Incoming Plate' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Kamera membaca pelat nomor kendaraan yang masuk di pos gerbang.' : 'Gate camera reads the incoming vehicle license plate.' }}</p>
                        </li>
                        <li class="border-t-2 border-[var(--border-subtle)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">02</span>
                            <h4 class="text-sm font-bold text-[var(--text-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Cross-check Database Live' : 'Live Database Cross-Check' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Sistem mendeteksi pelat yang sama sudah tercatat berada di dalam lokasi.' : 'System detects an active duplicate plate already parked inside or on the blacklist.' }}</p>
                        </li>
                        <li class="border-t-2 border-[var(--accent-signal)] bg-[var(--accent-signal-surface)] rounded-b-lg px-4 py-4">
                            <span class="text-xs font-bold text-[var(--accent-signal)] tabular-nums">03 · {{ $lang === 'id' ? 'Peringatan Keamanan' : 'Security Alert' }}</span>
                            <h4 class="text-sm font-bold text-[var(--accent-signal)] mt-1 mb-1">{{ $lang === 'id' ? 'Palang Terkunci & Notifikasi Sekuriti' : 'Lock Barrier & Notify Security' }}</h4>
                            <p class="text-xs text-[var(--text-primary)] leading-relaxed">{{ $lang === 'id' ? 'Palang tetap terkunci dan notifikasi kecurangan terkirim ke petugas sekuriti.' : 'Barrier stays locked while a real-time fraud alert is sent to security staff.' }}</p>
                        </li>
                    </ol>
                </div>

                <!-- Tab 4: OCR (Parking Retrofit & Container Code) -->
                <div role="tabpanel" x-show="tab === 'ocr'" x-transition class="bg-[var(--bg-surface)] border border-[var(--border-control)] rounded-2xl p-6 sm:p-8" style="display: none;">
                    <div class="border-b border-[var(--border-subtle)] pb-4 mb-6">
                        <h3 class="text-lg font-bold text-[var(--text-primary)]">{{ $lang === 'id' ? 'OCR: Kode Kontainer & Pemutakhiran Kamera Parkir' : 'OCR: Container Codes & Legacy Parking Camera Retrofit' }}</h3>
                        <p class="text-xs sm:text-sm text-[var(--text-secondary)] mt-1">
                            {{ $lang === 'id' ? 'Mengekstrak teks dari foto kamera parkir lama maupun kode peti kemas logistik (seperti EMCU-839236-0) menjadi catatan digital.' : 'Extracts editable digital text from legacy parking snapshots and logistics shipping container codes (such as EMCU-839236-0).' }}
                        </p>
                    </div>

                    <ol class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <li class="border-t-2 border-[var(--border-subtle)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">01</span>
                            <h4 class="text-sm font-bold text-[var(--text-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Tangkapan Kamera Gerbang' : 'Gate Camera Capture' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Kamera memotret pelat kendaraan atau kode kontainer pada truk saat melintasi gerbang.' : 'Cameras capture license plates or container serial numbers on passing trucks.' }}</p>
                        </li>
                        <li class="border-t-2 border-[var(--border-subtle)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">02</span>
                            <h4 class="text-sm font-bold text-[var(--text-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Ekstraksi Karakter OCR DOTS' : 'DOTS OCR Character Extraction' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Mesin OCR mengonversi huruf dan angka pada foto menjadi string teks secara otomatis.' : 'OCR engine converts alphanumeric markings from raw photos into structured text strings.' }}</p>
                        </li>
                        <li class="border-t-2 border-[var(--brand-primary)] pt-4">
                            <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">03</span>
                            <h4 class="text-sm font-bold text-[var(--brand-primary)] mt-1 mb-1">{{ $lang === 'id' ? 'Data Terindeks & Ekspor Excel' : 'Indexed Records & Excel Export' }}</h4>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $lang === 'id' ? 'Teks tersimpan di server, siap dicari via dashboard, dan diekspor ke Excel/PDF.' : 'Records are stored on the server, searchable from the dashboard, and exportable to Excel/PDF.' }}</p>
                        </li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- Portfolio Section -->
        <section id="portfolio" class="py-14 md:py-24 bg-[var(--bg-subtle)] border-b border-[var(--border-subtle)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="max-w-2xl mb-10 md:mb-14">
                    <p class="text-sm font-semibold text-[var(--accent-signal)] mb-2">
                        {{ $lang === 'id' ? 'Portofolio Implementasi' : 'Deployment Portfolio' }}
                    </p>
                    <h2 class="text-2xl sm:text-4xl font-bold text-[var(--text-primary)]">
                        {{ $lang === 'id' ? 'Implementasi Lintas Properti, Industri, dan Fasilitas' : 'Deployments Across Properties, Industry, and Facilities' }}
                    </h2>
                </div>

                @if(!$featuredProject && $otherProjects->isEmpty())
                    <div class="rounded-xl border border-[var(--border-control)] bg-[var(--bg-surface)] p-8 text-center">
                        <p class="text-base font-semibold text-[var(--text-primary)] mb-2">
                            {{ $lang === 'id' ? 'Belum ada studi kasus proyek yang dipublikasikan.' : 'No project case studies are published yet.' }}
                        </p>
                        <p class="text-sm text-[var(--text-secondary)] mb-5">
                            {{ $lang === 'id' ? 'Hubungi kami untuk meminta daftar referensi implementasi sesuai sektor bisnis Anda.' : 'Contact us to request deployment references relevant to your industry.' }}
                        </p>
                        <a href="#contact" class="min-h-[44px] inline-flex items-center px-5 py-2.5 rounded-lg bg-[var(--brand-primary)] text-[var(--brand-on-primary)] text-sm font-semibold">
                            {{ $lang === 'id' ? 'Minta Referensi Proyek' : 'Request Project References' }}
                        </a>
                    </div>
                @else
                    @if($featuredProject)
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start mb-14 pb-12 border-b border-[var(--border-subtle)]">
                            <div class="lg:col-span-7 flex flex-col gap-5">
                                <div>
                                    <p class="text-xs font-semibold text-[var(--brand-primary)] mb-1">
                                        {{ $featuredProject->getTranslation('category', $lang) }}
                                    </p>
                                    <h3 class="text-2xl sm:text-3xl font-extrabold text-[var(--text-primary)] mb-3">
                                        {{ $featuredProject->client_name }}
                                    </h3>
                                    <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed">
                                        {{ $featuredProject->getTranslation('description', $lang) }}
                                    </p>
                                </div>

                                @if(is_array($featuredProject->points[$lang] ?? null) && count($featuredProject->points[$lang]) > 0)
                                    <ul class="space-y-3 mt-1">
                                        @foreach($featuredProject->points[$lang] as $pt)
                                            <li class="flex items-start gap-3 text-sm text-[var(--text-secondary)]">
                                                <i data-lucide="check" aria-hidden="true" class="w-4 h-4 text-[var(--brand-primary)] shrink-0 mt-1"></i>
                                                <span>{{ $pt }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                @if(is_array($featuredProject->tags) && count($featuredProject->tags) > 0)
                                    <div class="flex flex-wrap gap-2 pt-2">
                                        @foreach($featuredProject->tags as $tag)
                                            <span class="px-3 py-1.5 rounded-md bg-[var(--bg-surface)] border border-[var(--border-subtle)] text-xs font-semibold text-[var(--text-primary)]">
                                                {{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="lg:col-span-5">
                                @if($featuredImageUrl)
                                    <div class="rounded-2xl overflow-hidden border border-[var(--border-control)] bg-[var(--bg-surface)] aspect-[4/3]">
                                        <img src="{{ $featuredImageUrl }}" alt="{{ $featuredProject->client_name }}" width="800" height="600" loading="lazy" class="w-full h-full object-cover" />
                                    </div>
                                @else
                                    <div class="rounded-2xl border border-[var(--border-control)] bg-[var(--bg-surface)] p-6 sm:p-8 flex flex-col justify-between min-h-[260px]">
                                        <div>
                                            <p class="text-xs font-semibold text-[var(--text-muted)] mb-2">
                                                {{ $lang === 'id' ? 'Ringkasan Arsitektur Implementasi' : 'Deployment Architecture Summary' }}
                                            </p>
                                            <p class="text-lg font-bold text-[var(--text-primary)] mb-1">
                                                {{ $featuredProject->getTranslation('title', $lang) }}
                                            </p>
                                            <p class="text-xs text-[var(--text-secondary)]">
                                                {{ $featuredProject->client_name }}
                                            </p>
                                        </div>
                                        <p class="text-xs text-[var(--text-muted)] pt-6 mt-6 border-t border-[var(--border-subtle)]">
                                            {{ $lang === 'id' ? '[FOTO PROYEK] Unggah dokumentasi proyek asli melalui CMS untuk menampilkan foto instalasi.' : '[PROJECT PHOTO] Upload verified deployment photography in CMS to display site imagery.' }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($otherProjects->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                            @foreach($otherProjects as $proj)
                                <article class="border-t-2 border-[var(--border-subtle)] pt-5 flex flex-col">
                                    <p class="text-xs font-semibold text-[var(--brand-primary)] mb-1">
                                        {{ $proj->getTranslation('category', $lang) }}
                                    </p>
                                    <h3 class="text-lg font-bold text-[var(--text-primary)] mb-2">
                                        {{ $proj->getTranslation('title', $lang) }}
                                    </h3>
                                    <p class="text-sm text-[var(--text-secondary)] leading-relaxed">
                                        {{ $proj->getTranslation('description', $lang) }}
                                    </p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>
        </section>

        <!-- DotsThing IoT Platform Architecture (4 Official Key Components) -->
        @if($platformSteps->isNotEmpty())
            <section id="platform" class="py-14 md:py-24 border-b border-[var(--border-subtle)]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6">
                    <div class="max-w-2xl mb-10 md:mb-14">
                        <p class="text-sm font-semibold text-[var(--accent-signal)] mb-2">
                            DotsThing IoT Platform
                        </p>
                        <h2 class="text-2xl sm:text-4xl font-bold text-[var(--text-primary)] mb-3">
                            {{ $lang === 'id' ? '4 Komponen Utama Integrasi IoT' : '4 Key Components of IoT Integration' }}
                        </h2>
                        <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed">
                            {{ $lang === 'id' ? 'Menghubungkan objek fisik, sensor, dan peralatan lapangan melalui IoT Gateway menuju Local Server dan Cloud Server DotsThing untuk Industrial IoT, Smart Farming, serta Energy Monitoring.' : 'Integrating physical devices, sensors, and field equipment through IoT Gateways to Local and Cloud DotsThing servers for Industrial IoT, Smart Farming, and Energy Monitoring.' }}
                        </p>
                    </div>

                    <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($platformSteps as $st)
                            <li class="bg-[var(--bg-surface)] border border-[var(--border-control)] rounded-xl p-6 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-5">
                                    <span class="text-xs font-bold text-[var(--brand-primary)] tabular-nums">
                                        {{ $lang === 'id' ? 'Komponen' : 'Component' }} {{ str_pad((string) $st->step_number, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <i data-lucide="{{ $st->icon ?? 'cpu' }}" aria-hidden="true" class="w-5 h-5 text-[var(--brand-primary)]"></i>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-[var(--text-primary)] mb-1.5">{{ $st->getTranslation('title', $lang) }}</h3>
                                    <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ $st->getTranslation('description', $lang) }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>
        @endif

        <!-- Partners Section (Pausable Strip) -->
        @if($partners->isNotEmpty())
            <section id="partners" class="py-14 md:py-20 bg-[var(--bg-subtle)] border-b border-[var(--border-subtle)] overflow-hidden" x-data="{ marqueePaused: false }">
                <div class="max-w-7xl mx-auto px-4 sm:px-6">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                        <div>
                            <p class="text-sm font-semibold text-[var(--accent-signal)] mb-1">
                                {{ $lang === 'id' ? 'Klien & Mitra' : 'Clients & Partners' }}
                            </p>
                            <h2 class="text-2xl sm:text-3xl font-bold text-[var(--text-primary)]">
                                {{ $lang === 'id' ? 'Organisasi yang Bekerja Sama dengan DOTS' : 'Organizations Working with DOTS' }}
                            </h2>
                        </div>

                        <button
                            type="button"
                            @click="marqueePaused = !marqueePaused"
                            :aria-pressed="marqueePaused.toString()"
                            class="min-h-[44px] self-start sm:self-auto px-4 py-2 rounded-lg border border-[var(--border-control)] bg-[var(--bg-surface)] hover:bg-[var(--bg-canvas)] text-xs font-semibold text-[var(--text-primary)] inline-flex items-center gap-2 transition-colors"
                        >
                            <span x-show="!marqueePaused">{{ $lang === 'id' ? 'Jeda Gerakan' : 'Pause Motion' }}</span>
                            <span x-show="marqueePaused" style="display: none;">{{ $lang === 'id' ? 'Lanjutkan Gerakan' : 'Resume Motion' }}</span>
                        </button>
                    </div>

                    <div class="relative w-full overflow-hidden py-2">
                        <div class="animate-marquee flex gap-4 items-center" :class="marqueePaused ? 'is-paused' : ''">
                            @php
                                $partnerList = $partners->concat($partners);
                            @endphp
                            @foreach($partnerList as $partner)
                                @php
                                    $hasValidUrl = is_string($partner->website_url) && preg_match('/^https?:\/\//i', $partner->website_url);
                                @endphp
                                @if($hasValidUrl)
                                    <a href="{{ $partner->website_url }}" target="_blank" rel="noopener noreferrer" class="shrink-0 w-48 min-h-[88px] bg-[var(--bg-surface)] border border-[var(--border-control)] hover:border-[var(--brand-primary)] rounded-xl px-4 py-4 flex flex-col items-center justify-center gap-2 transition-colors">
                                        @if($partner->logo)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo) }}" alt="{{ $partner->name }}" width="120" height="36" loading="lazy" class="h-9 w-auto object-contain" />
                                        @endif
                                        <span class="text-sm font-semibold text-[var(--text-primary)] text-center">{{ $partner->name }}</span>
                                    </a>
                                @else
                                    <div class="shrink-0 w-48 min-h-[88px] bg-[var(--bg-surface)] border border-[var(--border-subtle)] rounded-xl px-4 py-4 flex flex-col items-center justify-center gap-2">
                                        @if($partner->logo)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo) }}" alt="{{ $partner->name }}" width="120" height="36" loading="lazy" class="h-9 w-auto object-contain" />
                                        @endif
                                        <span class="text-sm font-semibold text-[var(--text-primary)] text-center">{{ $partner->name }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- Contact Section -->
        <section id="contact" class="py-14 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
                    <div class="lg:col-span-5 flex flex-col gap-6">
                        <div>
                            <p class="text-sm font-semibold text-[var(--accent-signal)] mb-2">
                                {{ $lang === 'id' ? 'Hubungi Kami' : 'Contact Us' }}
                            </p>
                            <h2 class="text-2xl sm:text-4xl font-bold text-[var(--text-primary)] mb-3 leading-tight">
                                {{ $lang === 'id' ? 'Diskusikan Kebutuhan AI, IoT, atau Otomasi Anda' : 'Discuss Your AI, IoT, or Automation Requirements' }}
                            </h2>
                            <p class="text-sm text-[var(--text-secondary)] leading-relaxed">
                                {{ $lang === 'id' ? 'Sampaikan kebutuhan proyek, lokasi operasional, atau rencana integrasi sistem Anda untuk menjadwalkan konsultasi bersama tim DOTS.' : 'Share your operational scope, site details, or system integration goals to schedule a technical consultation with the DOTS team.' }}
                            </p>
                        </div>

                        <dl class="divide-y divide-[var(--border-subtle)] border-t border-b border-[var(--border-subtle)]">
                            <div class="py-4">
                                <dt class="text-xs font-bold text-[var(--text-primary)] mb-1">{{ $lang === 'id' ? 'Kantor Pusat' : 'Head Office' }}</dt>
                                <dd class="text-sm text-[var(--text-secondary)] leading-relaxed">
                                    @foreach($addressLines as $line)
                                        {{ $line }}@if(!$loop->last)<br>@endif
                                    @endforeach
                                    <div class="mt-2">
                                        <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--brand-primary)] underline underline-offset-2 hover:opacity-80">
                                            <i data-lucide="map-pin" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                            <span>{{ $lang === 'id' ? 'Buka Lokasi di Google Maps' : 'Open Location in Google Maps' }} ({{ $mapLabel }})</span>
                                        </a>
                                    </div>
                                </dd>
                            </div>
                            <div class="py-4">
                                <dt class="text-xs font-bold text-[var(--text-primary)] mb-1">Email</dt>
                                <dd class="text-sm">
                                    <a href="mailto:{{ $contactEmail }}" class="text-[var(--brand-primary)] underline underline-offset-2 hover:opacity-80">{{ $contactEmail }}</a>
                                </dd>
                            </div>
                            <div class="py-4">
                                <dt class="text-xs font-bold text-[var(--text-primary)] mb-1">{{ $lang === 'id' ? 'Telepon / Mobile' : 'Phone / Mobile' }}</dt>
                                <dd class="text-sm text-[var(--text-secondary)]">{{ implode(' / ', $contactPhones) }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="bg-[var(--bg-surface)] border border-[var(--border-control)] rounded-2xl p-6 sm:p-8 md:p-10">
                            @if(session('success'))
                                <div class="flex flex-col items-start gap-4 py-4">
                                    <h3 class="text-xl font-bold text-[var(--text-primary)]">{{ $lang === 'id' ? 'Pesan Anda Sudah Kami Terima' : 'We Have Received Your Message' }}</h3>
                                    <p class="text-sm text-[var(--text-secondary)] leading-relaxed">
                                        {{ $lang === 'id' ? 'Terima kasih telah menghubungi DOTS. Tim kami akan membalas pertanyaan Anda dalam 1 hari kerja.' : 'Thank you for contacting DOTS. Our team will respond within 1 business day.' }}
                                    </p>
                                    <a href="{{ route('home') }}#contact" class="min-h-[44px] inline-flex items-center px-5 py-2.5 rounded-lg border-2 border-[var(--brand-primary)] text-[var(--brand-primary)] font-semibold text-sm hover:bg-[var(--brand-primary)] hover:text-[var(--brand-on-primary)] transition-colors">
                                        {{ $lang === 'id' ? 'Kirim Pesan Lain' : 'Send Another Message' }}
                                    </a>
                                </div>
                            @else
                                <form action="{{ route('contact.store') }}" method="POST" class="flex flex-col gap-5">
                                    @csrf
                                    <div class="hidden" aria-hidden="true">
                                        <label for="contact-website">Website</label>
                                        <input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off" value="" />
                                    </div>

                                    @if($errors->any())
                                        <div role="alert" class="rounded-lg border border-[var(--accent-signal)] bg-[var(--accent-signal-surface)] p-4 text-xs font-medium text-[var(--accent-signal)]">
                                            {{ $lang === 'id' ? 'Mohon periksa kembali kolom yang bertanda kesalahan di bawah ini.' : 'Please review the fields with errors below and submit again.' }}
                                        </div>
                                    @endif

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                        <div>
                                            <label for="contact-name" class="block text-sm font-semibold text-[var(--text-primary)] mb-1.5">{{ $lang === 'id' ? 'Nama Lengkap' : 'Full Name' }}</label>
                                            <input
                                                id="contact-name"
                                                type="text"
                                                name="name"
                                                value="{{ old('name') }}"
                                                required
                                                maxlength="255"
                                                placeholder="{{ $lang === 'id' ? 'Nama lengkap Anda' : 'Your full name' }}"
                                                class="min-h-[44px] w-full bg-[var(--bg-canvas)] border border-[var(--border-control)] rounded-lg px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)]"
                                            />
                                            @error('name')
                                                <p class="mt-1.5 text-xs font-medium text-[var(--accent-signal)]">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label for="contact-email" class="block text-sm font-semibold text-[var(--text-primary)] mb-1.5">{{ $lang === 'id' ? 'Email Perusahaan' : 'Work Email' }}</label>
                                            <input
                                                id="contact-email"
                                                type="email"
                                                name="email"
                                                value="{{ old('email') }}"
                                                required
                                                maxlength="255"
                                                placeholder="{{ $lang === 'id' ? 'nama@perusahaan.com' : 'name@company.com' }}"
                                                class="min-h-[44px] w-full bg-[var(--bg-canvas)] border border-[var(--border-control)] rounded-lg px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)]"
                                            />
                                            @error('email')
                                                <p class="mt-1.5 text-xs font-medium text-[var(--accent-signal)]">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div>
                                        <label for="contact-subject" class="block text-sm font-semibold text-[var(--text-primary)] mb-1.5">{{ $lang === 'id' ? 'Subjek' : 'Subject' }}</label>
                                        <input
                                            id="contact-subject"
                                            type="text"
                                            name="subject"
                                            value="{{ old('subject') }}"
                                            required
                                            maxlength="255"
                                            placeholder="{{ $lang === 'id' ? 'Contoh: Konsultasi Smart Parking AI / Energy Monitoring IoT' : 'Example: Smart Parking AI or IoT Energy Monitoring inquiry' }}"
                                            class="min-h-[44px] w-full bg-[var(--bg-canvas)] border border-[var(--border-control)] rounded-lg px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)]"
                                        />
                                        @error('subject')
                                            <p class="mt-1.5 text-xs font-medium text-[var(--accent-signal)]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="contact-message" class="block text-sm font-semibold text-[var(--text-primary)] mb-1.5">{{ $lang === 'id' ? 'Detail Kebutuhan' : 'Project Details' }}</label>
                                        <textarea
                                            id="contact-message"
                                            name="message"
                                            required
                                            maxlength="5000"
                                            rows="5"
                                            placeholder="{{ $lang === 'id' ? 'Jelaskan lokasi, sektor industri, atau solusi yang dibutuhkan...' : 'Describe your site, industry sector, or required solutions...' }}"
                                            class="w-full bg-[var(--bg-canvas)] border border-[var(--border-control)] rounded-lg px-4 py-3 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] resize-y"
                                        >{{ old('message') }}</textarea>
                                        @error('message')
                                            <p class="mt-1.5 text-xs font-medium text-[var(--accent-signal)]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <button
                                        type="submit"
                                        class="min-h-[48px] w-full sm:w-auto sm:self-start px-8 py-3.5 rounded-lg bg-[var(--brand-primary)] hover:bg-[var(--brand-primary-hover)] active:scale-[0.99] text-[var(--brand-on-primary)] font-semibold text-sm inline-flex items-center justify-center transition-colors"
                                    >
                                        {{ $lang === 'id' ? 'Kirim Permintaan Konsultasi' : 'Send Consultation Request' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Compact Footer -->
    <footer class="bg-[var(--bg-subtle)] border-t border-[var(--border-subtle)] py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-8 pb-8 border-b border-[var(--border-subtle)]">
                <div class="max-w-sm">
                    <div class="inline-flex items-center mb-3">
                        <img src="{{ asset('logo.svg') }}" alt="DOTS Logo" width="112" height="28" class="h-7 w-auto object-contain dark:hidden" />
                        <img src="{{ asset('logo-dark.svg') }}" alt="DOTS Logo" width="112" height="28" class="h-7 w-auto object-contain hidden dark:block" />
                    </div>
                    <p class="text-sm font-semibold text-[var(--text-primary)] mb-1">PT. Digital Otentikasi Teknologi Semesta</p>
                    <p class="text-xs text-[var(--text-secondary)] leading-relaxed">
                        {{ implode(', ', $addressLines) }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-8 sm:gap-12">
                    <div>
                        <h3 class="text-xs font-bold text-[var(--text-primary)] mb-3">{{ $lang === 'id' ? 'Navigasi' : 'Navigation' }}</h3>
                        <ul class="flex flex-col gap-2">
                            <li><a href="#about" class="text-xs text-[var(--text-secondary)] hover:text-[var(--brand-primary)]">{{ $lang === 'id' ? 'Tentang DOTS' : 'About DOTS' }}</a></li>
                            <li><a href="#capabilities" class="text-xs text-[var(--text-secondary)] hover:text-[var(--brand-primary)]">{{ $lang === 'id' ? 'Kapabilitas' : 'Capabilities' }}</a></li>
                            <li><a href="#solutions" class="text-xs text-[var(--text-secondary)] hover:text-[var(--brand-primary)]">{{ $lang === 'id' ? 'Katalog Solusi' : 'Solutions Catalog' }}</a></li>
                            <li><a href="#portfolio" class="text-xs text-[var(--text-secondary)] hover:text-[var(--brand-primary)]">{{ $lang === 'id' ? 'Portofolio' : 'Portfolio' }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[var(--text-primary)] mb-3">{{ $lang === 'id' ? 'Kontak Langsung' : 'Direct Contact' }}</h3>
                        <ul class="flex flex-col gap-2 text-xs text-[var(--text-secondary)]">
                            <li><a href="mailto:{{ $contactEmail }}" class="hover:text-[var(--brand-primary)]">{{ $contactEmail }}</a></li>
                            <li>{{ implode(' / ', $contactPhones) }}</li>
                            <li><a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="text-[var(--brand-primary)] underline underline-offset-2">{{ $lang === 'id' ? 'Peta Lokasi TRIO Building' : 'TRIO Building Map' }}</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[var(--text-muted)]">
                <p>&copy; {{ date('Y') }} PT. Digital Otentikasi Teknologi Semesta. All rights reserved.</p>
                <p>Smart Innovation for a Connected World</p>
            </div>
        </div>
    </footer>
</body>
</html>
