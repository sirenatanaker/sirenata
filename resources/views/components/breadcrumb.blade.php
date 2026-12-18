@props([
    'items' => [],
    'home' => null,
    'showHome' => true,
])

@php
    $displayHome = $showHome && $home !== false;
    $resolvedHome = $home;
    if ($displayHome && is_null($resolvedHome)) {
        if (auth()->check()) {
            $user = auth()->user();
            if (method_exists($user, 'getRedirectRoute')) {
                $homeRoute = $user->getRedirectRoute();
                if (\Illuminate\Support\Facades\Route::has($homeRoute)) {
                    $resolvedHome = route($homeRoute);
                }
            }
        }
        if (is_null($resolvedHome)) {
            $resolvedHome = Route::has('super-admin.dashboard') ? route('super-admin.dashboard') : url('/');
        }
    }
@endphp

<nav {{ $attributes->merge(['class' => 'flex mb-4 sm:mb-6']) }} aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-2">
        @if ($displayHome)
            <li class="inline-flex items-center">
                <a href="{{ $resolvedHome }}"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                </a>
            </li>
        @endif
        @foreach ($items as $item)
            <li>
                <div class="flex items-center">
                    @if ($displayHome || !$loop->first)
                        <svg class="w-5 h-5 text-slate-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    @endif
                    @if (isset($item['url']) && !$loop->last)
                        <a href="{{ $item['url'] }}"
                            class="{{ ($displayHome || !$loop->first) ? 'ml-1 md:ml-2 ' : '' }}text-sm font-medium text-slate-500 hover:text-[#0B5CFF] transition-colors">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span aria-current="page"
                            class="{{ ($displayHome || !$loop->first) ? 'ml-1 md:ml-2 ' : '' }}text-sm font-semibold text-slate-900">
                            {{ $item['label'] }}
                        </span>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</nav>
