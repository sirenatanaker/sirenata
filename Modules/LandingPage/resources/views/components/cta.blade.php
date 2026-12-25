@props([
    'stats' => [],
])

@php
    $authTarget = auth()->check() ? route(auth()->user()->getRedirectRoute()) : route('login');
    $regencyCount = isset($stats['regencies']) && (int) $stats['regencies'] > 0 ? (int) $stats['regencies'] : null;
@endphp

<section id="cta" class="relative overflow-hidden bg-[#0B223B] py-28 sm:py-36 lg:py-44 px-4 sm:px-6 lg:px-8 border-t border-slate-800">
    {{-- Latar Foto Gedung Kemnaker RI dengan Paralaks Halus di Desktop (Statis di Mobile & Reduced Motion) --}}
    <div class="absolute inset-0 bg-cover bg-no-repeat md:bg-fixed motion-reduce:bg-scroll opacity-30 lg:opacity-80 pointer-events-none select-none"
        style="background-image: url('{{ asset('images/gedung_kemnaker_bg.webp') }}'); background-position: 78% 18%;"
        aria-hidden="true"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#0B223B] from-35% via-[#0B223B]/90 via-60% to-[#0B223B]/50 lg:from-[#0B223B] lg:from-42% lg:via-[#0B223B]/80 lg:via-62% lg:to-transparent pointer-events-none" aria-hidden="true"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        <div class="max-w-2xl space-y-6 reveal-left">
            <div class="space-y-3.5">
                <h2 class="font-['Oswald',sans-serif] text-3xl sm:text-4xl lg:text-[44px] font-semibold text-white leading-[1.18]">
                    Siap Memulai Perencanaan Tenaga Kerja?
                </h2>
                <p class="text-slate-200 text-base sm:text-[17px] leading-relaxed">
                    @if ($regencyCount)
                        Kelola dokumen RTK, ikuti pelatihan terjadwal, dan pantau kinerja ketenagakerjaan bersama <strong class="font-semibold text-white tabular-nums">{{ number_format($regencyCount, 0, ',', '.') }}</strong> instansi daerah di seluruh Indonesia melalui SIRENATA.
                    @else
                        Kelola dokumen RTK, ikuti pelatihan terjadwal, dan pantau kinerja ketenagakerjaan daerah secara terpadu melalui SIRENATA.
                    @endif
                </p>
            </div>

            {{-- Aksi 2 Tombol di Bawah Deskripsi --}}
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-1">
                <a href="{{ $authTarget }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 min-h-[50px] px-7 py-3 bg-white hover:bg-slate-100 text-slate-800 text-[15px] font-medium rounded-full shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0B223B] transition-colors">
                    <img src="{{ asset('images/siapkerja.webp') }}?v=2" alt="" aria-hidden="true" width="22" height="22" class="w-[22px] h-[22px] object-contain shrink-0">
                    <span>Masuk dengan <strong class="font-bold text-slate-900">SIAP</strong><span class="font-normal text-slate-800">kerja</span></span>
                </a>

                @guest
                    @unless (session('logged_out'))
                        <a href="{{ config('services.siapkerja.register_url') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center min-h-[50px] px-7 py-3 border border-white/40 hover:border-white/75 hover:bg-white/10 text-white text-[15px] font-semibold rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0B223B] transition-colors">
                            <span>Daftar <strong class="font-bold">SIAP</strong><span class="font-normal">kerja</span></span>
                        </a>
                    @endunless
                @endguest
            </div>
        </div>
    </div>
</section>
