@props([
    'lmsStats' => [],
    'stats' => [],
    'courses' => collect(),
])

@php
    $lmsCourseCount = (int) ($lmsStats['courseCount'] ?? $courses->count());
    $lmsModuleCount = (int) ($lmsStats['moduleCount'] ?? 0);
    $lmsEventCount = (int) ($lmsStats['eventCount'] ?? 0);
    $lmsParticipantCount = (int) ($lmsStats['participantCount'] ?? ($stats['participants'] ?? 0));
@endphp

<section class="py-12 sm:py-14 lg:py-16 bg-[#15406A] border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal-up">
        <div class="mb-8 sm:mb-10 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
            <div>
                <h3 class="font-['Oswald',sans-serif] text-2xl sm:text-3xl lg:text-4xl font-semibold text-white leading-snug">
                    Ekosistem Pembelajaran SIRENATA
                </h3>
                <p class="text-sm sm:text-[15px] text-slate-300 mt-1">
                    Ringkasan capaian kursus, modul, gelombang bimbingan teknis, dan peserta terdaftar.
                </p>
            </div>
        </div>

        <dl class="grid grid-cols-2 lg:grid-cols-4 gap-y-8 gap-x-6 lg:gap-0 lg:divide-x lg:divide-white/15 border-t border-white/15 pt-8">
            <div class="lg:pr-8">
                <dt class="text-xs sm:text-sm font-semibold text-slate-300 mb-2">Total Kursus</dt>
                <dd class="font-['Oswald',sans-serif] text-4xl sm:text-5xl font-semibold text-white tabular-nums stat-counter mb-2"
                    data-target="{{ $lmsCourseCount }}" data-suffix="">{{ number_format($lmsCourseCount, 0, ',', '.') }}</dd>
                <p class="text-xs sm:text-sm text-slate-300/85 leading-relaxed">Kursus aktif siap dipelajari oleh aparatur daerah.</p>
            </div>

            <div class="lg:px-8">
                <dt class="text-xs sm:text-sm font-semibold text-slate-300 mb-2">Total Modul</dt>
                <dd class="font-['Oswald',sans-serif] text-4xl sm:text-5xl font-semibold text-white tabular-nums stat-counter mb-2"
                    data-target="{{ $lmsModuleCount }}" data-suffix="">{{ number_format($lmsModuleCount, 0, ',', '.') }}</dd>
                <p class="text-xs sm:text-sm text-slate-300/85 leading-relaxed">Modul dan topik terstruktur di seluruh kursus.</p>
            </div>

            <div class="lg:px-8">
                <dt class="text-xs sm:text-sm font-semibold text-slate-300 mb-2">Gelombang Pelatihan</dt>
                <dd class="font-['Oswald',sans-serif] text-4xl sm:text-5xl font-semibold text-white tabular-nums stat-counter mb-2"
                    data-target="{{ $lmsEventCount }}" data-suffix="">{{ number_format($lmsEventCount, 0, ',', '.') }}</dd>
                <p class="text-xs sm:text-sm text-slate-300/85 leading-relaxed">Periode bimbingan teknis daring terjadwal lintas wilayah.</p>
            </div>

            <div class="lg:pl-8">
                <dt class="text-xs sm:text-sm font-semibold text-slate-300 mb-2">Peserta Terdaftar</dt>
                <dd class="font-['Oswald',sans-serif] text-4xl sm:text-5xl font-semibold text-white tabular-nums stat-counter mb-2"
                    data-target="{{ $lmsParticipantCount }}" data-suffix="">{{ number_format($lmsParticipantCount, 0, ',', '.') }}</dd>
                <p class="text-xs sm:text-sm text-slate-300/85 leading-relaxed">Aparatur dan perencana yang aktif mengikuti pelatihan.</p>
            </div>
        </dl>
    </div>
</section>
