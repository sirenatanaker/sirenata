<x-layouts.app title="SIRENATA : Otorisasi Aplikasi SSO">
    <section class="min-h-screen bg-slate-50 flex flex-col items-center justify-center py-10 px-4 sm:px-6 font-sans">
        <div class="w-full max-w-md bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-6">
            <div class="space-y-1.5">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">SSO Admin SIRENATA</span>
                <h1 class="text-xl font-bold text-[#13416B] tracking-tight">
                    Izinkan akses ke {{ $client->name }}?
                </h1>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Aplikasi <strong class="font-semibold text-slate-900">{{ $client->name }}</strong> meminta izin untuk membaca profil, role aplikasi, dan wilayah kerja akun admin Anda.
                </p>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 pt-4 border-t border-slate-100">
                <form method="POST" action="{{ route('passport.authorizations.deny') }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="state" value="{{ $request->state }}">
                    <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <button type="submit"
                        class="w-full sm:w-auto px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors cursor-pointer">
                        Tolak
                    </button>
                </form>

                <form method="POST" action="{{ route('passport.authorizations.approve') }}">
                    @csrf
                    <input type="hidden" name="state" value="{{ $request->state }}">
                    <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] transition-colors cursor-pointer">
                        Izinkan &amp; Lanjutkan
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
