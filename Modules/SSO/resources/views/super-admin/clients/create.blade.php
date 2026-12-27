@php
    $hasStep1Error = $errors->hasAny(['name', 'app_url', 'redirect_uris', 'description']);
    $hasStep2Error = $errors->hasAny(['roles_pusat', 'roles_provinsi', 'roles_kabkota', 'roles_all']);
    $initialStep = (!$hasStep1Error && $hasStep2Error) ? 2 : 1;
@endphp

<x-dashboard::layouts.dashboard title="SIRENATA : Tambah Aplikasi SSO">
    <div class="px-0 py-2 sm:px-8 sm:py-6 lg:px-10 xl:px-12 max-w-full mx-auto space-y-5"
         x-data="{
             step: {{ $initialStep }},
             appName: @js((string) old('name', '')),
             goToStep(target) {
                 if (target === 2 && !this.validateStep1()) return;
                 this.step = target;
                 window.scrollTo({ top: 0, behavior: 'smooth' });
             },
             validateStep1() {
                 const fields = [
                     this.$refs.nameInput,
                     this.$refs.appUrlInput,
                     this.$refs.redirectUrisInput,
                 ];
                 for (const el of fields) {
                     if (el && !el.reportValidity()) {
                         el.focus();
                         return false;
                     }
                 }
                 return true;
             }
         }">

        <div class="px-4 sm:px-0">
            <x-breadcrumb :show-home="false" :items="[
                ['label' => 'Integrasi SSO', 'url' => route('super-admin.sso-clients.index')],
                ['label' => 'Tambah Aplikasi'],
            ]" />
        </div>

        <div class="px-4 sm:px-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-slate-900 tracking-tight"
                    style="font-family: 'Oswald', sans-serif;">
                    Tambah Aplikasi SSO
                </h1>
                <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                    Daftarkan aplikasi baru untuk mendapatkan Client ID dan Client Secret OAuth2.
                </p>
            </div>
            <a href="{{ route('super-admin.sso-clients.index') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[38px] px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors shrink-0 self-start sm:self-auto">
                <i class="fas fa-chevron-left text-xs text-slate-400" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
        </div>

        <div class="px-4 sm:px-0">
            <x-validation-errors />
        </div>

        <form action="{{ route('super-admin.sso-clients.store') }}" method="POST"
            class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 overflow-hidden">
            @csrf

            {{-- Stepper 2 Langkah --}}
            <div class="bg-slate-50/70 border-b border-slate-200 px-5 sm:px-7 py-4">
                <div class="flex items-center gap-3">
                    <button type="button" @click="goToStep(1)" class="flex items-center gap-2.5 cursor-pointer text-left">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold tabular-nums transition-colors shrink-0"
                              :class="step === 1 ? 'bg-[#0B5CFF] text-white' : 'bg-emerald-600 text-white'">
                            <template x-if="step > 1"><i class="fas fa-check text-[11px]"></i></template>
                            <template x-if="step === 1"><span>1</span></template>
                        </span>
                        <span class="text-xs sm:text-sm transition-colors"
                              :class="step === 1 ? 'text-slate-900 font-semibold' : 'text-slate-700 font-medium'">
                            Identitas Aplikasi
                        </span>
                    </button>

                    <div class="h-px flex-1 transition-colors"
                         :class="step >= 2 ? 'bg-emerald-500' : 'bg-slate-200'"></div>

                    <button type="button" @click="goToStep(2)" class="flex items-center gap-2.5 cursor-pointer text-left">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold tabular-nums transition-colors shrink-0"
                              :class="step === 2 ? 'bg-[#0B5CFF] text-white' : 'bg-white text-slate-500 border border-slate-300'">
                            2
                        </span>
                        <span class="text-xs sm:text-sm transition-colors"
                              :class="step === 2 ? 'text-slate-900 font-semibold' : 'text-slate-500 font-medium'">
                            Daftar Role Aplikasi
                        </span>
                    </button>
                </div>
            </div>

            {{-- LANGKAH 1: IDENTITAS APLIKASI --}}
            <div x-show="step === 1" x-cloak>
                <section class="p-5 sm:p-7 space-y-5">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Identitas Aplikasi</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Informasi dasar dan alamat callback OAuth2 aplikasi client.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <label for="nameInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Nama Aplikasi <span class="text-rose-600">*</span>
                            </label>
                            <input id="nameInput" x-ref="nameInput" type="text" name="name" x-model="appName" required
                                placeholder="Contoh: IPK Kemnaker"
                                class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                        </div>

                        <div>
                            <label for="appUrlInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                                URL Aplikasi <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                            </label>
                            <input id="appUrlInput" x-ref="appUrlInput" type="url" name="app_url" value="{{ old('app_url') }}"
                                placeholder="Contoh: https://ipk.kemnaker.go.id"
                                class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                        </div>
                    </div>

                    <div>
                        <label for="redirectUrisInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Redirect URI (Callback) <span class="text-rose-600">*</span>
                        </label>
                        <textarea id="redirectUrisInput" x-ref="redirectUrisInput" name="redirect_uris" rows="3" required
                            placeholder="https://ipk.kemnaker.go.id/auth/sirenata/callback"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-mono text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">{{ old('redirect_uris') }}</textarea>
                        <p class="text-xs text-slate-500 mt-1.5">
                            Pisahkan dengan baris baru jika lebih dari satu URL (misalnya URL staging dan production).
                        </p>
                    </div>

                    <div>
                        <label for="descriptionInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Deskripsi Singkat <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                        </label>
                        <input id="descriptionInput" type="text" name="description" value="{{ old('description') }}"
                            placeholder="Contoh: Aplikasi Informasi Pasar Kerja untuk admin pusat dan daerah"
                            class="w-full min-h-[42px] px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                    </div>
                </section>

                <div class="px-5 sm:px-7 py-4 bg-slate-50/60 border-t border-slate-200 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                    <a href="{{ route('super-admin.sso-clients.index') }}"
                        class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors">
                        Batal
                    </a>
                    <button type="button" @click="goToStep(2)"
                        class="inline-flex items-center justify-center gap-2 min-h-[40px] px-5 py-2 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 transition-colors cursor-pointer">
                        <span>Lanjutkan ke Daftar Role</span>
                        <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            {{-- LANGKAH 2: PENGATURAN ROLE APLIKASI --}}
            <div x-show="step === 2" x-cloak>
                <section class="p-5 sm:p-7 space-y-5">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">
                            Pengaturan Role Aplikasi<span x-show="appName.trim() !== ''" x-text="' — ' + appName"></span>
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                            Kelompokkan role aplikasi sesuai tingkatan akun agar admin Provinsi atau Kab/Kota tidak dapat dipasangkan role tingkat Pusat. Pisahkan nama role dengan koma atau baris baru.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <label for="rolesPusatInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Role Tingkat Pusat
                            </label>
                            <textarea id="rolesPusatInput" name="roles_pusat" rows="3"
                                placeholder="admin-ipk-pusat, admin-perencana-ipk, admin-teknis-ipk"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-mono text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">{{ old('roles_pusat') }}</textarea>
                            <p class="text-xs text-slate-500 mt-1">Hanya muncul saat mengelola akun Tingkat Pusat.</p>
                        </div>

                        <div>
                            <label for="rolesProvinsiInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Role Tingkat Provinsi
                            </label>
                            <textarea id="rolesProvinsiInput" name="roles_provinsi" rows="3"
                                placeholder="verifikator-ipk-provinsi, operator-ipk-provinsi"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-mono text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">{{ old('roles_provinsi') }}</textarea>
                            <p class="text-xs text-slate-500 mt-1">Hanya muncul saat mengelola akun Tingkat Provinsi.</p>
                        </div>

                        <div>
                            <label for="rolesKabkotaInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Role Tingkat Kabupaten / Kota
                            </label>
                            <textarea id="rolesKabkotaInput" name="roles_kabkota" rows="3"
                                placeholder="operator-ipk-kabkota"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-mono text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">{{ old('roles_kabkota') }}</textarea>
                            <p class="text-xs text-slate-500 mt-1">Hanya muncul saat mengelola akun Tingkat Kab/Kota.</p>
                        </div>

                        <div>
                            <label for="rolesAllInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Role Lintas Tingkatan <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                            </label>
                            <textarea id="rolesAllInput" name="roles_all" rows="3"
                                placeholder="viewer-ipk"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-mono text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">{{ old('roles_all') }}</textarea>
                            <p class="text-xs text-slate-500 mt-1">Boleh dipilih oleh semua tingkatan (Pusat, Provinsi, dan Kab/Kota).</p>
                        </div>
                    </div>
                </section>

                <div class="px-5 sm:px-7 py-4 bg-slate-50/60 border-t border-slate-200 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                    <button type="button" @click="goToStep(1)"
                        class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors cursor-pointer">
                        <i class="fas fa-chevron-left text-xs text-slate-400" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </button>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 min-h-[40px] px-5 py-2 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 transition-colors cursor-pointer">
                        <span>Buat Aplikasi &amp; Generate Secret</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-dashboard::layouts.dashboard>
