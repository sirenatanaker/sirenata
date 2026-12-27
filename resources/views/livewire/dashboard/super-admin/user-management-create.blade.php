@php
    $scope = $this->scopeLevel();
    $needsInstansiForm = ($scope === 'provinsi' && ! empty($province))
        || ($scope === 'kabkota' && ! empty($regency));
    $pusatInstitution = \App\Livewire\Dashboard\SuperAdmin\UserManagementCreate::PUSAT_INSTITUTION;
    $defaultPassword = \App\Livewire\Dashboard\SuperAdmin\UserManagementCreate::DEFAULT_ADMIN_PASSWORD;

    $levelCards = [
        [
            'value' => 'pusat',
            'title' => 'Tingkat Pusat',
            'desc' => 'Akun divisi Kementerian / Lembaga Pusat (default: Admin Pusat, dapat memilih role pusat lainnya).',
            'icon' => 'fas fa-landmark',
            'default_badge' => 'Default: admin-pusat',
        ],
        [
            'value' => 'provinsi',
            'title' => 'Tingkat Provinsi',
            'desc' => 'Akun dinas / instansi tingkat Provinsi (default: Admin Provinsi).',
            'icon' => 'fas fa-building-columns',
            'default_badge' => 'Default: admin-province',
        ],
        [
            'value' => 'kabkota',
            'title' => 'Tingkat Kabupaten / Kota',
            'desc' => 'Akun dinas / instansi tingkat Kabupaten atau Kota (default: Admin Kab/Kota).',
            'icon' => 'fas fa-city',
            'default_badge' => 'Default: admin-kab-kota',
        ],
    ];
@endphp

<div class="space-y-4">
    <x-validation-errors />

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <form wire:submit="store">
            {{-- Stepper 3 Langkah --}}
            <div class="px-5 sm:px-6 py-4 bg-slate-50/70 border-b border-slate-200 flex items-center gap-2 sm:gap-3">
                <div class="flex items-center gap-2">
                    <div class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold tabular-nums shrink-0 {{ $currentStep === 1 ? 'bg-[#0B5CFF] text-white' : 'bg-emerald-600 text-white' }}">
                        @if ($currentStep === 1)
                            1
                        @else
                            <i class="fas fa-check text-[11px]" aria-hidden="true"></i>
                        @endif
                    </div>
                    <span class="text-xs sm:text-sm font-semibold {{ $currentStep === 1 ? 'text-slate-900' : 'text-slate-600' }}">Tingkatan</span>
                </div>

                <div class="h-px flex-1 {{ $currentStep >= 2 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>

                <div class="flex items-center gap-2">
                    <div class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold tabular-nums shrink-0 {{ $currentStep === 2 ? 'bg-[#0B5CFF] text-white' : ($currentStep > 2 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600') }}">
                        @if ($currentStep > 2)
                            <i class="fas fa-check text-[11px]" aria-hidden="true"></i>
                        @else
                            2
                        @endif
                    </div>
                    <span class="text-xs sm:text-sm font-semibold {{ $currentStep === 2 ? 'text-slate-900' : ($currentStep > 2 ? 'text-slate-600' : 'text-slate-400') }}">Akun &amp; Wilayah</span>
                </div>

                <div class="h-px flex-1 {{ $currentStep >= 3 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>

                <div class="flex items-center gap-2">
                    <div class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold tabular-nums shrink-0 {{ $currentStep === 3 ? 'bg-[#0B5CFF] text-white' : 'bg-slate-200 text-slate-600' }}">
                        3
                    </div>
                    <span class="text-xs sm:text-sm font-semibold {{ $currentStep === 3 ? 'text-slate-900' : 'text-slate-400' }}">Role &amp; Akses</span>
                </div>
            </div>

            @if ($currentStep === 1)
                {{-- Langkah 1: Pilih Tingkatan --}}
                <div class="p-6 sm:p-7 space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 tracking-tight">Pilih Tingkatan Akun</h3>
                        <p class="text-sm text-slate-600 mt-1">
                            Tingkatan menentukan lingkup wilayah dan role bawaan SIRENATA. Role tambahan (termasuk aplikasi SSO seperti IPK) dapat dipilih pada langkah berikutnya.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($levelCards as $card)
                            <label for="level_{{ $card['value'] }}"
                                class="flex flex-col justify-between p-5 rounded-xl border-2 cursor-pointer transition-colors {{ $scopeLevelSelected === $card['value'] ? 'border-[#0B5CFF] bg-blue-50/40' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                                <input type="radio" id="level_{{ $card['value'] }}" wire:model.live="scopeLevelSelected"
                                    value="{{ $card['value'] }}" class="sr-only">
                                <div>
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 {{ $scopeLevelSelected === $card['value'] ? 'bg-[#0B5CFF] text-white' : 'bg-slate-100 text-[#13416B]' }}">
                                            <i class="{{ $card['icon'] }} text-sm" aria-hidden="true"></i>
                                        </div>
                                        <span class="text-[15px] font-bold text-slate-900">{{ $card['title'] }}</span>
                                    </div>
                                    <p class="text-[13px] text-slate-600 leading-relaxed">{{ $card['desc'] }}</p>
                                </div>
                                <div class="mt-4 pt-3 border-t border-slate-100">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $card['default_badge'] }}
                                    </span>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @error('scopeLevelSelected')
                        <p class="text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="px-6 sm:px-7 py-4 bg-slate-50/60 border-t border-slate-200 flex justify-end">
                    <button type="button" wire:click="goToStep2"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors cursor-pointer">
                        <span>Lanjutkan</span>
                        <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
                    </button>
                </div>
            @elseif ($currentStep === 2)
                {{-- Langkah 2: Informasi Akun Resmi + Wilayah & Instansi --}}
                <div class="divide-y divide-slate-200">
                    {{-- Bagian A: Identitas Akun Resmi --}}
                    <section class="p-6 sm:p-7 space-y-5">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Informasi Akun Resmi / Divisi</h3>
                            <p class="text-xs text-slate-600 mt-0.5">
                                Identitas email resmi divisi/instansi untuk login SIRENATA dan aplikasi SSO terhubung.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                            <x-form.input name="name" label="Username" wire:model.lazy="name" required
                                placeholder="Contoh: Perencanaan Pusat / Disnaker Jawa Barat"
                                helper="Gunakan nama akun atau divisi resmi" />

                            <x-form.input type="email" name="email" label="Email" wire:model.lazy="email" required
                                placeholder="Contoh: perencanaan@kemnaker.go.id"
                                helper="Email resmi untuk login di SIRENATA & aplikasi SSO" />

                            <x-form.input type="text" name="default_password_preview" label="Kata Sandi Bawaan"
                                :value="$defaultPassword" disabled
                                helper="Kata sandi bawaan untuk akun baru adalah 'password'. Admin dapat menggantinya setelah login." />

                            <x-form.input type="tel" name="phone" label="Kontak PIC / Telepon (Opsional)" wire:model.lazy="phone"
                                placeholder="Contoh: 081234567890" helper="Opsional, nomor kontak penanggung jawab akun" inputmode="numeric" />
                        </div>
                    </section>

                    {{-- Bagian B: Wilayah, Instansi & Dokumen --}}
                    <section class="p-6 sm:p-7 space-y-5">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Wilayah &amp; Instansi</h3>
                            <p class="text-xs text-slate-600 mt-0.5">
                                Lingkup kerja akun berdasarkan tingkatan yang dipilih ({{ ucfirst($scope) }}).
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                            @if ($scope === 'pusat')
                                <x-form.input name="lembaga" label="Kementerian / Lembaga" :value="$pusatInstitution" disabled
                                    helper="Akun tingkat pusat otomatis terafiliasi Kementerian Ketenagakerjaan" />

                                <x-form.input name="unitKerja" label="Unit Kerja / Divisi" wire:model.lazy="unitKerja" required
                                    placeholder="Contoh: Direktorat Bina Perencanaan Tenaga Kerja" />
                            @else
                                <x-form.select name="province" label="Provinsi" wire:model.live="province" required
                                    helper="Pilih provinsi untuk memfilter data di bawahnya">
                                    <option value="">Pilih provinsi</option>
                                    @foreach ($this->provinces as $prov)
                                        <option value="{{ $prov->code }}">{{ $prov->name }}</option>
                                    @endforeach
                                </x-form.select>

                                @if ($scope === 'kabkota')
                                    <div>
                                        @if (empty($province))
                                            <x-form.select name="regency" label="Kabupaten / Kota" wire:model.lazy="regency" disabled
                                                class="disabled:bg-slate-100 disabled:text-slate-400 disabled:cursor-not-allowed"
                                                helper="Pilih provinsi terlebih dahulu">
                                                <option value="">Pilih provinsi terlebih dahulu</option>
                                            </x-form.select>
                                        @else
                                            <x-form.select name="regency" label="Kabupaten / Kota" wire:model.lazy="regency" required
                                                helper="Pilih kabupaten atau kota">
                                                <option value="">Pilih kabupaten/kota</option>
                                                @foreach ($this->regencies as $reg)
                                                    <option value="{{ $reg->code }}">{{ $reg->name }}</option>
                                                @endforeach
                                            </x-form.select>
                                        @endif
                                        <p wire:loading wire:target="province" class="mt-1 text-xs text-[#0B5CFF]">
                                            <i class="fas fa-spinner fa-spin mr-1" aria-hidden="true"></i> Memuat kabupaten/kota...
                                        </p>
                                    </div>
                                @endif

                                @if ($needsInstansiForm)
                                    <div>
                                        <x-form.select name="instansiOption" label="Instansi" wire:model.lazy="instansiOption" required
                                            helper="Pilih instansi sesuai wilayah atau tambah manual bila belum terdaftar">
                                            <option value="">Pilih instansi</option>
                                            @foreach ($this->institutions as $inst)
                                                <option value="{{ $inst->name }}">{{ $inst->name }}</option>
                                            @endforeach
                                            <option value="__custom">Lainnya (tulis manual)</option>
                                        </x-form.select>
                                        <p wire:loading wire:target="province,regency" class="mt-1 text-xs text-[#0B5CFF]">
                                            <i class="fas fa-spinner fa-spin mr-1" aria-hidden="true"></i> Memuat daftar instansi...
                                        </p>
                                    </div>

                                    @if ($instansiOption === '__custom')
                                        <x-form.input name="instansiCustom" label="Nama Instansi Baru" wire:model.lazy="instansiCustom" required
                                            placeholder="Tulis nama instansi" helper="Akan dicatat ke data master instansi" />
                                    @endif
                                @endif

                                <x-form.input name="unitKerja" label="Unit Kerja / Bidang" wire:model.lazy="unitKerja" required
                                    placeholder="Contoh: Bidang Pelatihan dan Produktivitas" />
                            @endif

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                    Surat Tugas <span class="text-rose-600">*</span>
                                </label>
                                <input type="file" wire:model="suratTugas" accept=".pdf,.jpg,.jpeg,.png"
                                    class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white text-sm text-slate-600 file:mr-3 file:px-3 file:py-1.5 file:rounded-md file:border-0 file:bg-slate-100 file:text-[#13416B] file:text-xs file:font-semibold hover:file:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF] cursor-pointer" />
                                <p class="mt-1 text-xs text-slate-500">Format PDF, JPG, atau PNG (maksimal 5 MB).</p>
                                <p wire:loading wire:target="suratTugas" class="mt-1 text-xs text-[#0B5CFF]">
                                    <i class="fas fa-spinner fa-spin mr-1" aria-hidden="true"></i> Mengunggah...
                                </p>
                                @error('suratTugas')
                                    <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                </div>

                {{-- Footer Aksi Langkah 2 --}}
                <div class="px-6 sm:px-7 py-4 bg-slate-50/60 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
                    <button type="button" wire:click="goToStep1"
                        class="inline-flex items-center gap-2 min-h-[40px] px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors cursor-pointer">
                        <i class="fas fa-chevron-left text-xs text-slate-400" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </button>

                    <button type="button" wire:click="goToStep3"
                        class="inline-flex items-center gap-2 min-h-[40px] px-5 py-2 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors cursor-pointer">
                        <span>Lanjutkan ke Role &amp; Akses</span>
                        <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
                    </button>
                </div>
            @else
                {{-- Langkah 3: Pemilihan Role Multi-Aplikasi (SIRENATA + Aplikasi SSO) --}}
                <div>
                    <section class="p-6 sm:p-7 space-y-5">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Role &amp; Akses Aplikasi</h3>
                            <p class="text-xs text-slate-600 mt-0.5">
                                Role bawaan SIRENATA sudah dipilih otomatis sesuai tingkatan. Centang role tambahan untuk aplikasi terhubung (SSO) bila akun ini juga memerlukan akses ke sana.
                            </p>
                        </div>

                        <div class="space-y-4">
                            {{-- 1. Role SIRENATA --}}
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <span class="text-sm font-bold text-[#13416B]">SIRENATA</span>
                                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-blue-50 text-[#13416B] border border-blue-200">
                                            Aplikasi Utama
                                        </span>
                                    </div>
                                    <span class="text-xs text-slate-500">Pilih 1 role</span>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    @foreach ($this->availableSirenataRoles as $role)
                                        <label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-200 bg-white hover:border-slate-300 has-[:checked]:border-[#0B5CFF] has-[:checked]:bg-blue-50/50 text-[13px] font-medium text-slate-800 transition-colors cursor-pointer">
                                            <input type="radio" name="selectedSirenataRole" wire:model.live="selectedSirenataRole" value="{{ $role->uuid }}"
                                                class="w-4 h-4 border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 cursor-pointer">
                                            <span>{{ $role->name }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                @error('selectedSirenataRole')
                                    <p class="text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- 2. Aplikasi SSO Terhubung (mis. IPK) - otomatis terfilter per tingkatan --}}
                            @php
                                $scopeLabelText = match ($scope) {
                                    'pusat' => 'Tingkat Pusat',
                                    'provinsi' => 'Tingkat Provinsi',
                                    'kabkota' => 'Tingkat Kab/Kota',
                                    default => 'Semua Tingkatan',
                                };
                            @endphp
                            @foreach ($this->connectedSsoClients as $ssoClient)
                                @php
                                    $scopedAppRoles = $ssoClient->profile->rolesForScope($scope);
                                @endphp
                                <div wire:key="sso-client-{{ $ssoClient->getKey() }}-{{ $scope }}"
                                    class="p-4 rounded-xl border border-slate-200 bg-white space-y-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-bold text-slate-900">{{ $ssoClient->name }}</span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                SSO Terhubung
                                            </span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                                Khusus {{ $scopeLabelText }}
                                            </span>
                                        </div>
                                        <span class="text-xs text-slate-500">Opsional (dapat memilih lebih dari satu)</span>
                                    </div>

                                    @if ($ssoClient->profile?->description)
                                        <p class="text-xs text-slate-500">{{ $ssoClient->profile->description }}</p>
                                    @endif

                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($scopedAppRoles as $appRole)
                                            <label wire:key="sso-role-{{ $ssoClient->getKey() }}-{{ $scope }}-{{ $loop->index }}"
                                                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/40 hover:border-slate-300 has-[:checked]:border-[#0B5CFF] has-[:checked]:bg-blue-50/50 text-[13px] font-medium text-slate-800 transition-colors cursor-pointer">
                                                <input type="checkbox"
                                                    wire:model="ssoClientRoles.{{ $ssoClient->getKey() }}"
                                                    value="{{ $appRole }}"
                                                    class="w-4 h-4 rounded border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 cursor-pointer">
                                                <span>{{ $appRole }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                {{-- Footer Aksi Langkah 3 --}}
                <div class="px-6 sm:px-7 py-4 bg-slate-50/60 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
                    <button type="button" wire:click="goToStep2"
                        class="inline-flex items-center gap-2 min-h-[40px] px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors cursor-pointer">
                        <i class="fas fa-chevron-left text-xs text-slate-400" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </button>

                    <button type="submit" id="btn-submit"
                        class="inline-flex items-center gap-2 min-h-[40px] px-5 py-2 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors cursor-pointer">
                        <i class="fas fa-check text-xs" aria-hidden="true"></i>
                        <span>Simpan Akun Admin</span>
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>
