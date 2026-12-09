<?php

use App\Models\User;
use Modules\Project\Enums\ProjectType;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectRtkData;
use Modules\Roles\Models\Role;
use Modules\User\Enums\InstitutionType;
use Modules\User\Models\UserProfile;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'admin-pusat', 'guard_name' => 'web']);
});

test('creating and updating a project automatically syncs pivot project_members and strips duplicate leader', function () {
    $leader = User::factory()->create();
    $memberA = User::factory()->create();
    $memberB = User::factory()->create();
    $outsider = User::factory()->create();

    $project = Project::create([
        'name'         => 'Proyek RTK Nasional 2026',
        'start_date'   => now()->subDays(5)->toDateString(),
        'end_date'     => now()->addMonths(3)->toDateString(),
        'duration'     => 3,
        'team_leader'  => $leader->id,
        'team_members' => [$leader->id, $memberA->id, $memberA->id, $memberB->id],
        'type'         => ProjectType::NASIONAL->value,
        'status'       => Project::STATUS_ON_PROGRESS,
    ]);

    expect($project->fresh()->team_members)->toBe([$memberA->id, $memberB->id])
        ->and($project->isLeader($leader))->toBeTrue()
        ->and($project->isMember($memberA))->toBeTrue()
        ->and($project->isMember($memberB))->toBeTrue()
        ->and($project->hasParticipant($outsider))->toBeFalse()
        ->and($project->roleFor($leader))->toBe(Project::ROLE_LEADER)
        ->and($project->roleFor($memberA))->toBe(Project::ROLE_MEMBER)
        ->and($project->roleFor($outsider))->toBeNull();

    $this->assertDatabaseHas('project_members', [
        'project_id' => $project->id,
        'user_id'    => $leader->id,
        'role'       => Project::ROLE_LEADER,
    ]);
    $this->assertDatabaseHas('project_members', [
        'project_id' => $project->id,
        'user_id'    => $memberA->id,
        'role'       => Project::ROLE_MEMBER,
    ]);
    $this->assertDatabaseHas('project_members', [
        'project_id' => $project->id,
        'user_id'    => $memberB->id,
        'role'       => Project::ROLE_MEMBER,
    ]);

    expect(Project::forUser($leader)->pluck('id')->all())->toContain($project->id)
        ->and(Project::forUser($memberA)->pluck('id')->all())->toContain($project->id)
        ->and(Project::forUser($outsider)->pluck('id')->all())->not->toContain($project->id);

    // Ganti ketua tim & hapus memberB -> pivot ikut sinkron otomatis
    $project->update([
        'team_leader'  => $memberA->id,
        'team_members' => [$leader->id],
    ]);

    $project->refresh();
    expect($project->isLeader($memberA))->toBeTrue()
        ->and($project->isMember($leader))->toBeTrue()
        ->and($project->hasParticipant($memberB))->toBeFalse();

    $this->assertDatabaseMissing('project_members', [
        'project_id' => $project->id,
        'user_id'    => $memberB->id,
    ]);
});

test('ketua tim can edit and delete projection while anggota is strictly read-only', function () {
    $leader = User::factory()->create(['email_verified_at' => now()]);
    $leader->assignRole('user');

    $member = User::factory()->create(['email_verified_at' => now()]);
    $member->assignRole('user');

    $outsider = User::factory()->create(['email_verified_at' => now()]);
    $outsider->assignRole('user');

    $project = Project::create([
        'name'         => 'Proyeksi RTK Provinsi',
        'start_date'   => now()->subDay()->toDateString(),
        'end_date'     => now()->addMonths(2)->toDateString(),
        'duration'     => 2,
        'team_leader'  => $leader->id,
        'team_members' => [$member->id],
        'type'         => ProjectType::PROVINSI->value,
        'status'       => Project::STATUS_ON_PROGRESS,
    ]);

    // 1. Ketua Tim bisa membuka lembar kerja dengan mode edit (canEdit = true)
    $this->actingAs($leader)
        ->get(route('user.kalkulator.project', $project->id))
        ->assertOk()
        ->assertViewHas('canEdit', true)
        ->assertViewHas('isReadOnly', false)
        ->assertViewHas('projectRole', Project::ROLE_LEADER);

    // 2. Ketua Tim bisa menyimpan proyeksi dan updated_by tercatat
    $saveResponse = $this->actingAs($leader)
        ->postJson(route('rtk.save'), [
            'project_id'  => $project->id,
            'nama_daerah' => 'Jawa Barat',
            'hA'          => 2020,
            'hZ'          => 2024,
            'pA'          => 2025,
            'pZ'          => 2029,
            'jml_sheet'   => 9,
            'data'        => '{"sheet1":[]}',
        ])
        ->assertOk()
        ->assertJson(['success' => true]);

    $recordId = $saveResponse->json('user_id');

    $this->assertDatabaseHas('project_rtk_data', [
        'id'         => $recordId,
        'project_id' => $project->id,
        'updated_by' => $leader->id,
    ]);

    // 3. Anggota bisa membuka lembar kerja (read-only) & memuat data proyeksi
    $this->actingAs($member)
        ->get(route('user.kalkulator.project', $project->id))
        ->assertOk()
        ->assertViewHas('canEdit', false)
        ->assertViewHas('isReadOnly', true)
        ->assertViewHas('projectRole', Project::ROLE_MEMBER);

    $this->actingAs($member)
        ->getJson(route('rtk.load', ['id' => $recordId]))
        ->assertOk()
        ->assertJson([
            'success'      => true,
            'project_role' => Project::ROLE_MEMBER,
            'can_edit'     => false,
        ]);

    // 4. Anggota DITOLAK (403) saat mencoba menyimpan atau menghapus proyeksi
    $this->actingAs($member)
        ->postJson(route('rtk.save'), [
            'project_id'  => $project->id,
            'nama_daerah' => 'Jawa Barat',
            'hA'          => 2020,
            'hZ'          => 2024,
            'pA'          => 2025,
            'pZ'          => 2029,
            'data'        => '{"hacked":true}',
        ])
        ->assertStatus(403);

    $this->actingAs($member)
        ->postJson(route('rtk.delete'), ['user_id' => $recordId])
        ->assertStatus(403);

    // 5. User di luar proyek DITOLAK (403) pada semua aksi
    $this->actingAs($outsider)
        ->get(route('user.kalkulator.project', $project->id))
        ->assertStatus(403);

    $this->actingAs($outsider)
        ->getJson(route('rtk.load', ['id' => $recordId]))
        ->assertStatus(403);

    // 6. Ketua Tim bisa menghapus proyeksi selama status On Progress
    $this->actingAs($leader)
        ->postJson(route('rtk.delete'), ['user_id' => $recordId])
        ->assertOk()
        ->assertJson(['success' => true]);

    expect(ProjectRtkData::find($recordId))->toBeNull();
});

test('completed projects become read-only for ketua tim and draft projects cannot be opened', function () {
    $leader = User::factory()->create(['email_verified_at' => now()]);
    $leader->assignRole('user');

    $completedProject = Project::create([
        'name'        => 'Proyek Selesai',
        'start_date'  => now()->subMonths(3)->toDateString(),
        'end_date'    => now()->subDays(2)->toDateString(),
        'duration'    => 3,
        'team_leader' => $leader->id,
        'type'        => ProjectType::NASIONAL->value,
        'status'      => Project::STATUS_COMPLETED,
    ]);

    $this->actingAs($leader)
        ->get(route('user.kalkulator.project', $completedProject->id))
        ->assertOk()
        ->assertViewHas('canEdit', false)
        ->assertViewHas('isReadOnly', true);

    $this->actingAs($leader)
        ->postJson(route('rtk.save'), [
            'project_id'  => $completedProject->id,
            'nama_daerah' => 'Nasional',
            'data'        => '{}',
        ])
        ->assertStatus(403);

    $draftProject = Project::create([
        'name'        => 'Proyek Draft',
        'start_date'  => now()->toDateString(),
        'end_date'    => now()->addMonth()->toDateString(),
        'duration'    => 1,
        'team_leader' => $leader->id,
        'type'        => ProjectType::NASIONAL->value,
        'status'      => Project::STATUS_DRAFT,
    ]);

    $this->actingAs($leader)
        ->get(route('user.kalkulator.project', $draftProject->id))
        ->assertStatus(403);
});

test('admin pusat project creation rejects swasta users and duplicate leader in members', function () {
    $adminPusat = User::factory()->create(['email_verified_at' => now()]);
    $adminPusat->assignRole('admin-pusat');

    $instansiUser = User::factory()->create();
    $instansiUser->assignRole('user');
    UserProfile::create([
        'user_id'          => $instansiUser->id,
        'full_name'        => 'Pegawai Instansi',
        'institution_type' => InstitutionType::PUSAT,
        'instansi'         => 'Kemnaker RI',
    ]);

    $swastaUser = User::factory()->create();
    $swastaUser->assignRole('user');
    UserProfile::create([
        'user_id'          => $swastaUser->id,
        'full_name'        => 'Peserta Swasta',
        'institution_type' => InstitutionType::SWASTA,
        'instansi'         => 'PT Contoh Swasta',
    ]);

    // Menolak user Swasta sebagai ketua / anggota
    $this->actingAs($adminPusat)
        ->post(route('admin-pusat.project.store'), [
            'proyekName'  => 'Proyek Uji Swasta',
            'startDate'   => now()->toDateString(),
            'endDate'     => now()->addMonth()->toDateString(),
            'duration'    => 1,
            'teamLeader'  => $swastaUser->id,
            'teamMembers' => [$instansiUser->id],
        ])
        ->assertSessionHasErrors('teamLeader');

    // Menolak ketua masuk ganda di teamMembers
    $this->actingAs($adminPusat)
        ->post(route('admin-pusat.project.store'), [
            'proyekName'  => 'Proyek Uji Duplikat',
            'startDate'   => now()->toDateString(),
            'endDate'     => now()->addMonth()->toDateString(),
            'duration'    => 1,
            'teamLeader'  => $instansiUser->id,
            'teamMembers' => [$instansiUser->id],
        ])
        ->assertSessionHasErrors('teamMembers.0');
});
