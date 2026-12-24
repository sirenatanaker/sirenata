<x-layouts.app title="Atur Ulang Kata Sandi Admin" :disableDarkMode="true">
    <main class="min-h-screen bg-white flex flex-col lg:flex-row font-sans text-slate-900">
        {{-- Panel Kiri: Identitas Ketenagakerjaan & Gedung Kemnaker RI (Desktop) --}}
        <aside class="hidden lg:flex lg:w-[58%] xl:w-[60%] relative bg-slate-900 text-white overflow-hidden flex-col justify-between p-10 xl:p-14 shrink-0">
            <img src="{{ asset('images/gedung_kemnaker_bg.webp') }}"
                alt="Gedung Kementerian Ketenagakerjaan Republik Indonesia"
                width="1200" height="800" fetchpriority="high"
                class="absolute inset-0 w-full h-full object-cover object-[78%_center]">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-slate-950/35" aria-hidden="true"></div>

            <div class="relative z-10 flex items-center justify-between gap-4">
                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80 rounded-lg">
                    <img src="{{ asset('images/logo-white.png') }}" alt="Logo SIRENATA" width="38" height="38" class="h-9 w-auto">
                    <div class="leading-tight">
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-xl font-bold tracking-[0.03em] text-white">SIRENATA</span>
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-xs font-medium text-white/85">Kementerian Ketenagakerjaan RI</span>
                    </div>
                </a>
            </div>

            <div class="relative z-10 w-full max-w-[82%]">
                <div class="space-y-3">
                    <h2 class="font-['Oswald',sans-serif] text-3xl xl:text-[42px] 2xl:text-[46px] font-semibold leading-snug text-white">
                        Buat Kata Sandi Baru
                    </h2>
                    <p class="text-[14.5px] xl:text-[15px] font-normal text-white/85 leading-relaxed max-w-xl">
                        Setelah kata sandi diperbarui, seluruh sesi SSO aktif pada aplikasi terhubung akan otomatis keluar agar akun Anda tetap aman.
                    </p>
                </div>
            </div>
        </aside>

        {{-- Panel Kanan: Form Reset Kata Sandi --}}
        <section class="flex-1 flex flex-col justify-between bg-white px-5 py-6 sm:px-10 sm:py-8 lg:px-10 xl:px-14">
            {{-- Header Mobile --}}
            <header class="flex items-center pb-4 border-b border-slate-100 lg:hidden">
                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-2.5 min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 rounded-lg">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SIRENATA" width="36" height="36" class="h-8 sm:h-9 w-auto shrink-0">
                    <div class="leading-tight min-w-0">
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-base sm:text-lg font-bold tracking-[0.03em] text-[#13416B]">SIRENATA</span>
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[11px] sm:text-xs font-medium text-slate-500 truncate">Kementerian Ketenagakerjaan RI</span>
                    </div>
                </a>
            </header>

            <div class="w-full max-w-[360px] mx-auto my-auto pt-10 pb-8 sm:py-10 space-y-6">
                <div class="space-y-0.5 pb-2">
                    <h1 class="text-[22px] sm:text-[26px] font-bold text-slate-900 tracking-tight leading-snug">
                        Atur Ulang Kata Sandi
                    </h1>
                    <p class="text-[13px] sm:text-sm text-slate-500 leading-relaxed">
                        Masukkan kata sandi baru (minimal 8 karakter) untuk akun Admin SIRENATA Anda.
                    </p>
                </div>

                @if ($errors->any())
                    <x-validation-errors />
                @endif

                <form id="reset-password-form" method="POST" action="{{ route('password.update') }}" class="space-y-4 sm:space-y-5">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="space-y-1.5">
                        <label for="reset-email" class="block text-[13.5px] sm:text-sm font-semibold text-slate-800">
                            Email
                        </label>
                        <input type="email" name="email" id="reset-email" value="{{ old('email', $email) }}" readonly
                            class="w-full min-h-[46px] sm:min-h-[44px] px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50 text-base sm:text-sm text-slate-600 cursor-not-allowed">
                    </div>

                    <div class="space-y-1.5">
                        <label for="reset-password" class="block text-[13.5px] sm:text-sm font-semibold text-slate-800">
                            Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="reset-password"
                                autocomplete="new-password" minlength="8" autofocus required
                                placeholder="Minimal 8 karakter"
                                class="w-full min-h-[46px] sm:min-h-[44px] pl-3.5 pr-11 py-2.5 rounded-lg border border-slate-300 bg-white text-base sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF] transition-colors">
                            <button type="button" onclick="toggleResetPassword('reset-password', this)"
                                aria-label="Tampilkan kata sandi baru" aria-pressed="false"
                                class="absolute inset-y-0 right-0 w-11 flex items-center justify-center text-slate-500 hover:text-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 rounded-r-lg transition-colors cursor-pointer">
                                <i class="fas fa-eye text-sm" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="reset-password-confirmation" class="block text-[13.5px] sm:text-sm font-semibold text-slate-800">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="reset-password-confirmation"
                                autocomplete="new-password" minlength="8" required
                                placeholder="Ulangi kata sandi baru"
                                class="w-full min-h-[46px] sm:min-h-[44px] pl-3.5 pr-11 py-2.5 rounded-lg border border-slate-300 bg-white text-base sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF] transition-colors">
                            <button type="button" onclick="toggleResetPassword('reset-password-confirmation', this)"
                                aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false"
                                class="absolute inset-y-0 right-0 w-11 flex items-center justify-center text-slate-500 hover:text-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 rounded-r-lg transition-colors cursor-pointer">
                                <i class="fas fa-eye text-sm" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <button id="reset-submit-btn" type="submit"
                        class="w-full min-h-[46px] sm:min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] active:bg-[#0844C7] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed transition-colors cursor-pointer">
                        Simpan Kata Sandi Baru
                    </button>
                </form>

                <div class="pt-4 sm:pt-5 border-t border-slate-200 text-center">
                    <a href="{{ route('admin.login') }}"
                        class="inline-flex items-center justify-center gap-2 text-[13.5px] sm:text-sm font-semibold text-[#13416B] hover:text-[#0B5CFF] hover:underline py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 rounded">
                        <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
                        <span>Kembali ke Halaman Masuk Admin</span>
                    </a>
                </div>
            </div>

            <footer class="pt-4 border-t border-slate-100 flex flex-col items-center gap-1 text-[11.5px] sm:text-xs text-slate-500 text-center">
                <span>&copy; {{ date('Y') }} Kementerian Ketenagakerjaan RI</span>
                <span>Sistem Informasi Perencanaan Tenaga Kerja Nasional</span>
            </footer>
        </section>
    </main>

    <script>
        function toggleResetPassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            if (!input || !icon) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
            icon.classList.toggle('fa-eye', !show);
            icon.classList.toggle('fa-eye-slash', show);
        }

        const resetForm = document.getElementById('reset-password-form');
        const resetSubmitBtn = document.getElementById('reset-submit-btn');
        if (resetForm && resetSubmitBtn) {
            resetForm.addEventListener('submit', function () {
                resetSubmitBtn.disabled = true;
                resetSubmitBtn.textContent = 'Menyimpan kata sandi...';
            });
        }
    </script>
</x-layouts.app>
