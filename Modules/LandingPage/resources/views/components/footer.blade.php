@php
    $dashboardOrLoginUrl = auth()->check() ? route(auth()->user()->getRedirectRoute()) : route('login');
    $ipkPortalUrl = config('services.ipk.url', 'https://ipk.kemnaker.go.id');
    $coursesUrl = request()->routeIs('landingpage.index') ? '#courses' : route('landingpage.index') . '#courses';
@endphp

<footer class="bg-[#15406A] border-t border-white/10 text-slate-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 pb-12 border-b border-white/10">

            {{-- Kolom Kiri: Identitas Brand & Media Sosial Resmi Kemnaker --}}
            <div class="lg:col-span-4 space-y-6">
                <a href="{{ route('landingpage.index') }}"
                    class="inline-flex items-center gap-3 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SIRENATA" width="36" height="36"
                        class="h-9 w-auto brightness-0 invert shrink-0">
                    <div class="leading-tight">
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-xl font-bold text-white tracking-[0.03em]">SIRENATA</span>
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-xs font-medium text-slate-300">Kementerian Ketenagakerjaan RI</span>
                    </div>
                </a>

                <p class="text-sm text-slate-300 leading-relaxed max-w-sm">
                    Aplikasi digital terpadu untuk kebutuhan penyusunan RTK Makro, RTK Mikro, dan pengukuran
                    Indeks Pembangunan Ketenagakerjaan.
                </p>

                <div class="flex items-center gap-2.5 pt-1">
                    <a href="https://www.instagram.com/kemnaker" target="_blank" rel="noopener noreferrer"
                        aria-label="Instagram resmi Kementerian Ketenagakerjaan RI"
                        class="w-10 h-10 rounded-lg bg-white/5 border border-white/15 inline-flex items-center justify-center text-slate-300 hover:bg-white/15 hover:text-white hover:border-white/30 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 transition-colors">
                        <i class="fab fa-instagram text-base" aria-hidden="true"></i>
                        <span class="sr-only">Instagram Kemnaker RI</span>
                    </a>
                    <a href="https://www.youtube.com/@KementerianKetenagakerjaanRI" target="_blank" rel="noopener noreferrer"
                        aria-label="YouTube resmi Kementerian Ketenagakerjaan RI"
                        class="w-10 h-10 rounded-lg bg-white/5 border border-white/15 inline-flex items-center justify-center text-slate-300 hover:bg-white/15 hover:text-white hover:border-white/30 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 transition-colors">
                        <i class="fab fa-youtube text-base" aria-hidden="true"></i>
                        <span class="sr-only">YouTube Kemnaker RI</span>
                    </a>
                    <a href="https://x.com/KemnakerRI" target="_blank" rel="noopener noreferrer"
                        aria-label="X resmi Kementerian Ketenagakerjaan RI"
                        class="w-10 h-10 rounded-lg bg-white/5 border border-white/15 inline-flex items-center justify-center text-slate-300 hover:bg-white/15 hover:text-white hover:border-white/30 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                        </svg>
                        <span class="sr-only">X Kemnaker RI</span>
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: Layanan, Tautan Publik, dan Pusat Informasi --}}
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-8 lg:gap-10">
                {{-- Layanan Kami --}}
                <div>
                    <h3 class="text-sm font-semibold text-white mb-4">Layanan Kami</h3>
                    <ul class="space-y-3 text-sm text-slate-300">
                        <li>
                            <a href="{{ $dashboardOrLoginUrl }}"
                                class="hover:text-white hover:underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 rounded transition-colors">
                                Penghitungan RTK
                            </a>
                        </li>
                        <li>
                            <a href="{{ $ipkPortalUrl }}" target="_blank" rel="noopener noreferrer"
                                class="hover:text-white hover:underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 rounded transition-colors">
                                Penilaian IPK
                            </a>
                        </li>
                        <li>
                            <a href="{{ $coursesUrl }}"
                                class="hover:text-white hover:underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 rounded transition-colors">
                                LMS Terintegrasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ $dashboardOrLoginUrl }}"
                                class="hover:text-white hover:underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 rounded transition-colors">
                                Pelaporan &amp; Arsip
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Tautan Publik --}}
                <div>
                    <h3 class="text-sm font-semibold text-white mb-4">Tautan Publik</h3>
                    <ul class="space-y-3 text-sm text-slate-300">
                        <li>
                            <a href="https://kemnaker.go.id" target="_blank" rel="noopener noreferrer"
                                class="hover:text-white hover:underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 rounded transition-colors">
                                Kemnaker RI
                            </a>
                        </li>
                        <li>
                            <a href="https://pusren.kemnaker.go.id/" target="_blank" rel="noopener noreferrer"
                                class="hover:text-white hover:underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 rounded transition-colors">
                                Pusrenaker
                            </a>
                        </li>
                        <li>
                            <a href="https://siapkerja.kemnaker.go.id" target="_blank" rel="noopener noreferrer"
                                class="hover:text-white hover:underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 rounded transition-colors">
                                SIAPkerja Kemnaker
                            </a>
                        </li>
                        <li>
                            <a href="https://satudata.kemnaker.go.id" target="_blank" rel="noopener noreferrer"
                                class="hover:text-white hover:underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 rounded transition-colors">
                                Satu Data Ketenagakerjaan
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Pusat Informasi --}}
                <div>
                    <h3 class="text-sm font-semibold text-white mb-4">Pusat Informasi</h3>
                    <ul class="space-y-3.5 text-sm text-slate-300">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-envelope mt-1 text-xs text-slate-400 shrink-0" aria-hidden="true"></i>
                            <a href="mailto:support@sirenata.go.id"
                                class="hover:text-white hover:underline underline-offset-4 break-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 rounded transition-colors">
                                support@sirenata.go.id
                            </a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-map-marker-alt mt-1 text-xs text-slate-400 shrink-0" aria-hidden="true"></i>
                            <span class="leading-relaxed">
                                Kementerian Ketenagakerjaan RI<br>
                                Jakarta, Indonesia
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Baris Bawah & Hak Cipta --}}
        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs sm:text-sm text-slate-400 text-center sm:text-left">
            <p>&copy; {{ date('Y') }} Kementerian Ketenagakerjaan Republik Indonesia.</p>
            <p class="text-xs text-slate-400">Sistem Informasi Perencanaan Tenaga Kerja Nasional</p>
        </div>
    </div>
</footer>
