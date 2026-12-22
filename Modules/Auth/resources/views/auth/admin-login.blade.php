<x-layouts.app title="SIRENATA : Masuk Admin">
    @php
        $intendedUrl = (string) session('url.intended', '');
        $isFromSso = str_contains($intendedUrl, '/oauth/authorize');
    @endphp

    <section class="min-h-screen bg-slate-50 flex flex-col items-center justify-center py-10 px-4 sm:px-6 font-sans">
        <div class="w-full max-w-md space-y-6">
            {{-- Identitas Brand --}}
            <div class="flex flex-col items-center text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-2xl font-bold text-[#13416B] tracking-tight">
                    <img class="h-10 w-auto" src="{{ asset('images/logo.png') }}" alt="Logo SIRENATA" width="40" height="40">
                    <span>SIRENATA</span>
                </a>
                <p class="mt-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Portal Login Admin
                </p>
            </div>

            @if (session('success') || session('error'))
                <x-flash-message />
            @endif

            @if ($errors->any())
                <x-validation-errors />
            @endif

            {{-- Kartu Form Login Admin --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-6">
                <div class="space-y-1">
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">
                        Masuk sebagai Admin
                    </h1>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        @if ($isFromSso)
                            Masuk dengan akun Admin SIRENATA untuk melanjutkan ke aplikasi terhubung.
                        @else
                            Gunakan email dan kata sandi akun Admin SIRENATA Anda.
                        @endif
                    </p>
                </div>

                <form id="admin-login-form" method="POST" action="{{ route('admin.login.authenticate') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="admin-email" class="block mb-1.5 text-sm font-medium text-slate-700">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                                <i class="fas fa-envelope text-sm" aria-hidden="true"></i>
                            </span>
                            <input type="email" name="email" id="admin-email" value="{{ old('email') }}"
                                autocomplete="username" autofocus required
                                class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF] transition-colors"
                                placeholder="admin@instansi.go.id">
                        </div>
                    </div>

                    <div>
                        <label for="admin-password" class="block mb-1.5 text-sm font-medium text-slate-700">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                                <i class="fas fa-lock text-sm" aria-hidden="true"></i>
                            </span>
                            <input type="password" name="password" id="admin-password"
                                autocomplete="current-password" required
                                class="w-full pl-10 pr-10 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF] transition-colors"
                                placeholder="Masukkan kata sandi">
                            <button type="button" onclick="toggleAdminPassword(this)"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-700 transition-colors cursor-pointer">
                                <i class="fas fa-eye text-sm" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-0.5">
                        <label for="admin-remember" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900 cursor-pointer select-none">
                            <input id="admin-remember" name="remember" type="checkbox"
                                class="w-4 h-4 rounded border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 cursor-pointer">
                            <span>Ingat saya</span>
                        </label>
                        <a href="{{ route('forgot-password') }}"
                            class="text-sm font-semibold text-[#0B5CFF] hover:text-[#094EE0] hover:underline transition-colors">
                            Lupa kata sandi?
                        </a>
                    </div>

                    <button type="submit"
                        class="w-full inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 transition-colors cursor-pointer">
                        Masuk ke Portal Admin
                    </button>
                </form>

                <div class="pt-4 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-600">
                        Bukan admin?
                        <a href="{{ route('siapkerja.redirect') }}" class="font-semibold text-[#13416B] hover:text-[#0B5CFF] hover:underline">
                            Masuk sebagai Peserta via SIAPkerja
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <script>
        function toggleAdminPassword(button) {
            const input = document.getElementById('admin-password');
            const icon = button.querySelector('i');
            if (!input || !icon) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !show);
            icon.classList.toggle('fa-eye-slash', show);
        }
    </script>
</x-layouts.app>
