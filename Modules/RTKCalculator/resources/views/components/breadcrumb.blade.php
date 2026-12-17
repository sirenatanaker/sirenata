@props([
    'project' => null,
])

<nav class="sirenata-breadcrumb flex items-center flex-wrap gap-2 mt-[18px] mb-1.5 text-[13px] leading-[1.4] text-slate-500" aria-label="Breadcrumb">
    <a href="{{ route('user.tim-kerja.index') }}" class="inline-flex items-center gap-1.5 text-slate-500 no-underline font-medium transition-colors hover:text-[#13416B]">
        Proyeksi RTK
    </a>
    <i class="fas fa-chevron-right text-[9px] text-slate-400 select-none" aria-hidden="true"></i>
    <span class="sirenata-bc-current text-slate-800 font-semibold max-w-full overflow-hidden text-ellipsis whitespace-nowrap" aria-current="page">
        {{ $project ? $project->name : 'Simulasi Mandiri' }}
    </span>
</nav>
