@php
    $siteUrl = rtrim(url('/'), '/');
    $landingSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'GovernmentOrganization',
                '@id' => $siteUrl . '/#organization',
                'name' => 'SIRENATA - Kementerian Ketenagakerjaan Republik Indonesia',
                'alternateName' => 'Pusat Perencanaan Ketenagakerjaan (Pusrenaker) Kemnaker RI',
                'url' => $siteUrl,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo.png'),
                ],
                'email' => 'support@sirenata.go.id',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Jakarta',
                    'addressCountry' => 'ID',
                ],
                'sameAs' => [
                    'https://www.instagram.com/kemnaker',
                    'https://www.youtube.com/@KementerianKetenagakerjaanRI',
                    'https://x.com/KemnakerRI',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $siteUrl . '/#website',
                'url' => $siteUrl,
                'name' => 'SIRENATA',
                'description' => 'Sistem Informasi Perencanaan Tenaga Kerja Nasional Kemnaker RI untuk penyusunan RTK Makro, RTK Mikro, penilaian IPK, dan pelatihan daring aparatur daerah.',
                'inLanguage' => 'id-ID',
                'publisher' => [
                    '@id' => $siteUrl . '/#organization',
                ],
            ],
            [
                '@type' => 'FAQPage',
                '@id' => $siteUrl . '/#faq',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Siapa saja yang dapat menggunakan aplikasi SIRENATA?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Aplikasi ini ditujukan bagi pemangku kepentingan ketenagakerjaan, termasuk Super Admin, Admin Pusat, Admin Instansi Provinsi, Admin Instansi Kabupaten/Kota, serta ASN perencana ketenagakerjaan di daerah.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Bagaimana cara mendaftar atau masuk ke dalam aplikasi?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Peserta pembelajaran dapat langsung masuk menggunakan akun SIAPkerja yang sudah terdaftar. Untuk akun pengelola atau admin instansi daerah, pendaftaran dan pengaturan hak akses dilakukan melalui Super Admin SIRENATA.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Apa perbedaan RTK Makro, RTK Mikro, dan IPK?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'RTK Makro adalah proyeksi tenaga kerja di tingkat wilayah (Nasional, Provinsi, Kabupaten/Kota) berdasarkan indikator ekonomi makro. RTK Mikro adalah analisis kebutuhan tenaga kerja di internal instansi atau perusahaan. IPK adalah Indeks Pembangunan Ketenagakerjaan untuk mengukur capaian kinerja ketenagakerjaan daerah.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Apa fungsi fitur LMS Terintegrasi?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Fitur LMS menjadi sarana peningkatan kapasitas dari pusat ke daerah. Peserta dapat mengikuti pembelajaran terjadwal, mengakses materi mandiri, mengikuti sesi Zoom, serta memperoleh sertifikat setelah menyelesaikan evaluasi.',
                        ],
                    ],
                ],
            ],
        ],
    ];
@endphp

<x-landingpage::layouts.master
    title="SIRENATA - Perencanaan Tenaga Kerja Nasional Kemnaker"
    metaDescription="Portal ketenagakerjaan Kemnaker RI untuk penyusunan RTK makro daerah, penilaian IPK, dan pelatihan daring aparatur melalui SIRENATA.">

    @push('schema')
        <script type="application/ld+json">{!! json_encode($landingSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- CSS Kustom untuk Motion Editorial Ringan & Custom Scrollbar --}}
    @push('styles')
        <style>
            .font-kalam {
                font-family: 'Kalam', cursive;
            }

            html {
                scroll-behavior: smooth;
            }

            .hide-scrollbar::-webkit-scrollbar {
                display: none;
            }

            .hide-scrollbar {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            .custom-scrollbar::-webkit-scrollbar {
                width: 6px;
            }

            .custom-scrollbar::-webkit-scrollbar-track {
                background: transparent;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: rgba(148, 163, 184, 0.45);
                border-radius: 9999px;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                background: rgba(148, 163, 184, 0.7);
            }

            /* Editorial GPU-Only Reveal Transitions */
            .reveal-left,
            .reveal-right,
            .reveal-up {
                opacity: 0;
                will-change: opacity, transform;
                transition:
                    opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
            }

            .reveal-left {
                transform: translate3d(-32px, 0, 0);
            }

            .reveal-right {
                transform: translate3d(32px, 0, 0);
            }

            .reveal-up {
                transform: translate3d(0, 28px, 0);
            }

            .reveal-left.active,
            .reveal-right.active,
            .reveal-up.active {
                opacity: 1;
                transform: translate3d(0, 0, 0);
                will-change: auto;
            }

            /* Staggered Children Reveal untuk Grid & Daftar */
            .reveal-stagger > * {
                opacity: 0;
                transform: translate3d(0, 22px, 0);
                transition:
                    opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
            }

            .reveal-stagger.active > * {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }

            .reveal-stagger.active > *:nth-child(1) { transition-delay: 0ms; }
            .reveal-stagger.active > *:nth-child(2) { transition-delay: 110ms; }
            .reveal-stagger.active > *:nth-child(3) { transition-delay: 220ms; }
            .reveal-stagger.active > *:nth-child(4) { transition-delay: 330ms; }
            .reveal-stagger.active > *:nth-child(5) { transition-delay: 440ms; }
            .reveal-stagger.active > *:nth-child(6) { transition-delay: 550ms; }

            /* Hero Chat Bubble Entrance (Outer) & Silky Sine Float (Inner) */
            @keyframes heroBubbleIn {
                from {
                    opacity: 0;
                    transform: translate3d(0, 14px, 0);
                }
                to {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
            }

            @keyframes heroBubbleDrift {
                from {
                    transform: translate3d(0, 0, 0);
                }
                to {
                    transform: translate3d(0, -5px, 0);
                }
            }

            .hero-bubble-enter-1 {
                opacity: 0;
                animation: heroBubbleIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.25s forwards;
            }

            .hero-bubble-enter-2 {
                opacity: 0;
                animation: heroBubbleIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.5s forwards;
            }

            .hero-bubble-enter-3 {
                opacity: 0;
                animation: heroBubbleIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.75s forwards;
            }

            .hero-bubble-drift-1 {
                animation: heroBubbleDrift 3.4s cubic-bezier(0.37, 0, 0.63, 1) 0s infinite alternate;
            }

            .hero-bubble-drift-2 {
                animation: heroBubbleDrift 3.9s cubic-bezier(0.37, 0, 0.63, 1) -1.3s infinite alternate;
            }

            .hero-bubble-drift-3 {
                animation: heroBubbleDrift 3.6s cubic-bezier(0.37, 0, 0.63, 1) -2.1s infinite alternate;
            }

            @media (prefers-reduced-motion: reduce) {
                .reveal-left,
                .reveal-right,
                .reveal-up,
                .reveal-stagger > *,
                .hero-bubble-enter-1,
                .hero-bubble-enter-2,
                .hero-bubble-enter-3,
                .hero-bubble-drift-1,
                .hero-bubble-drift-2,
                .hero-bubble-drift-3 {
                    opacity: 1 !important;
                    transform: none !important;
                    transition: none !important;
                    animation: none !important;
                    will-change: auto !important;
                }
            }
        </style>
    @endpush

    <!-- SECTIONS KONTEN -->
    <x-landingpage::hero />
    <x-landingpage::stats :stats="$stats" />
    <x-landingpage::features />
    <x-landingpage::courses :courses="$courses" :events="$events" />
    <x-landingpage::news :news="$news" :announcements="$announcements" />
    <x-landingpage::gallery :video-profile="$videoProfile" :galleries="$galleries" />
    <x-landingpage::faq />
    <x-landingpage::cta :stats="$stats" />

    <!-- SCRIPT OBSERVER RINGAN UNTUK ANIMASI REVEAL & COUNTER -->
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const revealSelector = '.reveal-left, .reveal-right, .reveal-up, .reveal-stagger';
                const revealElements = document.querySelectorAll(revealSelector);

                if (prefersReducedMotion || !('IntersectionObserver' in window)) {
                    revealElements.forEach(el => el.classList.add('active'));
                } else {
                    const revealObserver = new IntersectionObserver((entries, observer) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('active');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, {
                        root: null,
                        rootMargin: '0px 0px -8% 0px',
                        threshold: 0.12
                    });

                    requestAnimationFrame(() => {
                        revealElements.forEach(el => revealObserver.observe(el));
                    });
                }

                const statCounters = document.querySelectorAll('.stat-counter');
                if (statCounters.length > 0 && !prefersReducedMotion && 'IntersectionObserver' in window) {
                    const formatNum = (val, isFloat) => {
                        if (isFloat) return val.toFixed(1);
                        return val >= 1000 ? Math.floor(val).toLocaleString('id-ID') : String(Math.floor(val));
                    };

                    const statObserver = new IntersectionObserver((entries, observer) => {
                        entries.forEach(entry => {
                            if (!entry.isIntersecting) return;

                            const targetEl = entry.target;
                            const targetNum = parseFloat(targetEl.getAttribute('data-target')) || 0;
                            const isFloat = targetNum % 1 !== 0;
                            const suffix = targetEl.getAttribute('data-suffix') || '';
                            const duration = 1800;
                            let startTime = null;

                            const animateCount = (timestamp) => {
                                if (!startTime) startTime = timestamp;
                                const progress = Math.min((timestamp - startTime) / duration, 1);
                                const easeProgress = 1 - Math.pow(1 - progress, 4);
                                const currentNum = easeProgress * targetNum;

                                if (progress < 1) {
                                    targetEl.innerText = formatNum(currentNum, isFloat) + suffix;
                                    requestAnimationFrame(animateCount);
                                } else {
                                    targetEl.innerText = formatNum(targetNum, isFloat) + suffix;
                                }
                            };

                            requestAnimationFrame(animateCount);
                            observer.unobserve(targetEl);
                        });
                    }, {
                        root: null,
                        rootMargin: '0px',
                        threshold: 0.35
                    });

                    statCounters.forEach(counter => statObserver.observe(counter));
                }
            });
        </script>
    @endpush

</x-landingpage::layouts.master>
