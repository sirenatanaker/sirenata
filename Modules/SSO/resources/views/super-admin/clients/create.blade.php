<x-dashboard::layouts.dashboard title="SIRENATA : Tambah Aplikasi SSO">
    <div class="px-4 py-6 sm:px-8 sm:py-8 lg:px-10 max-w-full mx-auto space-y-6">
        <x-breadcrumb :show-home="false" :items="[
            ['label' => 'Integrasi SSO', 'url' => route('super-admin.sso-clients.index')],
            ['label' => 'Tambah Aplikasi'],
        ]" />

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#13416B] tracking-tight">Tambah Aplikasi SSO</h1>
                <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                    Daftarkan aplikasi baru (misalnya IPK) untuk mendapatkan Client ID dan Client Secret OAuth2.
                </p>
            </div>
            <a href="{{ route('super-admin.sso-clients.index') }}"
                class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors shrink-0 self-start sm:self-auto">
                <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
        </div>

        <x-validation-errors />

        <form action="{{ route('super-admin.sso-clients.store') }}" method="POST"
            class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-200 overflow-hidden">
            @csrf

            <section class="p-6 sm:p-7 space-y-5">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Identitas Aplikasi</h2>
                    <p class="text-xs text-slate-600 mt-0.5">Informasi dasar dan alamat callback OAuth2 aplikasi client.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <x-form.input name="name" label="Nama Aplikasi" required value="{{ old('name') }}"
                        placeholder="Contoh: IPK Kemnaker" />

                    <x-form.input name="app_url" type="url" label="URL Aplikasi (Opsional)" value="{{ old('app_url') }}"
                        placeholder="Contoh: https://ipk.kemnaker.go.id" />
                </div>

                <div>
                    <label for="redirectUrisInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Redirect URI (Callback) <span class="text-rose-600">*</span>
                    </label>
                    <textarea id="redirectUrisInput" name="redirect_uris" rows="3" required
                        placeholder="https://ipk.kemnaker.go.id/auth/sirenata/callback"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-mono text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">{{ old('redirect_uris') }}</textarea>
                    <p class="text-xs text-slate-500 mt-1.5">
                        Pisahkan dengan baris baru jika memiliki lebih dari satu URL (misalnya URL staging dan production).
                    </p>
                </div>

                <div>
                    <label for="descriptionInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Deskripsi Singkat <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                    </label>
                    <input id="descriptionInput" type="text" name="description" value="{{ old('description') }}"
                        placeholder="Contoh: Aplikasi Informasi Pasar Kerja untuk admin pusat dan daerah"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">
                </div>
            </section>

            <section class="p-6 sm:p-7 space-y-5">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pengaturan Role Aplikasi per Tingkatan</h2>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Kelompokkan role aplikasi sesuai tingkatan akun agar admin Provinsi atau Kab/Kota tidak dapat dipasangkan role tingkat Pusat secara tidak sengaja. Pisahkan nama role dengan koma atau baris baru.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label for="rolesPusatInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Role Tingkat Pusat
                        </label>
                        <textarea id="rolesPusatInput" name="roles_pusat" rows="3"
                            placeholder="admin-ipk-pusat, admin-perencana-ipk, admin-teknis-ipk"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-mono text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">{{ old('roles_pusat') }}</textarea>
                        <p class="text-xs text-slate-500 mt-1">Hanya muncul saat mengelola akun Tingkat Pusat.</p>
                    </div>

                    <div>
                        <label for="rolesProvinsiInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Role Tingkat Provinsi
                        </label>
                        <textarea id="rolesProvinsiInput" name="roles_provinsi" rows="3"
                            placeholder="verifikator-ipk-provinsi, operator-ipk-provinsi"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-mono text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">{{ old('roles_provinsi') }}</textarea>
                        <p class="text-xs text-slate-500 mt-1">Hanya muncul saat mengelola akun Tingkat Provinsi.</p>
                    </div>

                    <div>
                        <label for="rolesKabkotaInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Role Tingkat Kabupaten / Kota
                        </label>
                        <textarea id="rolesKabkotaInput" name="roles_kabkota" rows="3"
                            placeholder="operator-ipk-kabkota"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-mono text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">{{ old('roles_kabkota') }}</textarea>
                        <p class="text-xs text-slate-500 mt-1">Hanya muncul saat mengelola akun Tingkat Kab/Kota.</p>
                    </div>

                    <div>
                        <label for="rolesAllInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Role Lintas Tingkatan <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                        </label>
                        <textarea id="rolesAllInput" name="roles_all" rows="3"
                            placeholder="viewer-ipk"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm font-mono text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">{{ old('roles_all') }}</textarea>
                        <p class="text-xs text-slate-500 mt-1">Boleh dipilih oleh semua tingkatan (Pusat, Provinsi, dan Kab/Kota).</p>
                    </div>
                </div>
            </section>

            <div class="px-6 sm:px-7 py-5 bg-slate-50/60 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                <a href="{{ route('super-admin.sso-clients.index') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 transition-colors cursor-pointer">
                    <span>Buat Aplikasi &amp; Generate Secret</span>
                </button>
            </div>
        </form>
    </div>
</x-dashboard::layouts.dashboard>
