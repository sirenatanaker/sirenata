<x-dashboard::layouts.dashboard title="Tambah User">

    <div class="p-2 sm:p-6">
        <x-breadcrumb :show-home="false" :items="[['label' => 'Manajemen User', 'url' => route('super-admin.user-management.index')], ['label' => 'Tambah User']]" />

        <livewire:dashboard.super-admin.user-management-create />
    </div>

</x-dashboard::layouts.dashboard>
