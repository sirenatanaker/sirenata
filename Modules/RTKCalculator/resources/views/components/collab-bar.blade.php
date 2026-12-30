@props([
    'project' => null,
    'canEdit' => false,
    'savedAtDisplay' => null,
])

<div
    class="sticky top-0 z-[80] -mx-[clamp(16px,3vw,48px)] px-[clamp(16px,3vw,48px)] py-2.5 bg-[#13416B] text-white flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-b border-white/15 text-sm max-sm:static max-sm:px-4 max-sm:py-2.5 max-sm:gap-2"
    role="region"
    aria-label="Bar kolaborasi proyek RTK"
>
    <div class="flex flex-wrap items-center gap-3 max-sm:w-full max-sm:justify-between">
        @if ($project)
            <span class="font-semibold text-[15px] text-white tracking-[-0.01em]">{{ $project->name }}</span>
            <span class="w-px h-4 bg-white/20 shrink-0" aria-hidden="true"></span>
            <span class="inline-flex items-center gap-1.5 text-[13px] font-medium text-white/90">
                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $canEdit ? 'bg-emerald-400' : 'bg-amber-400' }}" aria-hidden="true"></span>
                <span>{{ $canEdit ? 'Ketua Tim · Edit' : 'Anggota · Komentar' }}</span>
            </span>
        @else
            <span class="font-semibold text-[15px] text-white tracking-[-0.01em]">Mode Simulasi Mandiri</span>
            <span class="w-px h-4 bg-white/20 shrink-0" aria-hidden="true"></span>
            <span class="inline-flex items-center gap-1.5 text-[13px] font-medium text-white/90">
                <span class="w-1.5 h-1.5 rounded-full shrink-0 bg-slate-400" aria-hidden="true"></span>
                <span>Sandbox</span>
            </span>
        @endif
    </div>

    @if ($project)
        <div class="flex flex-wrap items-center gap-3 max-sm:w-full max-sm:justify-between">
            <span
                id="sirenataSyncStatus"
                class="inline-flex items-center gap-1.5 text-[13px] text-white/85 font-normal tabular-nums"
                aria-live="polite"
                title="{{ $savedAtDisplay ? 'Tersimpan otomatis pada ' . $savedAtDisplay : 'Belum ada data proyeksi tersimpan' }}"
            >
                <i class="fas {{ $savedAtDisplay ? 'fa-cloud' : 'fa-circle-info' }} text-[13px] text-blue-300" aria-hidden="true"></i>
                <span id="sirenataSyncText">@if ($savedAtDisplay)Tersimpan otomatis<span class="sirenata-sync-sep" aria-hidden="true">|</span>{{ $savedAtDisplay }}@else Belum ada data tersimpan @endif</span>
            </span>

            <div class="relative inline-flex items-center">
                <button
                    type="button"
                    id="sirenataPresenceBtn"
                    class="inline-flex items-center bg-transparent border border-transparent rounded-full p-0.5 cursor-pointer transition-colors hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2"
                    aria-expanded="false"
                    aria-controls="sirenataPresencePop"
                    aria-label="Lihat pengguna yang sedang membuka proyek"
                    hidden
                >
                    <span id="sirenataPresence" class="inline-flex items-center pl-1.5"></span>
                </button>
                <div
                    id="sirenataPresencePop"
                    class="sirenata-presence-pop absolute top-[calc(100%+8px)] right-0 w-[260px] max-w-[calc(100vw-24px)] bg-white text-slate-900 border border-slate-200 rounded-[10px] shadow-lg overflow-hidden z-[130]"
                    role="dialog"
                    aria-label="Pengguna aktif di proyek ini"
                    hidden
                >
                    <div id="sirenataPresencePopHead" class="sirenata-presence-pop-head px-3.5 py-2.5 text-[11px] font-semibold uppercase tracking-[0.04em] text-slate-500 border-b border-slate-100 bg-slate-50">
                        Sedang membuka proyek
                    </div>
                    <ul id="sirenataPresenceList" class="list-none m-0 p-1.5 max-h-[260px] overflow-y-auto"></ul>
                </div>
            </div>

            <button
                type="button"
                id="sirenataBtnComments"
                class="inline-flex items-center gap-1.5 min-h-[36px] px-3.5 py-1.5 rounded-md border border-white/25 bg-white/10 text-white text-[13px] font-medium cursor-pointer transition-colors hover:bg-white/20 hover:border-white/35 focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-2"
            >
                <i class="fas fa-comments" aria-hidden="true"></i>
                <span>Komentar</span>
                <span id="sirenataCommentCount" class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1.5 rounded-full bg-amber-400 text-[#13416B] text-[11px] font-bold tabular-nums" hidden>0</span>
            </button>
        </div>
    @endif
</div>
