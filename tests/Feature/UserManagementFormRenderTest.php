<?php

use App\Livewire\Dashboard\SuperAdmin\UserManagementCreate;
use App\Livewire\Dashboard\SuperAdmin\UserManagementEdit;
use App\Livewire\Dashboard\SuperAdmin\UserManagementTable;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Modules\MasterData\Models\Institution;
use Modules\Roles\Models\Role;
use Modules\User\Models\UserScope;

beforeEach(function () {
    Role::create(['name' => 'super-admin', 'guard_name' => 'web']);
    Role::create(['name' => 'user', 'guard_name' => 'web']);
});

test('super-admin user creation form renders', function () {
    Livewire::test(UserManagementCreate::class)
        ->assertOk()
        ->assertSee('Pilih Tingkatan Akun', false)
        ->assertSee('Lanjutkan', false)
        ->assertDontSee('Simpan Akun Admin', false);
});

test('super-admin user creation form advances to account step after choosing a level', function () {
    Livewire::test(UserManagementCreate::class)
        ->set('scopeLevelSelected', 'pusat')
        ->call('goToStep2')
        ->assertOk()
        ->assertSee('Informasi Akun Resmi', false)
        ->assertSee('Akun &amp; Wilayah', false)
        ->assertDontSee('Pilih Tingkatan Akun', false);
});

test('super-admin user edit form renders', function () {
    $user = User::create([
        'name' => 'User Contoh',
        'email' => 'contoh@kemnaker.go.id',
        'password' => 'password',
    ]);

    Livewire::test(UserManagementEdit::class, ['user' => $user])
        ->assertOk()
        ->assertSee('Informasi Pribadi', false);
});

test('create form reveals region fields step by step for kabkota role', function () {
    $kab = Role::create(['name' => 'admin-kab-kota', 'guard_name' => 'web']);

    Livewire::test(UserManagementCreate::class)
        ->set('scopeLevelSelected', 'kabkota')
        ->set('selectedSirenataRole', $kab->uuid)
        ->call('goToStep2')
        ->assertSee('Provinsi', false)
        ->assertSee('Pilih provinsi terlebih dahulu', false)
        ->set('province', '32')
        ->assertSee('Pilih kabupaten/kota', false)
        ->set('regency', '3273')
        ->assertSee('Lainnya', false);
});

test('create form can start at step two with a preset role', function () {
    Role::create(['name' => 'admin-pusat', 'guard_name' => 'web']);

    Livewire::withQueryParams(['role' => 'admin-pusat'])
        ->test(UserManagementCreate::class)
        ->assertOk()
        ->assertSee('Informasi Akun Resmi', false)
        ->assertSee('Lanjutkan ke Role', false)
        ->assertDontSee('Pilih Tingkatan Akun', false);
});

test('create form ignores an invalid preset role', function () {
    Livewire::withQueryParams(['role' => 'tidak-ada'])
        ->test(UserManagementCreate::class)
        ->assertOk()
        ->assertSee('Pilih Tingkatan Akun', false)
        ->assertDontSee('Simpan Akun Admin', false);
});

test('creation wizard blocks moving to step two without a role', function () {
    Livewire::test(UserManagementCreate::class)
        ->call('goToStep2')
        ->assertHasErrors(['scopeLevelSelected'])
        ->assertSee('Pilih Tingkatan Akun', false);
});

test('user role is not offered on the creation form', function () {
    $names = Livewire::test(UserManagementCreate::class)
        ->instance()
        ->availableSirenataRoles
        ->pluck('name')
        ->all();

    expect($names)->not->toContain('user')
        ->and($names)->not->toBeEmpty();
});

test('user table shows a role picker before any role is chosen', function () {
    Livewire::test(UserManagementTable::class)
        ->assertOk()
        ->assertSee('Pilih Tingkatan', false)
        ->assertSee('Super Admin', false)
        ->assertDontSee('Daftar Super Admin', false);
});

test('user table lists only users of the chosen role', function () {
    Role::create(['name' => 'admin-pusat', 'guard_name' => 'web']);

    $pusat = User::create(['name' => 'Pusat', 'email' => 'pusat.x@kemnaker.go.id', 'password' => 'password']);
    $pusat->assignRole('admin-pusat');
    $pusat->profile()->create(['surat_tugas' => 'surat-tugas/contoh.pdf', 'unit_kerja' => 'Direktorat Bina Perencanaan']);

    $biasa = User::create(['name' => 'Biasa', 'email' => 'biasa@kemnaker.go.id', 'password' => 'password']);
    $biasa->assignRole('user');

    Livewire::test(UserManagementTable::class)
        ->call('selectRole', 'admin-pusat')
        ->assertOk()
        ->assertSee('pusat.x@kemnaker.go.id', false)
        ->assertSee('Direktorat Bina Perencanaan', false)
        ->assertDontSee('biasa@kemnaker.go.id', false);
});

test('province filter narrows the admin-province table', function () {
    Role::create(['name' => 'admin-province', 'guard_name' => 'web']);

    $aceh = User::create(['name' => 'Aceh', 'email' => 'aceh@kemnaker.go.id', 'password' => 'password']);
    $aceh->assignRole('admin-province');
    UserScope::create(['user_id' => $aceh->id, 'province_code' => '11']);

    $jabar = User::create(['name' => 'Jabar', 'email' => 'jabar@kemnaker.go.id', 'password' => 'password']);
    $jabar->assignRole('admin-province');
    UserScope::create(['user_id' => $jabar->id, 'province_code' => '32']);

    Livewire::test(UserManagementTable::class)
        ->call('selectRole', 'admin-province')
        ->set('provinceCode', '11')
        ->assertOk()
        ->assertSee('aceh@kemnaker.go.id', false)
        ->assertDontSee('jabar@kemnaker.go.id', false);
});

test('user role shows a sector picker before the table', function () {
    Livewire::test(UserManagementTable::class)
        ->call('selectRole', 'user')
        ->assertOk()
        ->assertSee('Pilih Sektor', false)
        ->assertSee('Lembaga Pusat', false)
        ->assertDontSee('Daftar User', false);
});

test('swasta sector isolates company users and hides the document column', function () {
    $swasta = User::create(['name' => 'Swasta', 'email' => 'swasta2@contoh.id', 'password' => 'password']);
    $swasta->assignRole('user');
    $swasta->profile()->create(['institution_type' => 'swasta', 'instansi' => 'PT Maju']);

    $daerah = User::create(['name' => 'Daerah', 'email' => 'daerah@kemnaker.go.id', 'password' => 'password']);
    $daerah->assignRole('user');
    $daerah->profile()->create(['institution_type' => 'provinsi', 'instansi' => 'Dinas X']);

    Livewire::test(UserManagementTable::class)
        ->call('selectRole', 'user')
        ->call('selectSector', 'swasta')
        ->assertOk()
        ->assertSee('swasta2@contoh.id', false)
        ->assertSee('Perusahaan', false)
        ->assertSee('Provinsi', false)
        ->assertDontSee('daerah@kemnaker.go.id', false)
        ->assertDontSee('Unit Kerja', false)
        ->assertDontSee('Surat Tugas', false);
});

test('instansi-provinsi sector shows only the province column', function () {
    Livewire::test(UserManagementTable::class)
        ->call('selectRole', 'user')
        ->call('selectSector', 'instansi-provinsi')
        ->assertOk()
        ->assertSee('Provinsi', false)
        ->assertDontSee('Kabupaten/Kota', false)
        ->assertDontSee('Surat Tugas', false);
});

test('super-admin can create a pusat user without picking lembaga', function () {
    Storage::fake('public');
    Role::create(['name' => 'admin-pusat', 'guard_name' => 'web']);

    $roleUuid = Role::where('name', 'admin-pusat')->first()->uuid;

    Livewire::test(UserManagementCreate::class)
        ->set('scopeLevelSelected', 'pusat')
        ->set('selectedSirenataRole', $roleUuid)
        ->set('name', 'Pusat Baru')
        ->set('email', 'pusat.baru@kemnaker.go.id')
        ->set('phone', '081234567890')
        ->call('goToStep2')
        ->assertSee('Kementerian Ketenagakerjaan', false)
        ->set('unitKerja', 'Direktorat Bina Perencanaan')
        ->set('suratTugas', UploadedFile::fake()->create('tugas.pdf', 200))
        ->call('store')
        ->assertHasNoErrors()
        ->assertRedirect(route('super-admin.user-management.index'));

    $user = User::where('email', 'pusat.baru@kemnaker.go.id')->first();

    expect($user)->not->toBeNull()
        ->and($user->profile->instansi)->toBe('Kementerian Ketenagakerjaan')
        ->and($user->profile->unit_kerja)->toBe('Direktorat Bina Perencanaan')
        ->and($user->profile->surat_tugas)->not->toBeNull()
        ->and(Storage::disk('public')->exists($user->profile->surat_tugas))->toBeTrue()
        ->and($user->profile->institution_type)->toBe('pusat')
        ->and($user->hasRole('admin-pusat'))->toBeTrue();
});

test('super-admin can create a user with a manually added institution', function () {
    Storage::fake('public');
    Role::create(['name' => 'admin-province', 'guard_name' => 'web']);

    $roleUuid = Role::where('name', 'admin-province')->first()->uuid;

    Livewire::test(UserManagementCreate::class)
        ->set('scopeLevelSelected', 'provinsi')
        ->set('selectedSirenataRole', $roleUuid)
        ->set('name', 'Prov Baru')
        ->set('email', 'prov.baru@kemnaker.go.id')
        ->set('phone', '081234567891')
        ->set('province', '11')
        ->set('instansiOption', '__custom')
        ->set('instansiCustom', 'Dinas Baru')
        ->set('unitKerja', 'Bidang Pelatihan')
        ->set('suratTugas', UploadedFile::fake()->create('tugas.pdf', 200))
        ->call('store')
        ->assertHasNoErrors()
        ->assertRedirect(route('super-admin.user-management.index'));

    expect(Institution::where('name', 'Dinas Baru')->where('type', 'daerah')->where('province_code', '11')->exists())->toBeTrue()
        ->and(User::where('email', 'prov.baru@kemnaker.go.id')->first()->profile->instansi)->toBe('Dinas Baru');
});
