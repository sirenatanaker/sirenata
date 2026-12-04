<section id="faq" class="py-12 sm:py-18 lg:py-16 px-4 sm:px-6 lg:px-8 bg-white border-t border-slate-200 overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,6fr)_minmax(0,4fr)] gap-8 lg:gap-14 items-center">

            <!-- Kolom Kiri (60%): Judul & Accordion -->
            <div class="order-2 lg:order-1 reveal-left">
                <div class="text-left mb-6 lg:mb-10">
                    <h2 class="section-title text-slate-900 mb-4 lg:mb-6">
                        Pertanyaan yang Sering <span class="text-[#13416B]">Diajukan</span>
                    </h2>
                    <p class="text-slate-600 text-sm lg:text-lg leading-relaxed">
                        Temukan jawaban cepat untuk pertanyaan seputar penggunaan aplikasi SIRENATA atau kunjungi <a
                            href="https://bantuan.kemnaker.go.id/" target="_blank"
                            class="text-amber-500 font-bold hover:underline">Pusat Bantuan Kemnaker</a> untuk
                        kendala teknis lainnya.
                    </p>
                </div>

                <!-- Accordion FAQ menggunakan Alpine.js -->
                <div x-data="{ activeAccordion: null }" class="space-y-3 lg:space-y-4">
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl overflow-hidden transition-all hover:border-[#13416B]/30 hover:shadow-sm"
                        :class="{ 'border-[#13416B]/40 shadow-md bg-white': activeAccordion === 1 }">
                        <button @click="activeAccordion = activeAccordion === 1 ? null : 1"
                            class="w-full px-3 py-3 md:px-3 md:py-3 lg:px-6 lg:py-5 text-left flex items-center justify-between focus:outline-none">
                            <h3 class="font-bold text-slate-800 text-sm sm:text-base md:text-sm lg:text-lg pr-4"
                                :class="{ 'text-[#13416B]': activeAccordion === 1 }">
                                Siapa saja yang dapat menggunakan aplikasi SIRENATA?
                            </h3>
                            <i class="fas fa-chevron-down text-slate-400 transition-transform duration-300 shrink-0"
                                :class="{ 'rotate-180 text-[#13416B]': activeAccordion === 1 }"></i>
                        </button>
                        <div x-show="activeAccordion === 1" x-collapse x-cloak>
                            <div class="px-4 pb-4 md:px-3 md:pb-3 lg:px-6 lg:pb-6 text-slate-600 leading-relaxed border-t border-slate-100 pt-3 lg:pt-4 text-xs lg:text-base">
                                Aplikasi ini ditujukan khusus bagi para pemangku kepentingan ketenagakerjaan,
                                termasuk Super Admin, Admin Pusat, Admin Instansi Provinsi, Admin Instansi
                                Kabupaten/Kota, dan Pengguna ASN (Aparatur Sipil Negara) selaku perencana di daerah.
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-2xl overflow-hidden transition-all hover:border-[#13416B]/30 hover:shadow-sm"
                        :class="{ 'border-[#13416B]/40 shadow-md bg-white': activeAccordion === 2 }">
                        <button @click="activeAccordion = activeAccordion === 2 ? null : 2"
                            class="w-full px-3 py-3 md:px-3 md:py-3 lg:px-6 lg:py-5 text-left flex items-center justify-between focus:outline-none">
                            <h3 class="font-bold text-slate-800 text-sm sm:text-base md:text-sm lg:text-lg pr-4"
                                :class="{ 'text-[#13416B]': activeAccordion === 2 }">
                                Bagaimana cara mendaftar atau masuk ke dalam aplikasi?
                            </h3>
                            <i class="fas fa-chevron-down text-slate-400 transition-transform duration-300 shrink-0"
                                :class="{ 'rotate-180 text-[#13416B]': activeAccordion === 2 }"></i>
                        </button>
                        <div x-show="activeAccordion === 2" x-collapse x-cloak>
                            <div class="px-4 pb-4 md:px-3 md:pb-3 lg:px-6 lg:pb-6 text-slate-600 leading-relaxed border-t border-slate-100 pt-3 lg:pt-4 text-xs lg:text-base">
                                SIRENATA terintegrasi dengan sistem <strong>Single Sign-On (SSO)</strong> Kemnaker.
                                Anda dapat langsung masuk menggunakan akun <strong>SIAPKerja ID</strong> yang telah
                                terdaftar. Jika Anda mewakili instansi daerah, hubungi Admin Pusat untuk penyesuaian
                                hak akses.
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-2xl overflow-hidden transition-all hover:border-[#13416B]/30 hover:shadow-sm"
                        :class="{ 'border-[#13416B]/40 shadow-md bg-white': activeAccordion === 3 }">
                        <button @click="activeAccordion = activeAccordion === 3 ? null : 3"
                            class="w-full px-3 py-3 md:px-3 md:py-3 lg:px-6 lg:py-5 text-left flex items-center justify-between focus:outline-none">
                            <h3 class="font-bold text-slate-800 text-sm sm:text-base md:text-sm lg:text-lg pr-4"
                                :class="{ 'text-[#13416B]': activeAccordion === 3 }">
                                Apa perbedaan RTK Makro, RTK Mikro, dan IPK?
                            </h3>
                            <i class="fas fa-chevron-down text-slate-400 transition-transform duration-300 shrink-0"
                                :class="{ 'rotate-180 text-[#13416B]': activeAccordion === 3 }"></i>
                        </button>
                        <div x-show="activeAccordion === 3" x-collapse x-cloak>
                            <div class="px-4 pb-4 md:px-3 md:pb-3 lg:px-6 lg:pb-6 text-slate-600 leading-relaxed border-t border-slate-100 pt-3 lg:pt-4 text-xs lg:text-base">
                                <ul class="list-disc pl-5 space-y-2">
                                    <li><strong>RTK Makro:</strong> Proyeksi tenaga kerja di tingkat wilayah (Nasional/Provinsi/Kabupaten/Kota) berdasarkan ekonomi makro.</li>
                                    <li><strong>RTK Mikro:</strong> Analisis kebutuhan pegawai/tenaga kerja spesifik di dalam internal suatu instansi atau perusahaan.</li>
                                    <li><strong>IPK:</strong> Indeks Pembangunan Ketenagakerjaan, yaitu pengukuran capaian kinerja daerah berdasarkan 7 indikator utama ketenagakerjaan.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-2xl overflow-hidden transition-all hover:border-[#13416B]/30 hover:shadow-sm"
                        :class="{ 'border-[#13416B]/40 shadow-md bg-white': activeAccordion === 4 }">
                        <button @click="activeAccordion = activeAccordion === 4 ? null : 4"
                            class="w-full px-3 py-3 md:px-3 md:py-3 lg:px-6 lg:py-5 text-left flex items-center justify-between focus:outline-none">
                            <h3 class="font-bold text-slate-800 text-sm sm:text-base md:text-sm lg:text-lg pr-4"
                                :class="{ 'text-[#13416B]': activeAccordion === 4 }">
                                Apa fungsi fitur LMS Terintegrasi?
                            </h3>
                            <i class="fas fa-chevron-down text-slate-400 transition-transform duration-300 shrink-0"
                                :class="{ 'rotate-180 text-[#13416B]': activeAccordion === 4 }"></i>
                        </button>
                        <div x-show="activeAccordion === 4" x-collapse x-cloak>
                            <div class="px-4 pb-4 md:px-3 md:pb-3 lg:px-6 lg:pb-6 text-slate-600 leading-relaxed border-t border-slate-100 pt-3 lg:pt-4 text-xs lg:text-base">
                                Fitur LMS difungsikan sebagai sarana transfer pengetahuan dari pusat ke daerah.
                                Pengguna dapat mengikuti kursus interaktif secara mandiri untuk meningkatkan
                                kompetensi terkait perencanaan, serta mendapatkan <strong>sertifikat resmi</strong>
                                setelah lulus ujian (post-test).
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan (40%): Ilustrasi Bantuan + Grounded Floating UI (Opsi 1) -->
            <div class="order-1 lg:order-2 relative hidden lg:flex h-[460px] xl:h-[500px] items-center justify-center reveal-right">
                {{-- Ornamen Lingkaran Putus-Putus --}}
                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 h-[340px] w-[340px] xl:h-[380px] xl:w-[380px] rounded-full border border-[#13416B]/15 border-dashed animate-[spin_55s_linear_infinite]"></div>

                {{-- Blob Amber Bersih (Tanpa Garis Putih agar Siluet Kemeja Tetap Tajam) --}}
                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-[52%] h-[285px] w-[285px] xl:h-[325px] xl:w-[325px] bg-gradient-to-tr from-amber-400 via-amber-300 to-amber-200 opacity-85"
                    style="border-radius: 56% 44% 38% 62% / 42% 52% 48% 58%;">
                </div>

                {{-- Garis Lengkung Dekoratif Penghubung --}}
                <svg class="absolute inset-0 h-full w-full opacity-45 pointer-events-none" viewBox="0 0 460 500" fill="none" aria-hidden="true">
                    <path d="M58 360C110 165 235 88 402 155" stroke="#13416B" stroke-width="1.5" stroke-dasharray="5 8" />
                    <circle cx="58" cy="360" r="5" fill="#F59E0B" />
                    <circle cx="402" cy="155" r="5" fill="#13416B" />
                </svg>

                {{-- Ilustrasi Karakter Mirrored Menghadap Kiri --}}
                <div class="relative z-10 w-full max-w-[330px] xl:max-w-[380px] drop-shadow-2xl">
                    <div class="relative">
                        <img src="{{ asset('images/FAQ_mirrored.webp') }}" alt="Pusat Bantuan Kemnaker"
                            class="relative z-10 w-full h-auto object-contain"
                            style="-webkit-mask-image: linear-gradient(to bottom, black 87%, transparent 100%); mask-image: linear-gradient(to bottom, black 87%, transparent 100%);">
                        <div class="pointer-events-none absolute inset-x-[-6%] bottom-0 h-14 bg-gradient-to-t from-white via-white/60 to-transparent blur-sm"></div>
                    </div>
                </div>

                {{-- Floating Anchor Card Kiri Bawah: Integrasi SIAPKerja --}}
                <div class="absolute bottom-4 left-0 xl:left-2 z-20 flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white/95 backdrop-blur-xs px-3.5 py-3 shadow-xl transition-all duration-300 hover:scale-105">
                    <img src="{{ asset('images/siapkerja.webp') }}" alt="SIAPKerja"
                        class="w-10 h-10 rounded-xl object-contain shrink-0 border border-slate-100">
                    <div>
                        <p class="text-sm font-extrabold text-[#13416B] leading-tight">SIAPKerja ID</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">1 akun untuk semua layanan</p>
                    </div>
                </div>

                {{-- Floating Chat Bubble Kanan Bawah: Pusat Bantuan (Seragam dengan Agenda Pembelajaran) --}}
                <a href="https://bantuan.kemnaker.go.id/" target="_blank" rel="noopener noreferrer"
                    class="absolute bottom-22 right-0 xl:right-2 z-20 flex items-center gap-3 border border-white/80 bg-[#13416B] px-3.5 py-2.5 text-white shadow-xl transition-all duration-300 hover:scale-105"
                    style="border-radius: 18px 18px 18px 3px;">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-400 text-[#13416B] shrink-0">
                        <i class="fas fa-headset text-sm"></i>
                    </span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/70 mb-0.5">Pusat Bantuan</p>
                        <p class="text-xs sm:text-sm font-bold text-white leading-none">Siap Membantu</p>
                    </div>
                </a>
            </div>

        </div>
    </div>
</section>
