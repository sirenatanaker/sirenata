<section id="faq" class="relative py-16 sm:py-20 lg:py-24 bg-white border-t border-slate-200 overflow-hidden">
    {{-- Latar Ilustrasi Vektor Layanan Konsultasi & Bantuan Sisi Kanan Atas --}}
    <div class="hidden lg:block absolute top-0 right-0 w-[62%] xl:w-[60%] h-[380px] xl:h-[420px] pointer-events-none select-none overflow-hidden"
        aria-hidden="true">
        <img src="{{ asset('images/faq_hero_bg.webp') }}"
            alt=""
            width="960" height="420"
            loading="lazy"
            class="w-full h-full object-cover object-right opacity-95" />
        <div class="absolute inset-y-0 left-0 w-32 bg-gradient-to-r from-white via-white/60 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-white via-white/75 to-transparent"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- Header Section Rata Kiri (Selaras dengan Layanan Utama) --}}
        <div class="max-w-xl lg:max-w-[44%] mb-10 lg:mb-12 text-left reveal-left">
            <h2 class="font-['Oswald',sans-serif] text-3xl sm:text-4xl lg:text-[46px] font-semibold text-slate-900 mb-3 leading-[1.18]">
                Pertanyaan yang Sering <br class="hidden sm:inline">
                <span class="text-[#13416B]">Diajukan</span>
            </h2>
            <p class="text-slate-600 text-base sm:text-[17px] leading-relaxed">
                Temukan jawaban cepat seputar penggunaan SIRENATA, atau kunjungi
                <a href="https://bantuan.kemnaker.go.id/" target="_blank" rel="noopener noreferrer"
                    class="font-semibold text-[#13416B] hover:text-[#0B5CFF] underline underline-offset-4 decoration-slate-300 hover:decoration-[#0B5CFF] transition-colors">
                    Pusat Bantuan Kemnaker
                </a>
                untuk kendala teknis lainnya.
            </p>
        </div>

        {{-- Panel FAQ Putih 1 Kolom (Overlapping Ilustrasi Kanan Atas) --}}
        <div x-data="{ activeAccordion: 1 }"
            class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden reveal-up">
            <div class="divide-y divide-slate-200">

                {{-- Item 1 --}}
                <div class="p-6 sm:px-8 sm:py-6 lg:px-10 lg:py-7 transition-colors duration-200"
                    :class="activeAccordion === 1 ? 'bg-slate-50/70' : 'hover:bg-slate-50/50'">
                    <button type="button"
                        @click="activeAccordion = activeAccordion === 1 ? null : 1"
                        :aria-expanded="(activeAccordion === 1).toString()"
                        aria-controls="faq-panel-1"
                        class="w-full text-left flex items-center justify-between gap-4 cursor-pointer group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/35 rounded-md">
                        <span class="text-base lg:text-lg font-bold text-slate-900 leading-snug group-hover:text-[#13416B] transition-colors"
                            :class="{ 'text-[#13416B]': activeAccordion === 1 }">
                            Siapa saja yang dapat menggunakan aplikasi SIRENATA?
                        </span>
                        <span class="w-8 h-8 rounded-md border border-slate-200 bg-white inline-flex items-center justify-center text-slate-500 group-hover:text-[#13416B] group-hover:border-slate-300 shrink-0 transition-colors">
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200"
                                :class="{ 'rotate-180 text-[#13416B]': activeAccordion === 1 }"
                                aria-hidden="true"></i>
                        </span>
                    </button>
                    <div id="faq-panel-1" x-show="activeAccordion === 1" x-collapse x-cloak>
                        <div class="pt-3.5 max-w-4xl text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                            Aplikasi ini ditujukan bagi para pemangku kepentingan ketenagakerjaan, termasuk Super Admin, Admin Pusat, Admin Instansi Provinsi, Admin Instansi Kabupaten/Kota, serta ASN (Aparatur Sipil Negara) perencana ketenagakerjaan di daerah.
                        </div>
                    </div>
                </div>

                {{-- Item 2 --}}
                <div class="p-6 sm:px-8 sm:py-6 lg:px-10 lg:py-7 transition-colors duration-200"
                    :class="activeAccordion === 2 ? 'bg-slate-50/70' : 'hover:bg-slate-50/50'">
                    <button type="button"
                        @click="activeAccordion = activeAccordion === 2 ? null : 2"
                        :aria-expanded="(activeAccordion === 2).toString()"
                        aria-controls="faq-panel-2"
                        class="w-full text-left flex items-center justify-between gap-4 cursor-pointer group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/35 rounded-md">
                        <span class="text-base lg:text-lg font-bold text-slate-900 leading-snug group-hover:text-[#13416B] transition-colors"
                            :class="{ 'text-[#13416B]': activeAccordion === 2 }">
                            Bagaimana cara mendaftar atau masuk ke dalam aplikasi?
                        </span>
                        <span class="w-8 h-8 rounded-md border border-slate-200 bg-white inline-flex items-center justify-center text-slate-500 group-hover:text-[#13416B] group-hover:border-slate-300 shrink-0 transition-colors">
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200"
                                :class="{ 'rotate-180 text-[#13416B]': activeAccordion === 2 }"
                                aria-hidden="true"></i>
                        </span>
                    </button>
                    <div id="faq-panel-2" x-show="activeAccordion === 2" x-collapse x-cloak>
                        <div class="pt-3.5 max-w-4xl text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                            Peserta pembelajaran dapat langsung masuk menggunakan akun <strong class="font-semibold text-slate-800">SIAPkerja</strong> yang sudah terdaftar. Untuk akun pengelola atau admin instansi daerah, pendaftaran dan pengaturan hak akses dilakukan melalui Super Admin SIRENATA.
                        </div>
                    </div>
                </div>

                {{-- Item 3 --}}
                <div class="p-6 sm:px-8 sm:py-6 lg:px-10 lg:py-7 transition-colors duration-200"
                    :class="activeAccordion === 3 ? 'bg-slate-50/70' : 'hover:bg-slate-50/50'">
                    <button type="button"
                        @click="activeAccordion = activeAccordion === 3 ? null : 3"
                        :aria-expanded="(activeAccordion === 3).toString()"
                        aria-controls="faq-panel-3"
                        class="w-full text-left flex items-center justify-between gap-4 cursor-pointer group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/35 rounded-md">
                        <span class="text-base lg:text-lg font-bold text-slate-900 leading-snug group-hover:text-[#13416B] transition-colors"
                            :class="{ 'text-[#13416B]': activeAccordion === 3 }">
                            Apa perbedaan RTK Makro, RTK Mikro, dan IPK?
                        </span>
                        <span class="w-8 h-8 rounded-md border border-slate-200 bg-white inline-flex items-center justify-center text-slate-500 group-hover:text-[#13416B] group-hover:border-slate-300 shrink-0 transition-colors">
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200"
                                :class="{ 'rotate-180 text-[#13416B]': activeAccordion === 3 }"
                                aria-hidden="true"></i>
                        </span>
                    </button>
                    <div id="faq-panel-3" x-show="activeAccordion === 3" x-collapse x-cloak>
                        <div class="pt-3.5 max-w-4xl text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                            <ul class="list-disc pl-5 space-y-2">
                                <li><strong class="font-semibold text-slate-800">RTK Makro:</strong> Proyeksi tenaga kerja di tingkat wilayah (Nasional, Provinsi, Kabupaten/Kota) berdasarkan indikator ekonomi makro.</li>
                                <li><strong class="font-semibold text-slate-800">RTK Mikro:</strong> Analisis kebutuhan tenaga kerja spesifik di dalam internal suatu instansi atau perusahaan.</li>
                                <li><strong class="font-semibold text-slate-800">IPK:</strong> Indeks Pembangunan Ketenagakerjaan untuk mengukur capaian kinerja ketenagakerjaan daerah.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Item 4 --}}
                <div class="p-6 sm:px-8 sm:py-6 lg:px-10 lg:py-7 transition-colors duration-200"
                    :class="activeAccordion === 4 ? 'bg-slate-50/70' : 'hover:bg-slate-50/50'">
                    <button type="button"
                        @click="activeAccordion = activeAccordion === 4 ? null : 4"
                        :aria-expanded="(activeAccordion === 4).toString()"
                        aria-controls="faq-panel-4"
                        class="w-full text-left flex items-center justify-between gap-4 cursor-pointer group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/35 rounded-md">
                        <span class="text-base lg:text-lg font-bold text-slate-900 leading-snug group-hover:text-[#13416B] transition-colors"
                            :class="{ 'text-[#13416B]': activeAccordion === 4 }">
                            Apa fungsi fitur LMS Terintegrasi?
                        </span>
                        <span class="w-8 h-8 rounded-md border border-slate-200 bg-white inline-flex items-center justify-center text-slate-500 group-hover:text-[#13416B] group-hover:border-slate-300 shrink-0 transition-colors">
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200"
                                :class="{ 'rotate-180 text-[#13416B]': activeAccordion === 4 }"
                                aria-hidden="true"></i>
                        </span>
                    </button>
                    <div id="faq-panel-4" x-show="activeAccordion === 4" x-collapse x-cloak>
                        <div class="pt-3.5 max-w-4xl text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                            Fitur LMS menjadi sarana peningkatan kapasitas dari pusat ke daerah. Peserta dapat mengikuti pembelajaran terjadwal, mengakses materi mandiri, mengikuti sesi Zoom, serta memperoleh <strong class="font-semibold text-slate-800">sertifikat resmi</strong> setelah menyelesaikan evaluasi (post-test).
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
