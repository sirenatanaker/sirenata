@props([
    'status' => 'unknown',
    'progress' => 0,
])

@php
    $safeProgress = min(100, max(0, (int) $progress));

    $statusConfig = match (strtolower((string) $status)) {
        'completed' => [
            'color' => 'bg-emerald-600 text-white border-emerald-600',
            'label' => 'Selesai',
        ],
        'in_progress' => [
            'color' => 'bg-blue-600 text-white border-blue-600',
            'label' => 'Sedang Berjalan',
        ],
        'enrolled' => [
            'color' => 'bg-amber-500 text-white border-amber-500',
            'label' => 'Terdaftar',
        ],
        default => [
            'color' => 'bg-slate-100 text-slate-700 border-slate-200',
            'label' => 'Belum Dimulai',
        ],
    };

    $barColor = match (true) {
        $safeProgress >= 100 => 'bg-emerald-600',
        $safeProgress > 0 => 'bg-[#0B5CFF]',
        default => 'bg-slate-300',
    };
@endphp

<div class="w-44 space-y-1.5">
    <div class="flex items-center justify-between gap-2">
        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border whitespace-nowrap {{ $statusConfig['color'] }}">
            {{ $statusConfig['label'] }}
        </span>
        <span class="text-sm font-bold text-slate-900 tabular-nums whitespace-nowrap">
            {{ $safeProgress }}%
        </span>
    </div>

    <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden"
        role="progressbar" aria-valuenow="{{ $safeProgress }}" aria-valuemin="0" aria-valuemax="100">
        <div class="h-1.5 rounded-full {{ $barColor }}" style="width: {{ $safeProgress }}%"></div>
    </div>
</div>
