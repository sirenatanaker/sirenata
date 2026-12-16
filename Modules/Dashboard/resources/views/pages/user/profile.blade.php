<x-dashboard::layouts.dashboard title="Profil Saya">

    <script>
        function userProfilePage() {
            return {
                tab: (window.location.hash === '#pengaturan' || window.location.hash === '#settings')
                    ? 'settings'
                    : ((window.location.hash === '#certificates' || window.location.hash === '#sertifikat')
                        ? 'certificates'
                        : 'personal'),
                isDark: window.isDarkMode ? window.isDarkMode() : false,
                readerPrefs: {
                    fontSize: 'normal',
                    fontFamily: 'sans',
                    lineHeight: '1.5',
                    textAlign: 'left',
                    paperTheme: 'white',
                    fontWeight: 'normal'
                },
                savedFeedback: false,
                feedbackTimer: null,
                showScrollTop: false,
                avatarUrl: @js($user->avatar_url),
                avatarUploading: false,
                avatarMessage: '',
                avatarError: '',
                avatarTimer: null,

                init() {
                    this.scrollToActiveTab();
                    if (window.location.hash) {
                        this.scrollDownToTabs(150);
                        this.scrollDownToTabs(400);
                    }

                    window.addEventListener('hashchange', () => {
                        const hash = window.location.hash;
                        if (hash === '#pengaturan' || hash === '#settings') {
                            this.tab = 'settings';
                        } else if (hash === '#certificates' || hash === '#sertifikat') {
                            this.tab = 'certificates';
                        } else if (hash === '#personal' || hash === '#informasi') {
                            this.tab = 'personal';
                        }
                        this.scrollToActiveTab();
                        this.scrollDownToTabs(50);
                        this.$nextTick(() => this.checkPreviewReached());
                    });

                    const saved = localStorage.getItem('sirenata_reading_prefs');
                    if (saved) {
                        try {
                            const parsed = JSON.parse(saved);
                            this.readerPrefs = Object.assign(this.readerPrefs, parsed);
                        } catch (e) {}
                    }

                    this.$watch('tab', (val) => {
                        this.scrollToActiveTab();
                        if (val !== 'settings') {
                            this.showScrollTop = false;
                        } else {
                            this.$nextTick(() => this.checkPreviewReached());
                        }
                    });

                    let scrollTicking = false;
                    window.addEventListener('scroll', () => {
                        if (!scrollTicking) {
                            window.requestAnimationFrame(() => {
                                this.checkPreviewReached();
                                scrollTicking = false;
                            });
                            scrollTicking = true;
                        }
                    }, { passive: true });

                    window.addEventListener('resize', () => {
                        this.checkPreviewReached();
                    }, { passive: true });
                },

                checkPreviewReached() {
                    if (this.tab !== 'settings') {
                        this.showScrollTop = false;
                        return;
                    }
                    const el = document.getElementById('preview-section');
                    if (!el) {
                        this.showScrollTop = false;
                        return;
                    }
                    const rect = el.getBoundingClientRect();
                    if (window.innerWidth < 1024) {
                        // Pada mobile/tablet, pratinjau berada di bawah controls
                        this.showScrollTop = rect.top <= (window.innerHeight * 0.85) && window.scrollY > 120;
                    } else {
                        // Pada desktop (2 kolom), muncul jika halaman ter-scroll ke bawah
                        this.showScrollTop = window.scrollY > 350;
                    }
                },

                setDarkMode(enabled) {
                    if (window.setDarkMode) {
                        window.setDarkMode(enabled);
                        this.isDark = enabled;
                        this.showSavedToast();
                    }
                },

                updatePref(key, value) {
                    this.readerPrefs[key] = value;
                    this.persist();
                },

                resetPrefs() {
                    this.readerPrefs = {
                        fontSize: 'normal',
                        fontFamily: 'sans',
                        lineHeight: '1.5',
                        textAlign: 'left',
                        paperTheme: 'white',
                        fontWeight: 'normal'
                    };
                    this.persist();
                    this.setDarkMode(false);
                },

                selectPaperTheme(theme) {
                    this.updatePref('paperTheme', theme);
                },

                scrollToActiveTab() {
                    this.$nextTick(() => {
                        const container = this.$refs.tabContainer;
                        const activeBtn = container?.querySelector(`[data-tab='${this.tab}']`);
                        if (activeBtn && container) {
                            const scrollLeft = activeBtn.offsetLeft - (container.clientWidth / 2) + (activeBtn.clientWidth / 2);
                            container.scrollTo({ left: Math.max(0, scrollLeft), behavior: 'smooth' });
                        }
                    });
                },

                scrollDownToTabs(delay = 50) {
                    setTimeout(() => {
                        const tabsEl = document.getElementById('profile-tabs-section');
                        if (tabsEl) {
                            const navbarOffset = window.innerWidth >= 640 ? 95 : 85;
                            const elementPosition = tabsEl.getBoundingClientRect().top;
                            const offsetPosition = elementPosition + window.pageYOffset - navbarOffset;
                            window.scrollTo({
                                top: Math.max(0, offsetPosition),
                                behavior: 'smooth'
                            });
                        }
                    }, delay);
                },

                handleTabSwitch(targetTab) {
                    this.tab = targetTab;
                    const hashTarget = targetTab === 'settings' ? 'pengaturan' : (targetTab === 'certificates' ? 'certificates' : 'personal');
                    if (window.location.hash !== '#' + hashTarget) {
                        try {
                            history.replaceState(null, null, '#' + hashTarget);
                        } catch (e) {
                            window.location.hash = hashTarget;
                        }
                    }
                    this.scrollToActiveTab();
                    this.scrollDownToTabs(50);
                },

                getLineHeightClass() {
                    const lh = this.readerPrefs.lineHeight;
                    if (lh === '1' || lh === '1.0') return 'reader-leading-1-0';
                    if (lh === '1.2') return 'reader-leading-1-2';
                    if (lh === '2' || lh === '2.0' || lh === 'loose') return 'reader-leading-2-0';
                    if (lh === '2.5') return 'reader-leading-2-5';
                    return 'reader-leading-1-5';
                },

                persist() {
                    localStorage.setItem('sirenata_reading_prefs', JSON.stringify(this.readerPrefs));
                    this.showSavedToast();
                },

                showSavedToast() {
                    this.savedFeedback = true;
                    if (this.feedbackTimer) clearTimeout(this.feedbackTimer);
                    this.feedbackTimer = setTimeout(() => {
                        this.savedFeedback = false;
                    }, 2000);
                },

                async compressAvatarFile(file) {
                    const maxBytes = 500 * 1024;
                    const allowedTypes = ['image/jpeg', 'image/png'];
                    const ext = (file.name.split('.').pop() || '').toLowerCase();
                    if (!allowedTypes.includes(file.type) && !['jpg', 'jpeg', 'png'].includes(ext)) {
                        throw new Error('Format foto harus JPG, JPEG, atau PNG.');
                    }

                    const img = await new Promise((resolve, reject) => {
                        const url = URL.createObjectURL(file);
                        const image = new Image();
                        image.onload = () => { URL.revokeObjectURL(url); resolve(image); };
                        image.onerror = () => { URL.revokeObjectURL(url); reject(new Error('Gagal membaca berkas gambar.')); };
                        image.src = url;
                    });

                    const side = Math.min(img.naturalWidth || img.width, img.naturalHeight || img.height);
                    const sx = Math.floor(((img.naturalWidth || img.width) - side) / 2);
                    const sy = Math.floor(((img.naturalHeight || img.height) - side) / 2);

                    const renderBlob = (dim, mime, quality) => new Promise((resolve, reject) => {
                        const targetDim = Math.min(side, dim);
                        const canvas = document.createElement('canvas');
                        canvas.width = targetDim;
                        canvas.height = targetDim;
                        const ctx = canvas.getContext('2d');
                        if (!ctx) { reject(new Error('Browser tidak mendukung kompresi gambar.')); return; }
                        if (mime === 'image/jpeg') {
                            ctx.fillStyle = '#FFFFFF';
                            ctx.fillRect(0, 0, targetDim, targetDim);
                        }
                        ctx.drawImage(img, sx, sy, side, side, 0, 0, targetDim, targetDim);
                        canvas.toBlob(
                            (blob) => blob ? resolve(blob) : reject(new Error('Gagal mengompres gambar.')),
                            mime,
                            quality
                        );
                    });

                    // Pertahankan PNG jika ukurannya sudah ringan setelah crop 512px
                    if (file.type === 'image/png' || ext === 'png') {
                        const pngBlob = await renderBlob(512, 'image/png');
                        if (pngBlob.size <= maxBytes) {
                            return new File([pngBlob], 'avatar.png', { type: 'image/png' });
                        }
                    }

                    const dims = [512, 384, 256];
                    const qualities = [0.85, 0.75, 0.65, 0.55, 0.45, 0.35];
                    for (const dim of dims) {
                        for (const q of qualities) {
                            const blob = await renderBlob(dim, 'image/jpeg', q);
                            if (blob.size <= maxBytes) {
                                return new File([blob], 'avatar.jpg', { type: 'image/jpeg' });
                            }
                        }
                    }

                    throw new Error('Ukuran gambar masih melebihi 500 KB setelah kompresi. Pilih foto lain.');
                },

                async handleAvatarSelected(event) {
                    const file = event.target.files?.[0];
                    event.target.value = '';
                    if (!file || this.avatarUploading) return;

                    this.avatarError = '';
                    this.avatarMessage = '';
                    this.avatarUploading = true;

                    try {
                        const compressedFile = await this.compressAvatarFile(file);
                        const formData = new FormData();
                        formData.append('avatar', compressedFile);

                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                        const response = await fetch(@js(route('user.profile.avatar')), {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: formData,
                        });

                        const data = await response.json().catch(() => ({}));
                        if (!response.ok || !data.success) {
                            const errMsg = data?.errors?.avatar?.[0] || data?.message || 'Gagal memperbarui foto profil.';
                            throw new Error(errMsg);
                        }

                        this.avatarUrl = data.avatar_url;
                        this.avatarMessage = 'Foto profil berhasil diperbarui.';
                        window.dispatchEvent(new CustomEvent('avatar-updated', { detail: { url: data.avatar_url } }));

                        if (this.avatarTimer) clearTimeout(this.avatarTimer);
                        this.avatarTimer = setTimeout(() => {
                            this.avatarMessage = '';
                        }, 3000);
                    } catch (err) {
                        this.avatarError = err?.message || 'Gagal mengunggah foto profil.';
                    } finally {
                        this.avatarUploading = false;
                    }
                }
            };
        }
    </script>

    <div class="p-0 sm:px-8 sm:py-8 lg:px-10 lg:py-10 max-w-full mx-auto" x-data="userProfilePage()" @dark-mode-toggled.window="isDark = $event.detail.isDark" x-on:switch-profile-tab.window="handleTabSwitch($event.detail.tab)">
        <div class="px-3 sm:px-0">
            <x-validation-errors class="mb-2" />
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 dark:border-slate-700 overflow-hidden mb-5 sm:mb-6">
            <div class="relative h-36 sm:h-44 md:h-48">
                <img src="{{ asset('images/login.jpg') }}" alt="" width="2256" height="1160" decoding="async" fetchpriority="high" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/10 dark:bg-black/30" aria-hidden="true"></div>
                <div class="absolute -bottom-12 sm:-bottom-16 md:-bottom-20 left-4 sm:left-6 md:left-10">
                    <div class="relative">
                        <img :src="avatarUrl"
                            src="{{ $user->avatar_url }}"
                            alt="Foto profil {{ $user->profile?->full_name ?? $user->name }}" width="160" height="160" decoding="async"
                            class="w-24 h-24 sm:w-32 sm:h-32 md:w-36 md:h-36 rounded-full border-4 border-white dark:border-slate-800 shadow-sm object-cover bg-slate-100">

                        <input type="file" x-ref="avatarInput"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            class="hidden"
                            @change="handleAvatarSelected($event)">

                        <button type="button"
                            @click="$refs.avatarInput.click()"
                            :disabled="avatarUploading"
                            aria-label="Ubah foto profil (JPG, JPEG, PNG maks 500 KB)"
                            title="Ubah foto profil (JPG, JPEG, PNG maks 500 KB)"
                            class="absolute bottom-0.5 right-0.5 sm:bottom-1 sm:right-1 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-[#13416B] hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-600 shadow-sm flex items-center justify-center transition-colors cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                            <i x-show="!avatarUploading" class="fas fa-camera text-xs sm:text-[13px]" aria-hidden="true"></i>
                            <i x-show="avatarUploading" x-cloak class="fas fa-circle-notch fa-spin text-xs text-[#13416B] dark:text-white" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-16 sm:pt-20 md:pt-24 px-5 sm:px-7 md:px-10 pb-6 sm:pb-7 text-left">
                <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight mb-2.5 sm:mb-3">
                    {{ $user->profile?->full_name ?? $user->name }}
                </h1>

                <div class="flex flex-wrap items-center justify-start gap-x-5 gap-y-2 text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                    <span class="inline-flex items-center gap-2">
                        <i class="fas fa-envelope text-slate-500 text-xs" aria-hidden="true"></i>
                        <span>{{ $user->email }}</span>
                    </span>
                    <span class="hidden sm:inline text-slate-300 dark:text-slate-600" aria-hidden="true">|</span>
                    <span class="inline-flex items-center gap-2">
                        <i class="fas fa-calendar text-slate-500 text-xs" aria-hidden="true"></i>
                        <span>Bergabung sejak {{ $user->created_at->translatedFormat('M Y') }}</span>
                    </span>
                </div>

                <p x-show="avatarMessage" x-cloak role="status" aria-live="polite"
                    class="mt-2.5 text-xs font-medium text-emerald-700 dark:text-emerald-400" x-text="avatarMessage"></p>
                <p x-show="avatarError" x-cloak role="alert"
                    class="mt-2.5 text-xs font-medium text-rose-700 dark:text-rose-400" x-text="avatarError"></p>
            </div>
        </div>

        <div id="profile-tabs-section" class="scroll-mt-20 sm:scroll-mt-24 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div x-ref="tabContainer" role="tablist" aria-label="Navigasi profil"
                class="flex gap-5 sm:gap-7 px-4 sm:px-7 pt-2 sm:pt-3 border-b border-slate-200 dark:border-slate-700 overflow-x-auto scroll-smooth [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                <button type="button" role="tab" :aria-selected="tab === 'personal'" data-tab="personal" @click="tab = 'personal'; window.location.hash = 'personal'"
                    :class="tab === 'personal' ? 'text-[#13416B] dark:text-white border-[#13416B] dark:border-white font-semibold' : 'text-slate-600 dark:text-slate-400 border-transparent hover:text-slate-900 dark:hover:text-white font-medium'"
                    class="shrink-0 min-h-[44px] inline-flex items-center gap-2 py-2.5 px-0.5 text-xs sm:text-sm border-b-2 -mb-px transition-colors whitespace-nowrap cursor-pointer">
                    <i class="fas fa-user text-xs" aria-hidden="true"></i>
                    <span>Informasi Saya</span>
                </button>
                <button type="button" role="tab" :aria-selected="tab === 'certificates'" data-tab="certificates" @click="tab = 'certificates'; window.location.hash = 'certificates'"
                    :class="tab === 'certificates' ? 'text-[#13416B] dark:text-white border-[#13416B] dark:border-white font-semibold' : 'text-slate-600 dark:text-slate-400 border-transparent hover:text-slate-900 dark:hover:text-white font-medium'"
                    class="shrink-0 min-h-[44px] inline-flex items-center gap-2 py-2.5 px-0.5 text-xs sm:text-sm border-b-2 -mb-px transition-colors whitespace-nowrap cursor-pointer">
                    <i class="fas fa-award text-xs" aria-hidden="true"></i>
                    <span>Sertifikat Saya</span>
                    <span class="text-xs tabular-nums" :class="tab === 'certificates' ? 'text-[#13416B]/80 dark:text-slate-300 font-semibold' : 'text-slate-400 font-normal'">{{ $stats['certificates'] }}</span>
                </button>
                <button type="button" role="tab" :aria-selected="tab === 'settings'" data-tab="settings" @click="tab = 'settings'; window.location.hash = 'pengaturan'"
                    :class="tab === 'settings' ? 'text-[#13416B] dark:text-white border-[#13416B] dark:border-white font-semibold' : 'text-slate-600 dark:text-slate-400 border-transparent hover:text-slate-900 dark:hover:text-white font-medium'"
                    class="shrink-0 min-h-[44px] inline-flex items-center gap-2 py-2.5 px-0.5 text-xs sm:text-sm border-b-2 -mb-px transition-colors whitespace-nowrap cursor-pointer">
                    <i class="fas fa-gear text-xs" aria-hidden="true"></i>
                    <span>Pengaturan</span>
                </button>
            </div>

            <div class="p-5 sm:p-7 lg:p-8">
                <!-- Tab: Personal (Informasi Saya) -->
                <div x-show="tab === 'personal'" x-cloak class="max-w-3xl">
                    @php
                        $ssoUser = ! empty($user->siapkerja_id);
                        $rawType = $user->profile?->institution_type;
                        $typeStr = is_object($rawType) ? ($rawType->value ?? '') : (string) $rawType;
                        if ($typeStr === 'kabkota') {
                            $typeStr = 'kab_kota';
                        }

                        $initialProvince = old('province_code', $user->scopeArea?->province_code ?? '');
                        $initialRegency = old('regency_code', $user->scopeArea?->regency_code ?? '');
                        $derivedAsal = in_array($typeStr, ['pusat', 'provinsi', 'kab_kota'], true)
                            ? $typeStr
                            : (!empty($initialRegency) ? 'kab_kota' : (!empty($initialProvince) ? 'provinsi' : ''));

                        $initialSector = old('sector', $typeStr === 'swasta' ? 'swasta' : 'instansi');
                        $initialAsal = old('asal_instansi', $derivedAsal);
                        $initialInstansi = old('instansi', $user->profile?->instansi ?? '');
                        $initialUnitKerja = old('unit_kerja', $user->profile?->unit_kerja ?? '');

                        $missingCertFields = $user->missingCertificateProfileFields();
                        $isProfileCompleteForCert = empty($missingCertFields);
                        $fromCertClaim = request()->boolean('complete_profile');
                        $returnToUrl = request()->query('return_to', old('return_to', ''));
                    @endphp

                    @if (!$isProfileCompleteForCert)
                        <div class="mb-6 rounded-md border border-amber-600 bg-amber-500 text-white px-4 py-3 shadow-xs flex items-start gap-3" role="alert">
                            <i class="fas fa-circle-exclamation text-white mt-0.5 text-sm shrink-0" aria-hidden="true"></i>
                            <p class="text-xs sm:text-sm leading-relaxed text-white">
                                <span class="font-bold">{{ $fromCertClaim ? 'Lengkapi profil untuk klaim sertifikat:' : 'Lengkapi data berikut sebelum mengklaim sertifikat:' }}</span>
                                {{ implode(', ', $missingCertFields) }}.
                            </p>
                        </div>
                    @endif

                    <form id="profilePersonalForm" action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data"
                        x-data="profileInstitutionForm({
                            sector: @js($initialSector),
                            asalInstansi: @js($initialAsal),
                            provinceCode: @js($initialProvince),
                            regencyCode: @js($initialRegency),
                            savedInstansi: @js($initialInstansi),
                            institutionsApiUrl: @js(route('api.masterdata.institutions.index')),
                            regenciesApiUrl: @js(route('user.get-regencies')),
                        })"
                        x-init="init()"
                        class="space-y-5">
                        @csrf
                        @if (!empty($returnToUrl))
                            <input type="hidden" name="return_to" value="{{ $returnToUrl }}">
                        @endif

                        <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">Informasi Saya</h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                            {{-- Nama Lengkap --}}
                            @if ($ssoUser)
                                <x-form.input name="full_name" label="Nama Lengkap" value="{{ $user->profile?->full_name ?? $user->name }}" disabled helper="Mengikuti nama akun SIAPKerja" class="rounded-md text-xs sm:text-sm" />
                            @else
                                <x-form.input name="full_name" label="Nama Lengkap" :required="true" value="{{ old('full_name', $user->profile?->full_name ?? $user->name) }}" class="rounded-md text-xs sm:text-sm" />
                            @endif

                            {{-- Email --}}
                            <x-form.input name="email" label="Email" value="{{ $user->email }}" readonly helper="Mengikuti akun login" class="bg-gray-100 dark:bg-slate-700/50 border border-gray-200 dark:border-slate-600 rounded-md cursor-not-allowed text-xs sm:text-sm" />
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                    Asal Pengguna <span class="text-red-500">*</span>
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                    <label
                                        class="flex items-start gap-3 p-3.5 rounded-md border cursor-pointer transition-all"
                                        :class="sector === 'instansi'
                                            ? 'border-[#13416B] bg-[#13416B]/[0.04] ring-1 ring-[#13416B]/20 dark:border-sky-400 dark:bg-sky-400/10'
                                            : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'">
                                        <input type="radio" name="sector" value="instansi" x-model="sector" @change="onSectorChange()"
                                            class="mt-0.5 text-[#13416B] focus:ring-[#13416B]">
                                        <span class="min-w-0">
                                            <span class="block text-xs sm:text-sm font-bold text-slate-800 dark:text-white">Instansi / Lembaga</span>
                                            <span class="block text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">Kementerian/lembaga pusat maupun instansi pemerintah daerah</span>
                                        </span>
                                    </label>
                                    <label
                                        class="flex items-start gap-3 p-3.5 rounded-md border cursor-pointer transition-all"
                                        :class="sector === 'swasta'
                                            ? 'border-[#13416B] bg-[#13416B]/[0.04] ring-1 ring-[#13416B]/20 dark:border-emerald-400 dark:bg-emerald-400/10'
                                            : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'">
                                        <input type="radio" name="sector" value="swasta" x-model="sector" @change="onSectorChange()"
                                            class="mt-0.5 text-[#13416B] focus:ring-[#13416B]">
                                        <span class="min-w-0">
                                            <span class="block text-xs sm:text-sm font-bold text-slate-800 dark:text-white">Swasta</span>
                                            <span class="block text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">Perusahaan, pelaku usaha, atau profesional non-pemerintah</span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            {{-- FORM INSTANSI / LEMBAGA --}}
                            <div x-show="sector === 'instansi'" class="space-y-5">
                                <div>
                                    <label class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                        Tingkat Instansi <span class="text-red-500">*</span>
                                    </label>
                                    <div class="grid grid-cols-3 gap-1.5 p-1 rounded-md bg-slate-100/90 dark:bg-slate-700/60 border border-slate-200/80 dark:border-slate-600/80 max-w-md">
                                        <label class="min-h-[44px] flex items-center justify-center py-2 px-3 rounded text-xs sm:text-sm font-semibold cursor-pointer transition-all"
                                            :class="asalInstansi === 'pusat' ? 'bg-white dark:bg-slate-800 text-[#13416B] dark:text-white shadow-2xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900'">
                                            <input type="radio" name="asal_instansi" value="pusat" x-model="asalInstansi" :disabled="sector !== 'instansi'" @change="onAsalChange()" class="sr-only">
                                            <span>Pusat</span>
                                        </label>
                                        <label class="min-h-[44px] flex items-center justify-center py-2 px-3 rounded text-xs sm:text-sm font-semibold cursor-pointer transition-all"
                                            :class="asalInstansi === 'provinsi' ? 'bg-white dark:bg-slate-800 text-[#13416B] dark:text-white shadow-2xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900'">
                                            <input type="radio" name="asal_instansi" value="provinsi" x-model="asalInstansi" :disabled="sector !== 'instansi'" @change="onAsalChange()" class="sr-only">
                                            <span>Provinsi</span>
                                        </label>
                                        <label class="min-h-[44px] flex items-center justify-center py-2 px-3 rounded text-xs sm:text-sm font-semibold cursor-pointer transition-all"
                                            :class="asalInstansi === 'kab_kota' ? 'bg-white dark:bg-slate-800 text-[#13416B] dark:text-white shadow-2xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900'">
                                            <input type="radio" name="asal_instansi" value="kab_kota" x-model="asalInstansi" :disabled="sector !== 'instansi'" @change="onAsalChange()" class="sr-only">
                                            <span>Kab/Kota</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                                    {{-- Provinsi (untuk Provinsi & Kab/Kota) --}}
                                    <div x-show="asalInstansi === 'provinsi' || asalInstansi === 'kab_kota'">
                                        <label for="profileInstansiProvinsi" class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                            Provinsi <span class="text-red-500">*</span>
                                        </label>
                                        <select id="profileInstansiProvinsi" name="province_code" x-model="provinceCode"
                                            :disabled="sector !== 'instansi' || !(asalInstansi === 'provinsi' || asalInstansi === 'kab_kota')"
                                            @change="onProvinceChange()"
                                            class="w-full h-10 sm:h-11 rounded-md border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 text-xs sm:text-sm text-slate-800 dark:text-white focus:border-[#13416B] focus:ring-[#13416B]">
                                            <option value="">Pilih Provinsi</option>
                                            @foreach ($provinces as $prov)
                                                <option value="{{ $prov->code }}">{{ $prov->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Kab/Kota (khusus Kab/Kota) --}}
                                    <div x-show="asalInstansi === 'kab_kota'">
                                        <label for="profileInstansiKabkota" class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                            Kabupaten / Kota <span class="text-red-500">*</span>
                                        </label>
                                        <select id="profileInstansiKabkota" name="regency_code" x-model="regencyCode"
                                            :disabled="sector !== 'instansi' || asalInstansi !== 'kab_kota'"
                                            @change="loadInstitutions()"
                                            class="w-full h-10 sm:h-11 rounded-md border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 text-xs sm:text-sm text-slate-800 dark:text-white focus:border-[#13416B] focus:ring-[#13416B]">
                                            <option value="">Pilih Kabupaten/Kota</option>
                                            <template x-for="reg in regencies" :key="reg.code">
                                                <option :value="reg.code" x-text="reg.name" :selected="reg.code == regencyCode"></option>
                                            </template>
                                        </select>
                                    </div>

                                    {{-- Nama Instansi / Kementerian / Lembaga --}}
                                    <div x-show="asalInstansi !== ''" class="sm:col-span-2">
                                        <label for="profileInstansiSelect" class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                            <span x-text="asalInstansi === 'pusat' ? 'Kementerian / Lembaga' : (asalInstansi === 'provinsi' ? 'Instansi (Provinsi)' : 'Instansi (Kabupaten/Kota)')"></span>
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <select id="profileInstansiSelect" name="instansi" x-model="selectedInstansi"
                                            :disabled="sector !== 'instansi' || asalInstansi === ''"
                                            class="w-full h-10 sm:h-11 rounded-md border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 text-xs sm:text-sm text-slate-800 dark:text-white focus:border-[#13416B] focus:ring-[#13416B]">
                                            <option value="" x-text="loadingInstitutions ? 'Memuat daftar instansi...' : 'Pilih Instansi'"></option>
                                            <template x-for="inst in institutions" :key="inst">
                                                <option :value="inst" x-text="inst" :selected="inst === selectedInstansi"></option>
                                            </template>
                                            <option value="lainnya">Lainnya (tulis manual jika belum terdaftar)</option>
                                        </select>
                                    </div>

                                    {{-- Instansi Manual jika pilih Lainnya --}}
                                    <div x-show="asalInstansi !== '' && selectedInstansi === 'lainnya'" class="sm:col-span-2">
                                        <label for="profileInstansiCustom" class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                            Nama Instansi (Manual) <span class="text-red-500">*</span>
                                        </label>
                                        <input id="profileInstansiCustom" type="text" name="instansi_lainnya" x-model="customInstansi"
                                            :disabled="sector !== 'instansi' || selectedInstansi !== 'lainnya'"
                                            placeholder="Masukkan nama lengkap instansi Anda"
                                            class="w-full h-10 sm:h-11 rounded-md border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 text-xs sm:text-sm text-slate-800 dark:text-white focus:border-[#13416B] focus:ring-[#13416B]">
                                    </div>

                                    {{-- Unit Kerja --}}
                                    <div class="sm:col-span-2">
                                        <label for="profileInstansiUnitKerja" class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                            Unit Kerja <span class="text-red-500">*</span>
                                        </label>
                                        <input id="profileInstansiUnitKerja" type="text" name="unit_kerja" value="{{ $initialUnitKerja }}"
                                            :disabled="sector !== 'instansi'"
                                            placeholder="Contoh: Pusat Pasar Kerja / Bidang Perencanaan SDM"
                                            class="w-full h-10 sm:h-11 rounded-md border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 text-xs sm:text-sm text-slate-800 dark:text-white focus:border-[#13416B] focus:ring-[#13416B]">
                                    </div>
                                </div>
                            </div>

                            {{-- FORM SWASTA --}}
                            <div x-show="sector === 'swasta'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                                <div class="sm:col-span-2">
                                    <label for="profileSwastaCompany" class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                        Nama Perusahaan / Lembaga Swasta <span class="text-red-500">*</span>
                                    </label>
                                    <input id="profileSwastaCompany" type="text" name="instansi" x-model="swastaCompany"
                                        :disabled="sector !== 'swasta'"
                                        placeholder="Contoh: PT Maju Bersama"
                                        class="w-full h-10 sm:h-11 rounded-md border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 text-xs sm:text-sm text-slate-800 dark:text-white focus:border-[#13416B] focus:ring-[#13416B]">
                                </div>

                                <div>
                                    <label for="profileSwastaProvinsi" class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                        Provinsi Domisili <span class="text-red-500">*</span>
                                    </label>
                                    <select id="profileSwastaProvinsi" name="province_code" x-model="provinceCode"
                                        :disabled="sector !== 'swasta'"
                                        @change="onProvinceChange()"
                                        class="w-full h-10 sm:h-11 rounded-md border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 text-xs sm:text-sm text-slate-800 dark:text-white focus:border-[#13416B] focus:ring-[#13416B]">
                                        <option value="">Pilih Provinsi</option>
                                        @foreach ($provinces as $prov)
                                            <option value="{{ $prov->code }}">{{ $prov->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="profileSwastaKabkota" class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                        Kabupaten / Kota Domisili <span class="text-red-500">*</span>
                                    </label>
                                    <select id="profileSwastaKabkota" name="regency_code" x-model="regencyCode"
                                        :disabled="sector !== 'swasta'"
                                        class="w-full h-10 sm:h-11 rounded-md border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 text-xs sm:text-sm text-slate-800 dark:text-white focus:border-[#13416B] focus:ring-[#13416B]">
                                        <option value="">Pilih Kabupaten/Kota</option>
                                        <template x-for="reg in regencies" :key="reg.code">
                                            <option :value="reg.code" x-text="reg.name" :selected="reg.code == regencyCode"></option>
                                        </template>
                                    </select>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="profileSwastaUnitKerja" class="block text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                        Divisi / Unit Kerja <span class="text-slate-600 dark:text-slate-400 font-normal">(Opsional)</span>
                                    </label>
                                    <input id="profileSwastaUnitKerja" type="text" name="unit_kerja" value="{{ $initialUnitKerja }}"
                                        :disabled="sector !== 'swasta'"
                                        placeholder="Contoh: Human Resources / Operasional"
                                        class="w-full h-10 sm:h-11 rounded-md border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 text-xs sm:text-sm text-slate-800 dark:text-white focus:border-[#13416B] focus:ring-[#13416B]">
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <x-button type="submit" variant="success" size="sm" class="min-h-[44px] rounded-md text-xs sm:text-sm px-5 py-2.5 font-bold cursor-pointer">
                                {{ !empty($returnToUrl) ? 'Simpan & Lanjutkan Klaim Sertifikat' : 'Simpan Perubahan' }}
                            </x-button>
                        </div>
                    </form>
                </div>

                <div x-show="tab === 'certificates'" x-cloak>
                    @if ($certificates->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($certificates as $certificate)
                                <article class="flex flex-col p-4 sm:p-5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:border-slate-300 dark:hover:border-slate-600 transition-colors">
                                    <h3 class="font-semibold text-sm sm:text-[15px] text-slate-900 dark:text-white leading-snug line-clamp-2 min-h-[2.5rem]" title="{{ $certificate->name }}">
                                        {{ $certificate->name }}
                                    </h3>

                                    <dl class="mt-3.5 py-2.5 border-y border-slate-100 dark:border-slate-700/60 space-y-1.5 text-xs">
                                        <div class="flex items-baseline justify-between gap-3">
                                            <dt class="text-slate-500 dark:text-slate-400 shrink-0">Kode Sertifikat</dt>
                                            <dd class="font-mono font-medium text-slate-800 dark:text-slate-200 truncate text-right">{{ $certificate->pivot->certificate_code }}</dd>
                                        </div>
                                        <div class="flex items-baseline justify-between gap-3">
                                            <dt class="text-slate-500 dark:text-slate-400 shrink-0">Tanggal Terbit</dt>
                                            <dd class="font-medium text-slate-700 dark:text-slate-300 tabular-nums text-right">
                                                {{ \Carbon\Carbon::parse($certificate->pivot->certificate_issued_at)->locale('id')->translatedFormat('d M Y') }}
                                            </dd>
                                        </div>
                                    </dl>

                                    <div class="mt-auto pt-4 grid {{ $certificate->pivot->certificate_file ? 'grid-cols-2' : 'grid-cols-1' }} gap-2.5">
                                        @if ($certificate->pivot->certificate_file)
                                            <a href="{{ Storage::url($certificate->pivot->certificate_file) }}" target="_blank" rel="noopener noreferrer" download
                                                class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2">
                                                <i class="fas fa-download text-xs" aria-hidden="true"></i>
                                                <span>Unduh</span>
                                            </a>
                                        @endif
                                        <a href="{{ route('user.course.my-course.detail', $certificate->slug) }}"
                                            class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center px-3 py-2 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                            Lihat Kursus
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="py-10 sm:py-12 px-5 text-center bg-slate-50/70 dark:bg-slate-700/30 rounded-xl border border-slate-200 dark:border-slate-700">
                            <h3 class="font-semibold text-sm sm:text-base text-slate-900 dark:text-white">Belum ada sertifikat</h3>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed">
                                Selesaikan pelatihan dan lulus evaluasi akhir untuk mengunduh e-Sertifikat di sini.
                            </p>
                            <a href="{{ route('user.course.my-course') }}"
                                class="mt-4 min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2">
                                Lihat Kursus Saya
                            </a>
                        </div>
                    @endif
                </div>

                <div x-show="tab === 'settings'" x-cloak>
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                        <div class="lg:col-span-7 divide-y divide-slate-100 dark:divide-slate-700/60">
                            <div class="pb-5">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="min-w-0">
                                        <span id="dark-mode-label" class="block text-sm font-semibold text-slate-900 dark:text-white">Tema Aplikasi</span>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                            <span x-show="!isDark">Mode terang dengan latar putih untuk penggunaan siang hari.</span>
                                            <span x-show="isDark">Mode gelap dengan latar redup untuk kenyamanan di malam hari.</span>
                                        </p>
                                    </div>

                                    <button type="button"
                                        role="switch"
                                        aria-labelledby="dark-mode-label"
                                        :aria-checked="isDark.toString()"
                                        @click="setDarkMode(!isDark)"
                                        class="relative inline-flex h-7 w-12 shrink-0 items-center rounded-full border-2 border-transparent transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2"
                                        :class="isDark ? 'bg-[#13416B]' : 'bg-slate-200 dark:bg-slate-700'">
                                        <span class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow-xs transform transition duration-200"
                                            :class="isDark ? 'translate-x-5' : 'translate-x-0.5'"></span>
                                    </button>
                                </div>
                            </div>

                            <div class="py-5">
                                <div class="flex items-baseline justify-between gap-2 mb-3">
                                    <span class="text-sm font-semibold text-slate-900 dark:text-white">Ukuran Huruf</span>
                                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400 tabular-nums" x-text="{ 'sm': '14px', 'normal': '16px', 'lg': '18px', 'xl': '20px' }[readerPrefs.fontSize]"></span>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    <button type="button" @click="updatePref('fontSize', 'sm')"
                                        class="min-h-[54px] px-3 py-2 rounded-lg border text-center transition-colors flex flex-col items-center justify-center gap-0.5 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                        :class="readerPrefs.fontSize === 'sm' ? 'border-[#13416B] bg-[#EEF5FC]/70 text-[#13416B] dark:border-white dark:bg-slate-700/60 dark:text-white' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'">
                                        <span class="text-xs font-semibold">Aa</span>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Kecil</span>
                                    </button>

                                    <button type="button" @click="updatePref('fontSize', 'normal')"
                                        class="min-h-[54px] px-3 py-2 rounded-lg border text-center transition-colors flex flex-col items-center justify-center gap-0.5 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                        :class="readerPrefs.fontSize === 'normal' ? 'border-[#13416B] bg-[#EEF5FC]/70 text-[#13416B] dark:border-white dark:bg-slate-700/60 dark:text-white' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'">
                                        <span class="text-sm font-semibold">Aa</span>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Standar</span>
                                    </button>

                                    <button type="button" @click="updatePref('fontSize', 'lg')"
                                        class="min-h-[54px] px-3 py-2 rounded-lg border text-center transition-colors flex flex-col items-center justify-center gap-0.5 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                        :class="readerPrefs.fontSize === 'lg' ? 'border-[#13416B] bg-[#EEF5FC]/70 text-[#13416B] dark:border-white dark:bg-slate-700/60 dark:text-white' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'">
                                        <span class="text-base font-semibold">Aa</span>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Besar</span>
                                    </button>

                                    <button type="button" @click="updatePref('fontSize', 'xl')"
                                        class="min-h-[54px] px-3 py-2 rounded-lg border text-center transition-colors flex flex-col items-center justify-center gap-0.5 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                        :class="readerPrefs.fontSize === 'xl' ? 'border-[#13416B] bg-[#EEF5FC]/70 text-[#13416B] dark:border-white dark:bg-slate-700/60 dark:text-white' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'">
                                        <span class="text-lg font-semibold leading-none">Aa</span>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Ekstra</span>
                                    </button>
                                </div>
                            </div>

                            <div class="py-5">
                                <span class="block text-sm font-semibold text-slate-900 dark:text-white mb-3">Jenis Huruf</span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <button type="button" @click="updatePref('fontFamily', 'sans')"
                                        class="text-left p-3.5 rounded-lg border transition-colors font-sans cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                        :class="readerPrefs.fontFamily === 'sans' ? 'border-[#13416B] bg-[#EEF5FC]/70 dark:border-white dark:bg-slate-700/60' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:border-slate-300'">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-base font-semibold text-slate-900 dark:text-white">Aa Bb 123</span>
                                            <span x-show="readerPrefs.fontFamily === 'sans'" class="text-xs font-semibold text-[#13416B] dark:text-white">Aktif</span>
                                        </div>
                                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 mt-1.5">Sans-Serif</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Ringkas dan tajam untuk bacaan layar.</p>
                                    </button>

                                    <button type="button" @click="updatePref('fontFamily', 'serif')"
                                        class="text-left p-3.5 rounded-lg border transition-colors font-serif cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                        :class="readerPrefs.fontFamily === 'serif' ? 'border-[#13416B] bg-[#EEF5FC]/70 dark:border-white dark:bg-slate-700/60' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:border-slate-300'">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-base font-semibold text-slate-900 dark:text-white">Aa Bb 123</span>
                                            <span x-show="readerPrefs.fontFamily === 'serif'" class="text-xs font-semibold text-[#13416B] dark:text-white font-sans">Aktif</span>
                                        </div>
                                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 mt-1.5 font-sans">Serif</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 font-sans">Nyaman untuk naskah panjang dan regulasi.</p>
                                    </button>
                                </div>
                            </div>

                            <div class="py-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <span class="block text-sm font-semibold text-slate-900 dark:text-white mb-2.5">Jarak Baris</span>
                                    <div class="grid grid-cols-5 gap-1.5">
                                        @foreach (['1.0' => 'Rapat (1.0)', '1.2' => 'Normal (1.2)', '1.5' => 'Sedang (1.5)', '2.0' => 'Lebar (2.0)', '2.5' => 'Sangat Lebar (2.5)'] as $lhVal => $lhTitle)
                                            <button type="button" @click="updatePref('lineHeight', '{{ $lhVal }}')"
                                                title="{{ $lhTitle }}"
                                                class="min-h-[44px] py-2 px-1 rounded-lg border text-xs font-semibold tabular-nums text-center transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                                :class="{{ $lhVal === '1.5' ? "(readerPrefs.lineHeight === '1.5' || readerPrefs.lineHeight === 'normal' || !readerPrefs.lineHeight)" : ($lhVal === '1.0' ? "(readerPrefs.lineHeight === '1.0' || readerPrefs.lineHeight === '1')" : ($lhVal === '2.0' ? "(readerPrefs.lineHeight === '2.0' || readerPrefs.lineHeight === '2' || readerPrefs.lineHeight === 'loose')" : "readerPrefs.lineHeight === '{$lhVal}'")) }} ? 'border-[#13416B] bg-[#EEF5FC]/70 text-[#13416B] dark:border-white dark:bg-slate-700/60 dark:text-white' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-slate-300'">
                                                {{ $lhVal }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <div>
                                    <span class="block text-sm font-semibold text-slate-900 dark:text-white mb-2.5">Perataan Teks</span>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" @click="updatePref('textAlign', 'left')"
                                            class="min-h-[44px] py-2 px-3 rounded-lg border text-xs font-semibold text-center transition-colors flex items-center justify-center gap-1.5 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                            :class="(readerPrefs.textAlign === 'left' || !readerPrefs.textAlign) ? 'border-[#13416B] bg-[#EEF5FC]/70 text-[#13416B] dark:border-white dark:bg-slate-700/60 dark:text-white' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-slate-300'">
                                            <i class="fas fa-align-left text-xs" aria-hidden="true"></i>
                                            <span>Rata Kiri</span>
                                        </button>
                                        <button type="button" @click="updatePref('textAlign', 'justify')"
                                            class="min-h-[44px] py-2 px-3 rounded-lg border text-xs font-semibold text-center transition-colors flex items-center justify-center gap-1.5 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                            :class="readerPrefs.textAlign === 'justify' ? 'border-[#13416B] bg-[#EEF5FC]/70 text-[#13416B] dark:border-white dark:bg-slate-700/60 dark:text-white' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-slate-300'">
                                            <i class="fas fa-align-justify text-xs" aria-hidden="true"></i>
                                            <span>Rata Kanan-Kiri</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <span class="block text-sm font-semibold text-slate-900 dark:text-white mb-2.5">Warna Kertas Baca</span>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" @click="selectPaperTheme('white')"
                                            class="min-h-[44px] py-2 px-3 rounded-lg border text-xs font-semibold text-center transition-colors flex items-center justify-center gap-2 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                            :class="(readerPrefs.paperTheme === 'white' || !readerPrefs.paperTheme) ? 'border-[#13416B] bg-[#EEF5FC]/70 text-[#13416B] dark:border-white dark:bg-slate-700/60 dark:text-white' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-slate-300'">
                                            <span class="w-3.5 h-3.5 rounded-full bg-white border border-slate-300 shrink-0" aria-hidden="true"></span>
                                            <span>Putih</span>
                                        </button>
                                        <button type="button" @click="selectPaperTheme('sepia')"
                                            class="min-h-[44px] py-2 px-3 rounded-lg border text-xs font-semibold text-center transition-colors flex items-center justify-center gap-2 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                            :class="readerPrefs.paperTheme === 'sepia' ? 'border-[#8C531B] bg-[#F8F1E5] text-[#4A3B2C]' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-slate-300'">
                                            <span class="w-3.5 h-3.5 rounded-full bg-[#F8F1E5] border border-[#D5C2A5] shrink-0" aria-hidden="true"></span>
                                            <span>Sepia</span>
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <span class="block text-sm font-semibold text-slate-900 dark:text-white mb-2.5">Ketebalan Huruf</span>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" @click="updatePref('fontWeight', 'normal')"
                                            class="min-h-[44px] py-2 px-3 rounded-lg border text-xs text-center transition-colors flex items-center justify-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                            :class="(readerPrefs.fontWeight === 'normal' || !readerPrefs.fontWeight) ? 'border-[#13416B] bg-[#EEF5FC]/70 text-[#13416B] font-semibold dark:border-white dark:bg-slate-700/60 dark:text-white' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-slate-300 font-normal'">
                                            Standar
                                        </button>
                                        <button type="button" @click="updatePref('fontWeight', 'medium')"
                                            class="min-h-[44px] py-2 px-3 rounded-lg border text-xs font-semibold text-center transition-colors flex items-center justify-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                            :class="readerPrefs.fontWeight === 'medium' ? 'border-[#13416B] bg-[#EEF5FC]/70 text-[#13416B] dark:border-white dark:bg-slate-700/60 dark:text-white' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-slate-300'">
                                            Lebih Pekat
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-5" id="preview-section">
                            <div class="sticky top-24">
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                                        Pratinjau Materi
                                    </span>
                                    <div class="flex items-center gap-2.5">
                                        <span x-show="savedFeedback" x-transition.opacity.duration.200ms
                                            role="status" aria-live="polite"
                                            class="text-xs font-medium text-emerald-700 dark:text-emerald-400">
                                            Tersimpan
                                        </span>
                                        <button type="button" @click="resetPrefs()"
                                            class="min-h-[36px] inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 rounded-lg transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                            title="Kembalikan semua preferensi ke standar">
                                            <i class="fas fa-rotate-left text-[11px]" aria-hidden="true"></i>
                                            <span>Reset</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="rounded-xl border overflow-hidden transition-colors duration-200 reader-container"
                                    :class="{
                                        'reader-theme-dark-sepia': isDark && readerPrefs.paperTheme === 'sepia',
                                        'reader-theme-dark': isDark && readerPrefs.paperTheme !== 'sepia',
                                        'reader-theme-sepia': !isDark && readerPrefs.paperTheme === 'sepia',
                                        'bg-white border-slate-200 text-slate-800': !isDark && readerPrefs.paperTheme !== 'sepia'
                                    }">

                                    <div class="p-4 sm:p-5 transition-all duration-200">
                                        <h4 class="font-bold leading-snug mb-2.5"
                                            :class="{
                                                'text-sm sm:text-base': readerPrefs.fontSize === 'sm',
                                                'text-base sm:text-lg': readerPrefs.fontSize === 'normal',
                                                'text-lg sm:text-xl': readerPrefs.fontSize === 'lg',
                                                'text-xl sm:text-2xl': readerPrefs.fontSize === 'xl',
                                                'font-serif': readerPrefs.fontFamily === 'serif',
                                                'font-sans': readerPrefs.fontFamily === 'sans'
                                            }">
                                            Prinsip Ergonomi &amp; Keselamatan Kerja
                                        </h4>

                                        <div class="quill-content-render"
                                            :class="[
                                                'reader-font-' + readerPrefs.fontSize,
                                                readerPrefs.fontFamily === 'serif' ? 'reader-font-serif' : 'reader-font-sans',
                                                getLineHeightClass(),
                                                readerPrefs.textAlign === 'justify' ? 'reader-align-justify' : 'reader-align-left',
                                                readerPrefs.fontWeight === 'medium' ? 'reader-weight-medium' : ''
                                            ]">
                                            <p class="mb-2.5">
                                                Penerapan standar ergonomi dan kenyamanan visual di lingkungan belajar digital terbukti menjaga fokus serta mengurangi ketegangan mata saat membaca materi berdurasi panjang.
                                            </p>

                                            <blockquote class="my-2.5">
                                                Kenyamanan membaca adalah fondasi utama penyerapan materi pelatihan teknis.
                                            </blockquote>

                                            <p class="mb-2">
                                                Langkah yang dianjurkan dalam sesi belajar daring:
                                            </p>
                                            <ul class="list-disc pl-5 space-y-1 mb-2">
                                                <li>Gunakan pencahayaan ruangan yang cukup dan hindari silau layar.</li>
                                                <li>Sesuaikan ukuran huruf agar nyaman dibaca tanpa mencondongkan badan.</li>
                                                <li>Istirahatkan mata secara berkala dengan aturan 20-20-20.</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="px-4 sm:px-5 py-2.5 border-t text-left text-xs reader-card-footer"
                                        :class="{
                                            'border-[#263346] bg-[#131A26] text-slate-300': isDark,
                                            'border-[#E6D9C5] bg-[#F3E8D7] text-[#4A3B2C]': !isDark && readerPrefs.paperTheme === 'sepia',
                                            'border-slate-100 bg-slate-50 text-slate-500': !isDark && readerPrefs.paperTheme !== 'sepia'
                                        }">
                                        Tampilan materi kursus akan otomatis mengikuti pengaturan ini.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button type="button"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            x-show="showScrollTop"
            x-cloak
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-6 scale-90"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-6 scale-90"
            class="fixed bottom-24 right-5 sm:right-6 md:bottom-8 md:right-8 z-40 min-h-[44px] inline-flex items-center gap-2 px-3.5 py-2.5 rounded-full bg-[#13416B] text-white hover:bg-[#0f3354] dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100 shadow-xl shadow-[#13416B]/20 dark:shadow-black/50 border border-white/20 dark:border-slate-300 transition-all duration-200 cursor-pointer group active:scale-95"
            aria-label="Kembali ke atas"
            title="Kembali ke atas">
            <i class="fas fa-arrow-up text-xs sm:text-sm group-hover:-translate-y-0.5 transition-transform" aria-hidden="true"></i>
            <span class="text-xs font-bold tracking-tight">Ke Atas</span>
        </button>
    </div>

    @push('styles')
        <style>
            @include('lms::partials.quill-content-style')
            @include('lms::partials.reader-styles')
        </style>
    @endpush

    @push('scripts')
        <script>
            function profileInstitutionForm(config) {
                return {
                    sector: config.sector || 'instansi',
                    asalInstansi: config.asalInstansi || '',
                    provinceCode: config.provinceCode || '',
                    regencyCode: config.regencyCode || '',
                    savedInstansi: config.savedInstansi || '',
                    selectedInstansi: '',
                    customInstansi: '',
                    swastaCompany: config.sector === 'swasta' ? (config.savedInstansi || '') : '',
                    regencies: [],
                    institutions: [],
                    loadingInstitutions: false,

                    async init() {
                        if (this.provinceCode && (this.sector === 'swasta' || this.asalInstansi === 'kab_kota')) {
                            await this.loadRegencies(true);
                        }
                        if (this.sector === 'instansi' && this.asalInstansi) {
                            await this.loadInstitutions(true);
                        }
                    },

                    onSectorChange() {
                        if (this.sector === 'swasta') {
                            if (this.provinceCode) {
                                this.loadRegencies(true);
                            }
                        } else if (this.asalInstansi) {
                            this.loadInstitutions(false);
                        }
                    },

                    async onAsalChange() {
                        this.selectedInstansi = '';
                        this.customInstansi = '';
                        this.institutions = [];

                        if (this.asalInstansi === 'pusat') {
                            await this.loadInstitutions(false);
                        } else if (this.asalInstansi === 'provinsi' && this.provinceCode) {
                            await this.loadInstitutions(false);
                        } else if (this.asalInstansi === 'kab_kota' && this.provinceCode) {
                            await this.loadRegencies(false);
                        }
                    },

                    async onProvinceChange() {
                        this.regencyCode = '';
                        this.regencies = [];

                        if (!this.provinceCode) {
                            if (this.sector === 'instansi' && this.asalInstansi !== 'pusat') {
                                this.institutions = [];
                                this.selectedInstansi = '';
                            }
                            return;
                        }

                        if (this.sector === 'swasta' || this.asalInstansi === 'kab_kota') {
                            await this.loadRegencies(false);
                        }

                        if (this.sector === 'instansi' && this.asalInstansi === 'provinsi') {
                            await this.loadInstitutions(false);
                        }
                    },

                    async loadRegencies(preserveSelection = false) {
                        if (!this.provinceCode) {
                            this.regencies = [];
                            return;
                        }
                        try {
                            const url = new URL(config.regenciesApiUrl, window.location.origin);
                            url.searchParams.set('province_code', this.provinceCode);
                            const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' } });
                            const json = await res.json();
                            this.regencies = json.success && Array.isArray(json.data) ? json.data : [];
                            if (!preserveSelection) {
                                this.regencyCode = '';
                            }
                        } catch (e) {
                            this.regencies = [];
                        }
                    },

                    async loadInstitutions(preserveSaved = false) {
                        if (this.sector !== 'instansi' || !this.asalInstansi) {
                            this.institutions = [];
                            return;
                        }
                        if (this.asalInstansi === 'provinsi' && !this.provinceCode) {
                            this.institutions = [];
                            return;
                        }
                        if (this.asalInstansi === 'kab_kota' && (!this.provinceCode || !this.regencyCode)) {
                            this.institutions = [];
                            return;
                        }

                        this.loadingInstitutions = true;
                        try {
                            const url = new URL(config.institutionsApiUrl, window.location.origin);
                            if (this.asalInstansi === 'pusat') {
                                url.searchParams.set('type', 'pusat');
                            } else {
                                url.searchParams.set('type', 'daerah');
                                url.searchParams.set('province_code', this.provinceCode);
                                if (this.asalInstansi === 'kab_kota') {
                                    url.searchParams.set('regency_code', this.regencyCode);
                                }
                                url.searchParams.set('regional_level', this.asalInstansi === 'kab_kota' ? 'kabkota' : 'provinsi');
                            }

                            const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' } });
                            const json = await res.json();
                            const names = (json.success && Array.isArray(json.data))
                                ? json.data
                                    .map(i => (i.name || '').trim())
                                    .filter(n => n !== '' && n.toLowerCase() !== 'lainnya')
                                : [];

                            if (preserveSaved && this.savedInstansi) {
                                if (!names.includes(this.savedInstansi)) {
                                    names.unshift(this.savedInstansi);
                                }
                                this.selectedInstansi = this.savedInstansi;
                            }

                            this.institutions = [...new Set(names)];
                        } catch (e) {
                            this.institutions = preserveSaved && this.savedInstansi ? [this.savedInstansi] : [];
                            if (preserveSaved && this.savedInstansi) {
                                this.selectedInstansi = this.savedInstansi;
                            }
                        } finally {
                            this.loadingInstitutions = false;
                        }
                    }
                };
            }
        </script>
    @endpush

</x-dashboard::layouts.dashboard>
