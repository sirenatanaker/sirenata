@props(['success' => 'Successfully', 'error' => 'Error!'])

@if (session('success'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 60000)" x-show="show" x-transition id="alert-3"
        class="flex sm:items-center p-4 mb-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-200" role="alert">
        <svg class="w-4 h-4 shrink-0 mt-0.5 md:mt-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
            height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>

        <span class="sr-only">Info</span>

        <div class="ms-2 text-sm">
            {{ $success }} - {{ session('success') }}
        </div>

        <button type="button" @click="show = false"
            class="ms-auto -mx-1.5 -my-1.5 rounded focus:ring-2 focus:ring-emerald-300 p-1.5 hover:bg-emerald-100 inline-flex items-center justify-center h-8 w-8"
            aria-label="Close">
            <span class="sr-only">Close</span>
            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M6 18 17.94 6M18 18 6.06 6" />
            </svg>
        </button>
    </div>
@endif

@if (session('warning'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 60000)" x-show="show" x-transition id="alert-warning"
        class="flex sm:items-center p-4 mb-4 text-sm text-amber-800 rounded-lg bg-amber-50 border border-amber-200" role="alert">
        <svg class="w-4 h-4 shrink-0 mt-0.5 md:mt-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
            height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>

        <span class="sr-only">Warning</span>

        <div class="ms-2 text-sm">
            <span class="font-medium">Peringatan!</span> {{ session('warning') }}
        </div>

        <button type="button" @click="show = false"
            class="ms-auto -mx-1.5 -my-1.5 rounded focus:ring-2 focus:ring-amber-300 p-1.5 hover:bg-amber-100 inline-flex items-center justify-center h-8 w-8"
            aria-label="Close">
            <span class="sr-only">Close</span>
            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M6 18 17.94 6M18 18 6.06 6" />
            </svg>
        </button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 60000)" x-show="show" x-transition id="alert-error"
        class="flex sm:items-center p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
        <svg class="w-4 h-4 shrink-0 mt-0.5 md:mt-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
            height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>

        <span class="sr-only">Error</span>

        <div class="ms-2 text-sm">
            <span class="font-medium">{{ $error }}</span> {{ session('error') }}
        </div>

        <button type="button" @click="show = false"
            class="ms-auto -mx-1.5 -my-1.5 rounded focus:ring-2 focus:ring-red-300 p-1.5 hover:bg-red-100 inline-flex items-center justify-center h-8 w-8"
            aria-label="Close">
            <span class="sr-only">Close</span>
            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M6 18 17.94 6M18 18 6.06 6" />
            </svg>
        </button>
    </div>
@endif
