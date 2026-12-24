<x-layouts.app title="Lupa Kata Sandi Admin" :disableDarkMode="true">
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
                        Pemulihan Akses Akun Admin
                    </h2>
                    <p class="text-[14.5px] xl:text-[15px] font-normal text-white/85 leading-relaxed max-w-xl">
                        Tautan atur ulang kata sandi dikirim ke email resmi yang terdaftar dan hanya berlaku selama 60 menit untuk satu kali penggunaan.
                    </p>
                </div>
            </div>
        </aside>

        {{-- Panel Kanan: Form Permintaan Reset --}}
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
                        Lupa Kata Sandi
                    </h1>
                    <p class="text-[13px] sm:text-sm text-slate-500 leading-relaxed">
                        Masukkan email admin yang terdaftar pada SIRENATA untuk menerima tautan atur ulang kata sandi.
                    </p>
                </div>

                @if (session('success'))
                    <div class="flex items-start gap-2.5 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-900" role="status">
                        <i class="fas fa-circle-check text-emerald-600 mt-0.5 shrink-0" aria-hidden="true"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <x-validation-errors />
                @endif

                <form id="forgot-password-form" method="POST" action="{{ route('password.email') }}" class="space-y-4 sm:space-y-5">
                    @csrf
                    <div class="hidden" aria-hidden="true">
                        <label for="forgot-website">Website</label>
                        <input type="text" name="website" id="forgot-website" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="space-y-1.5">
                        <label for="forgot-email" class="block text-[13.5px] sm:text-sm font-semibold text-slate-800">
                            Email
                        </label>
                        <input type="email" name="email" id="forgot-email" value="{{ old('email') }}"
                            autocomplete="username" autofocus required
                            placeholder="nama.divisi@kemnaker.go.id"
                            class="w-full min-h-[46px] sm:min-h-[44px] px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-base sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF] transition-colors">
                    </div>

                    <button id="forgot-submit-btn" type="submit"
                        class="w-full min-h-[46px] sm:min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] active:bg-[#0844C7] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed transition-colors cursor-pointer">
                        Kirim Tautan Atur Ulang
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
        const forgotForm = document.getElementById('forgot-password-form');
        const forgotSubmitBtn = document.getElementById('forgot-submit-btn');
        if (forgotForm && forgotSubmitBtn) {
            forgotForm.addEventListener('submit', function () {
                forgotSubmitBtn.disabled = true;
                forgotSubmitBtn.textContent = 'Mengirim tautan...';
            });
        }
    </script>
</x-layouts.app>
