<x-dashboard::layouts.dashboard title="Ubah User">
    <div class="p-2 sm:p-6 space-y-5">
        <x-breadcrumb :show-home="false" :items="[['label' => 'Manajemen User', 'url' => route('super-admin.user-management.index')], ['label' => 'Ubah User']]" />

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-slate-900 tracking-tight" style="font-family: 'Oswald', sans-serif;">
                    {{ $user->name }}
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    <span>{{ $user->email }}</span>
                    <span class="text-slate-300 mx-1.5">|</span>
                    <span>Diperbarui {{ $user->updated_at->diffForHumans() }}</span>
                </p>
            </div>
        </div>

        <livewire:dashboard.super-admin.user-management-edit :user="$user" />
    </div>
</x-dashboard::layouts.dashboard>
