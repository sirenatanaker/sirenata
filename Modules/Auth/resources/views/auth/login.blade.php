<x-layouts.app title="Masuk">
    <section class="bg-gray-50 min-h-screen flex flex-col items-center justify-center py-12 px-6 font-sans">
        <div class="w-full max-w-md">
            <!-- Logo & Brand -->
            <div class="flex flex-col items-center mb-8">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <img class="h-10 w-auto shrink-0" src="{{ asset('images/logo.png') }}" alt="Logo SIRENATA">
                    <div class="leading-tight">
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-bold text-[#13416B] tracking-[0.03em]">SIRENATA</span>
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-xs font-medium text-slate-500">Kementerian Ketenagakerjaan RI</span>
                    </div>
                </a>
            </div>

            <!-- Flash Message & Error Validation -->
            @if (session('success') || session('error'))
                <div class="mb-4">
                    <x-flash-message />
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4">
                    <x-validation-errors />
                </div>
            @endif

            <!-- Card Container -->
            <div class="w-full bg-white rounded-2xl border border-gray-100 shadow-xl p-8 sm:p-10">
                <div class="space-y-6">
                    <div class="text-center">
                        <h1 class="text-xl font-heading font-bold text-gray-900 tracking-tight">
                            Masuk ke Akun Anda
                        </h1>
                    </div>

                    <form id="login-form" method="POST" action="{{ route('authenticate') }}" class="space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="block mb-2 text-sm font-semibold text-gray-700">
                                Alamat Email
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
                                    <i class="fas fa-envelope text-sm"></i>
                                </span>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-4 focus:ring-blue-50 focus:border-blue-500 block w-full pl-10 pr-4 py-3 transition-all duration-200 outline-none"
                                    placeholder="nama@perusahaan.com" required>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="password" class="text-sm font-semibold text-gray-700">
                                    Kata Sandi
                                </label>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
                                    <i class="fas fa-lock text-sm"></i>
                                </span>
                                <input type="password" name="password" id="password"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-4 focus:ring-blue-50 focus:border-blue-500 block w-full pl-10 pr-10 py-3 transition-all duration-200 outline-none"
                                    placeholder="••••••••" required>
                                <button type="button" onclick="togglePasswordVisibility('password', this)" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="remember" name="remember" type="checkbox"
                                        class="w-4.5 h-4.5 border border-gray-300 rounded-md bg-gray-50 focus:ring-3 focus:ring-blue-100 text-blue-600 cursor-pointer">
                                </div>
                                <div class="ml-2.5 text-sm select-none">
                                    <label for="remember" class="text-gray-600 cursor-pointer hover:text-gray-900 font-medium">Ingat Saya</label>
                                </div>
                            </div>
                            <a href="{{ route('forgot-password') }}"
                                class="text-sm font-semibold text-blue-600 hover:text-blue-700 hover:underline transition-colors">
                                Lupa kata sandi?
                            </a>
                        </div>

                        <button id="login-submit-btn" type="submit"
                            class="w-full text-white bg-blue-600 hover:bg-blue-700 active:scale-[0.99] focus:ring-4 focus:outline-none focus:ring-blue-100 font-semibold rounded-xl text-sm px-5 py-3 text-center transition-all duration-150 shadow-md shadow-blue-100 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                            Masuk
                        </button>
                    </form>

                    <div class="text-center pt-2">
                        <p class="text-sm text-gray-500 font-normal">
                            Belum memiliki akun? 
                            <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline transition-colors">
                                Daftar di sini
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        function togglePasswordVisibility(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash text-sm';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye text-sm';
            }
        }

        const loginForm = document.getElementById('login-form');
        const loginSubmitBtn = document.getElementById('login-submit-btn');
        if (loginForm && loginSubmitBtn) {
            loginForm.addEventListener('submit', function () {
                loginSubmitBtn.disabled = true;
                loginSubmitBtn.textContent = 'Memproses...';
            });
        }
    </script>
</x-layouts.app>
