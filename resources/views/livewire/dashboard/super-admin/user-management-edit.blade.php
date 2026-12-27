@php
    $scope = $this->scopeLevel();
    $scopeLabelText = match ($scope) {
        'pusat' => 'Tingkat Pusat',
        'provinsi' => 'Tingkat Provinsi',
        'kabkota' => 'Tingkat Kab/Kota',
        default => null,
    };
@endphp

<div class="space-y-4">
    <x-validation-errors />
    <x-flash-message />

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <form wire:submit="save">

            {{-- Stepper 2 Langkah --}}
            <div class="px-5 sm:px-7 py-4 bg-slate-50/70 border-b border-slate-200 flex items-center gap-3">
                <button type="button" wire:click="goToStep1" class="flex items-center gap-2.5 cursor-pointer text-left">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold tabular-nums shrink-0 {{ $currentStep === 1 ? 'bg-[#0B5CFF] text-white' : 'bg-emerald-600 text-white' }}">
                        @if ($currentStep === 1)
                            1
                        @else
                            <i class="fas fa-check text-[11px]" aria-hidden="true"></i>
                        @endif
                    </span>
                    <span class="text-xs sm:text-sm font-semibold {{ $currentStep === 1 ? 'text-slate-900' : 'text-slate-600' }}">Akun &amp; Wilayah</span>
                </button>

                <div class="h-px flex-1 {{ $currentStep >= 2 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>

                <button type="button" wire:click="goToStep2" class="flex items-center gap-2.5 cursor-pointer text-left">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold tabular-nums shrink-0 {{ $currentStep === 2 ? 'bg-[#0B5CFF] text-white' : 'bg-slate-200 text-slate-600' }}">
                        2
                    </span>
                    <span class="text-xs sm:text-sm font-semibold {{ $currentStep === 2 ? 'text-slate-900' : 'text-slate-400' }}">Role &amp; Akses Aplikasi</span>
                </button>
            </div>

            @if ($currentStep === 1)
            {{-- Langkah 1: Informasi Akun & Wilayah --}}
            <section class="p-5 sm:p-7 space-y-5">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">
                        {{ $this->isAdminScope() ? 'Informasi Akun Resmi / Divisi' : 'Informasi Pribadi' }}
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Identitas akun pengguna untuk login SIRENATA dan aplikasi SSO terhubung.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                    <x-form.input name="name" :label="$this->isAdminScope() ? 'Username' : 'Nama Lengkap'" wire:model.lazy="name" required
                        placeholder="Masukkan username" />

                    <x-form.input type="email" name="email" label="Email" wire:model.lazy="email" disabled placeholder="contoh@kemnaker.go.id" />

                    <x-form.input type="tel" name="phone" :label="$this->isAdminScope() ? 'Kontak PIC / Telepon (Opsional)' : 'Nomor Telepon (Opsional)'" wire:model.lazy="phone" placeholder="081234567890" inputmode="numeric" />

                    <x-form.input name="instansi" label="Instansi" wire:model.lazy="instansi" placeholder="Contoh: Dinas Tenaga Kerja Prov. Jawa Barat" />

                    @if ($this->isAdminScope())
                        <x-form.input name="unitKerja" label="Unit Kerja / Divisi" wire:model.lazy="unitKerja"
                            placeholder="Contoh: Direktorat Bina Perencanaan Tenaga Kerja" />
                    @endif

                    <x-form.input type="date" name="join_date" label="Tanggal Bergabung" wire:model.lazy="join_date" disabled />

                    @if ($this->isAdminScope())
                        <x-form.input type="password" name="password" label="Kata Sandi Baru (Opsional)" wire:model.lazy="password"
                            placeholder="Kosongkan jika tidak ingin mengubah kata sandi"
                            helper="Minimal 8 karakter. Mengubah kata sandi otomatis mencabut sesi SSO aktif." />

                        <x-form.input type="password" name="password_confirmation" label="Konfirmasi Kata Sandi Baru" wire:model.lazy="password_confirmation"
                            placeholder="Ulangi kata sandi baru" />
                    @endif

                    <x-form.select name="province" label="Provinsi" wire:model.live="province" helper="Pilih provinsi untuk memfilter kabupaten/kota">
                        <option value="">Pilih provinsi</option>
                        @foreach ($this->provinces as $prov)
                            <option value="{{ $prov->code }}">{{ $prov->name }}</option>
                        @endforeach
                    </x-form.select>

                    <div>
                        @if (empty($province))
                            <x-form.select name="regency" label="Kabupaten/Kota" wire:model.lazy="regency" disabled class="disabled:bg-slate-100 disabled:text-slate-400 disabled:cursor-not-allowed" helper="Pilih provinsi terlebih dahulu">
                                <option value="">Pilih provinsi terlebih dahulu</option>
                            </x-form.select>
                        @else
                            <x-form.select name="regency" label="Kabupaten/Kota" wire:model.lazy="regency" helper="Pilih kabupaten/kota">
                                <option value="">Pilih kabupaten/kota</option>
                                @foreach ($this->regencies as $reg)
                                    <option value="{{ $reg->code }}">{{ $reg->name }}</option>
                                @endforeach
                            </x-form.select>
                        @endif
                        <p wire:loading wire:target="province" class="mt-1 text-xs text-[#0B5CFF]">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Memuat kabupaten/kota...
                        </p>
                    </div>

                    @if ($this->isAdminScope())
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                Surat Tugas
                            </label>
                            @if ($user->profile?->surat_tugas)
                                <p class="mb-2 text-xs sm:text-sm">
                                    <a href="{{ Storage::url($user->profile->surat_tugas) }}" target="_blank" class="font-medium text-[#0B5CFF] hover:underline">
                                        <i class="fas fa-file-pdf mr-1"></i> Lihat file surat tugas saat ini
                                    </a>
                                </p>
                            @endif
                            <input type="file" wire:model="suratTugas" accept=".pdf,.jpg,.jpeg,.png"
                                class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white text-sm text-slate-600 file:mr-3 file:px-3 file:py-1.5 file:rounded-md file:border-0 file:bg-slate-100 file:text-slate-700 file:text-xs file:font-semibold hover:file:bg-slate-200 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF] cursor-pointer" />
                            <p class="mt-1 text-xs text-slate-500">Format PDF, JPG, atau PNG, maksimal 5 MB (kosongkan bila tidak diganti).</p>
                            <p wire:loading wire:target="suratTugas" class="mt-1 text-xs text-[#0B5CFF]">
                                <i class="fas fa-spinner fa-spin mr-1"></i> Mengunggah...
                            </p>
                            @error('suratTugas')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                </div>
            </section>

            {{-- Footer Langkah 1 --}}
            <div class="px-5 sm:px-7 py-4 bg-slate-50/60 border-t border-slate-200 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                <a href="{{ route('super-admin.user-management.index') }}"
                    class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="button" wire:click="goToStep2"
                    class="inline-flex items-center justify-center gap-2 min-h-[40px] px-5 py-2 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors cursor-pointer">
                    <span>Lanjutkan ke Role &amp; Akses</span>
                    <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
                </button>
            </div>
            @else
            {{-- Langkah 2: Role & Akses Multi-Aplikasi (SIRENATA + Aplikasi SSO Terhubung) --}}
            <section class="p-5 sm:p-7 space-y-5">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Role &amp; Akses Aplikasi</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Atur role akun di SIRENATA dan centang role pada aplikasi SSO terhubung (seperti IPK Kemnaker) yang boleh diakses akun ini.
                    </p>
                </div>

                <div class="divide-y divide-slate-200 border border-slate-200 rounded-xl overflow-hidden">
                    {{-- 1. SIRENATA --}}
                    <div class="p-4 sm:p-5 bg-slate-50/50 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-slate-900">SIRENATA</span>
                                <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-[#0B5CFF]">
                                    Aplikasi Utama
                                </span>
                            </div>
                            <span class="text-xs text-slate-500">Pilih 1 role</span>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @forelse ($roles as $role)
                                <label wire:key="sirenata-role-{{ $role->uuid }}"
                                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-200 bg-white hover:border-slate-300 has-[:checked]:border-[#0B5CFF] has-[:checked]:bg-blue-50/50 text-xs sm:text-sm font-medium text-slate-800 transition-colors cursor-pointer">
                                    <input type="radio" name="selectedRoleId" wire:model.live="selectedRoleId" value="{{ $role->uuid }}"
                                        class="w-4 h-4 border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 cursor-pointer">
                                    <span>{{ $role->name }}</span>
                                </label>
                            @empty
                                <p class="text-sm text-slate-500">Role tidak tersedia.</p>
                            @endforelse
                        </div>

                        @error('selectedRoleId')
                            <p class="text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 2. Aplikasi SSO Terhubung (mis. IPK Kemnaker) --}}
                    @if ($this->isAdminScope())
                        @forelse ($this->connectedSsoClients as $ssoClient)
                            @php
                                $scopedAppRoles = $ssoClient->profile->rolesForScope($scope);
                            @endphp
                            <div wire:key="edit-sso-client-{{ $ssoClient->getKey() }}-{{ $scope }}"
                                class="p-4 sm:p-5 bg-white space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-semibold text-slate-900">{{ $ssoClient->name }}</span>
                                        <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700">
                                            SSO Terhubung
                                        </span>
                                        @if ($scopeLabelText)
                                            <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-600">
                                                {{ $scopeLabelText }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-xs text-slate-500">Kosongkan centang untuk mencabut akses</span>
                                </div>

                                @if ($ssoClient->profile?->description)
                                    <p class="text-xs text-slate-500">{{ $ssoClient->profile->description }}</p>
                                @endif

                                <div class="flex flex-wrap gap-2">
                                    @foreach ($scopedAppRoles as $appRole)
                                        <label wire:key="edit-sso-role-{{ $ssoClient->getKey() }}-{{ $scope }}-{{ $loop->index }}"
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/40 hover:border-slate-300 has-[:checked]:border-[#0B5CFF] has-[:checked]:bg-blue-50/50 text-xs sm:text-sm font-medium text-slate-800 transition-colors cursor-pointer">
                                            <input type="checkbox"
                                                wire:model="ssoClientRoles.{{ $ssoClient->getKey() }}"
                                                value="{{ $appRole }}"
                                                class="w-4 h-4 rounded border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 cursor-pointer">
                                            <span>{{ $appRole }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="p-4 sm:p-5 bg-white text-xs sm:text-sm text-slate-500">
                                Belum ada aplikasi SSO terhubung dengan role untuk {{ $scopeLabelText ?? 'tingkatan ini' }}.
                            </div>
                        @endforelse
                    @endif
                </div>
            </section>

            {{-- Footer Langkah 2 --}}
            <div class="px-5 sm:px-7 py-4 bg-slate-50/60 border-t border-slate-200 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                <button type="button" wire:click="goToStep1"
                    class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors cursor-pointer">
                    <i class="fas fa-chevron-left text-xs text-slate-400" aria-hidden="true"></i>
                    <span>Kembali</span>
                </button>
                <button type="submit" id="btn-submit"
                    class="inline-flex items-center justify-center gap-2 min-h-[40px] px-5 py-2 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors cursor-pointer">
                    <i class="fas fa-check text-xs" aria-hidden="true"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
            @endif
        </form>
    </div>
</div>
