@props(['credentials'])

@if (!empty($credentials))
    <div x-data="{
            open: true,
            copiedField: '',
            copyText(value, field) {
                navigator.clipboard?.writeText(value).then(() => {
                    this.copiedField = field;
                    setTimeout(() => { if (this.copiedField === field) this.copiedField = ''; }, 2000);
                });
            }
        }"
        x-show="open" x-cloak
        @keydown.escape.window="open = false"
        role="dialog" aria-modal="true" aria-labelledby="ssoSecretModalTitle"
        class="fixed inset-0 z-50 flex items-center justify-center p-4">

        <div class="fixed inset-0 bg-slate-900/50" @click="open = false"></div>

        <div class="relative z-10 w-full max-w-2xl bg-white rounded-xl border border-slate-200 shadow-xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 border-b border-slate-200 flex items-start justify-between gap-4">
                <div>
                    <h2 id="ssoSecretModalTitle" class="text-lg font-bold text-[#13416B] tracking-tight">
                        {{ ($credentials['action'] ?? '') === 'rotated' ? 'Client Secret Baru Dibuat' : 'Kredensial Aplikasi SSO Siap Digunakan' }}
                    </h2>
                    <p class="text-sm text-slate-600 mt-0.5">
                        Simpan <strong class="font-semibold text-slate-800">Client Secret</strong> berikut sekarang. Demi keamanan, secret ini hanya ditampilkan satu kali.
                    </p>
                </div>
                <button type="button" @click="open = false" aria-label="Tutup jendela kredensial"
                    class="w-9 h-9 inline-flex items-center justify-center rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors cursor-pointer shrink-0">
                    <i class="fas fa-times text-sm" aria-hidden="true"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-4">
                <div class="p-3.5 rounded-lg bg-amber-50 border border-amber-200 text-[13px] text-amber-900 leading-snug">
                    <i class="fas fa-triangle-exclamation text-amber-600 mr-1.5" aria-hidden="true"></i>
                    Tempelkan kredensial ini ke file <code class="font-semibold">.env</code> server aplikasi <strong class="font-semibold">{{ $credentials['name'] }}</strong>. Jika lupa atau perlu diganti, Anda dapat membuat ulang secret kapan saja.
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Client ID</label>
                        <div class="flex items-center gap-2">
                            <input type="text" readonly value="{{ $credentials['client_id'] }}"
                                class="flex-1 px-3 py-2 rounded-lg border border-slate-300 bg-slate-50 text-sm font-mono text-slate-900 select-all">
                            <button type="button" @click="copyText(@js($credentials['client_id']), 'id')"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors cursor-pointer shrink-0">
                                <i class="fas" :class="copiedField === 'id' ? 'fa-check text-emerald-600' : 'fa-copy text-slate-500'" aria-hidden="true"></i>
                                <span x-text="copiedField === 'id' ? 'Tersalin' : 'Salin'"></span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Client Secret (Tampil Sekali)</label>
                        <div class="flex items-center gap-2">
                            <input type="text" readonly value="{{ $credentials['client_secret'] }}"
                                class="flex-1 px-3 py-2 rounded-lg border border-amber-300 bg-amber-50/50 text-sm font-mono text-slate-900 select-all">
                            <button type="button" @click="copyText(@js($credentials['client_secret']), 'secret')"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors cursor-pointer shrink-0">
                                <i class="fas" :class="copiedField === 'secret' ? 'fa-check text-emerald-600' : 'fa-copy text-slate-500'" aria-hidden="true"></i>
                                <span x-text="copiedField === 'secret' ? 'Tersalin' : 'Salin'"></span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Contoh Konfigurasi .env untuk Aplikasi Client</label>
                        @php
                            $envSnippet = "SIRENATA_SSO_BASE_URL=" . rtrim(config('app.url'), '/') . "\n"
                                . "SIRENATA_SSO_CLIENT_ID=" . $credentials['client_id'] . "\n"
                                . "SIRENATA_SSO_CLIENT_SECRET=" . $credentials['client_secret'] . "\n"
                                . "SIRENATA_SSO_REDIRECT_URI=" . ($credentials['redirect_uri'] ?? '');
                        @endphp
                        <div class="relative">
                            <pre class="p-3.5 rounded-lg bg-slate-900 text-slate-100 text-xs font-mono overflow-x-auto leading-relaxed">{{ $envSnippet }}</pre>
                            <button type="button" @click="copyText(@js($envSnippet), 'env')"
                                class="absolute top-2.5 right-2.5 inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-md bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-medium transition-colors cursor-pointer">
                                <i class="fas" :class="copiedField === 'env' ? 'fa-check text-emerald-400' : 'fa-copy'" aria-hidden="true"></i>
                                <span x-text="copiedField === 'env' ? 'Tersalin' : 'Salin .env'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-3.5 border-t border-slate-200 bg-slate-50/60 flex justify-end">
                <button type="button" @click="open = false"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors cursor-pointer">
                    Saya Sudah Menyimpan Secret
                </button>
            </div>
        </div>
    </div>
@endif
