<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectRtkData;
use Modules\RTKCalculator\Models\RtkActivityLog;
use Modules\RTKCalculator\Models\RtkComment;
use Modules\User\Enums\InstitutionType;
use Modules\User\Models\UserProfile;
use Modules\Roles\Models\Role;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function makeRtkUser(string $name, ?InstitutionType $institutionType = InstitutionType::PROVINSI): User
{
    Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

    $user = User::factory()->create([
        'name' => $name,
        'email_verified_at' => now(),
    ]);
    $user->assignRole('user');

    if ($institutionType !== null) {
        UserProfile::create([
            'user_id' => $user->id,
            'full_name' => $name,
            'institution_type' => $institutionType->value,
            'instansi' => $institutionType === InstitutionType::SWASTA ? 'PT Contoh Swasta' : 'Disnaker Provinsi Kaltara',
        ]);
    }

    return $user->fresh('profile');
}

function makeRtkProject(User $leader, array $members = [], string $status = Project::STATUS_ON_PROGRESS): Project
{
    return Project::create([
        'name' => 'Proyeksi RTK Kaltara 2025-2029',
        'start_date' => now()->subDays(5),
        'end_date' => now()->addDays(60),
        'duration' => 65,
        'team_leader' => $leader->id,
        'team_members' => array_map(static fn (User $m) => $m->id, $members),
        'type' => 'Provinsi',
        'status' => $status,
        'created_by' => $leader->id,
    ]);
}

function loadGoldenRtkPayload(): array
{
    $golden = json_decode(file_get_contents(__DIR__.'/../Fixtures/kaltara_golden.json'), true);

    return [
        'nama_daerah' => 'Kalimantan Utara',
        'hA' => (int) $golden['P']['hA'],
        'hZ' => (int) $golden['P']['hZ'],
        'pA' => (int) $golden['P']['pA'],
        'pZ' => (int) $golden['P']['pZ'],
        'jml_sheet' => 24,
        'data' => json_encode([
            'raw' => $golden['RAW'],
            'params' => $golden['P'],
            'target' => $golden['target'],
        ]),
    ];
}

it('allows non-swasta user to open sandbox and blocks swasta user', function () {
    $instansiUser = makeRtkUser('Perencana Instansi', InstitutionType::PROVINSI);
    $swastaUser = makeRtkUser('Pengguna Swasta', InstitutionType::SWASTA);

    $this->actingAs($instansiUser)
        ->get(route('user.rtk-calculator.sandbox'))
        ->assertOk()
        ->assertSee('Mode Simulasi Mandiri', false);

    $this->actingAs($swastaUser)
        ->get(route('user.rtk-calculator.sandbox'))
        ->assertForbidden();
});

it('enforces role-based workspace access for leader, member, and non-member', function () {
    $leader = makeRtkUser('Ketua Tim');
    $member = makeRtkUser('Anggota Tim');
    $outsider = makeRtkUser('Bukan Anggota');

    $project = makeRtkProject($leader, [$member]);

    $this->actingAs($leader)
        ->get(route('user.rtk-calculator.project', ['projectId' => $project->id]))
        ->assertOk()
        ->assertSee('Mode Edit (Ketua Tim)', false);

    $this->actingAs($member)
        ->get(route('user.rtk-calculator.project', ['projectId' => $project->id]))
        ->assertOk()
        ->assertSee('Hanya Lihat &amp; Komentar (Anggota)', false);

    $this->actingAs($outsider)
        ->get(route('user.rtk-calculator.project', ['projectId' => $project->id]))
        ->assertForbidden();
});

it('allows leader to save projection with computed 9-projection snapshot, enforces optimistic locking, and blocks member saves', function () {
    $leader = makeRtkUser('Ketua Tim');
    $member = makeRtkUser('Anggota Tim');
    $project = makeRtkProject($leader, [$member]);
    $payload = loadGoldenRtkPayload();

    // Member is blocked (403) from saving projection
    $this->actingAs($member)
        ->postJson(route('api.rtk-calculator.projects.save', ['projectId' => $project->id]), $payload)
        ->assertForbidden()
        ->assertJsonPath('success', false);

    // Leader saves revision #1
    $save1 = $this->actingAs($leader)
        ->postJson(route('api.rtk-calculator.projects.save', ['projectId' => $project->id]), $payload)
        ->assertOk()
        ->assertJson([
            'success' => true,
            'revision' => 1,
            'has_computed_snapshot' => true,
        ]);

    $record = ProjectRtkData::where('project_id', $project->id)->first();
    expect($record)->not->toBeNull();
    expect((int) $record->revision)->toBe(1);
    expect($record->computed_data)->not->toBeNull();

    $computed = json_decode($record->computed_data, true);
    expect($computed['_KONSISTENSI'])->toBeArray()->toHaveCount(12);
    expect(collect($computed['_KONSISTENSI'])->every(fn (array $c) => $c['lulus'] === true))->toBeTrue();

    expect(RtkActivityLog::where('project_id', $project->id)->count())->toBe(1);

    // Leader saves revision #2 with valid expected_revision = 1
    $this->actingAs($leader)
        ->postJson(route('api.rtk-calculator.projects.save', ['projectId' => $project->id]), array_merge($payload, [
            'expected_revision' => 1,
        ]))
        ->assertOk()
        ->assertJsonPath('revision', 2);

    // Stale expected_revision = 1 triggers 409 Conflict
    $this->actingAs($leader)
        ->postJson(route('api.rtk-calculator.projects.save', ['projectId' => $project->id]), array_merge($payload, [
            'expected_revision' => 1,
        ]))
        ->assertStatus(409)
        ->assertJson([
            'success' => false,
            'conflict' => true,
            'latest_revision' => 2,
        ]);
});

it('syncs latest revision and presence heartbeat to member and blocks non-member', function () {
    $leader = makeRtkUser('Ketua Tim');
    $member = makeRtkUser('Anggota Tim');
    $outsider = makeRtkUser('Bukan Anggota');
    $project = makeRtkProject($leader, [$member]);
    $payload = loadGoldenRtkPayload();

    $this->actingAs($leader)
        ->postJson(route('api.rtk-calculator.projects.save', ['projectId' => $project->id]), $payload)
        ->assertOk();

    // Member polls with since_revision=0 -> receives changed=true + data + computed_data + presence
    $syncResponse = $this->actingAs($member)
        ->getJson(route('api.rtk-calculator.projects.sync', [
            'projectId' => $project->id,
            'since_revision' => 0,
            'indicator' => 'puk',
        ]))
        ->assertOk()
        ->assertJson([
            'success' => true,
            'changed' => true,
            'revision' => 1,
            'nama_daerah' => 'Kalimantan Utara',
        ]);

    expect($syncResponse->json('data'))->not->toBeNull();
    expect($syncResponse->json('computed_data'))->not->toBeNull();
    expect($syncResponse->json('presence'))->toBeArray()->not->toBeEmpty();

    // Member polls again with since_revision=1 -> changed=false (lightweight payload)
    $this->actingAs($member)
        ->getJson(route('api.rtk-calculator.projects.sync', [
            'projectId' => $project->id,
            'since_revision' => 1,
        ]))
        ->assertOk()
        ->assertJson([
            'success' => true,
            'changed' => false,
            'revision' => 1,
        ])
        ->assertJsonMissingPath('data');

    // Non-member is blocked
    $this->actingAs($outsider)
        ->getJson(route('api.rtk-calculator.projects.sync', ['projectId' => $project->id]))
        ->assertForbidden();
});

it('supports Google Sheets-style anchored comments, replies, and resolve workflow', function () {
    $leader = makeRtkUser('Ketua Tim');
    $member = makeRtkUser('Anggota Tim');
    $outsider = makeRtkUser('Bukan Anggota');
    $project = makeRtkProject($leader, [$member]);

    // Member creates an anchored comment on a specific cell
    $createRes = $this->actingAs($member)
        ->postJson(route('api.rtk-calculator.projects.comments.store', ['projectId' => $project->id]), [
            'indicator_id' => 'tpak',
            'table_code' => 'T2.1',
            'row_label' => 'Laki-laki 25-29',
            'year' => 2027,
            'body' => 'Mohon dicek kembali proyeksi TPAK 2027, angkanya sedikit melonjak.',
        ])
        ->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('comment.indicator_id', 'tpak')
        ->assertJsonPath('comment.table_code', 'T2.1')
        ->assertJsonPath('comment.year', 2027)
        ->assertJsonPath('comment.status', 'open');

    $commentId = $createRes->json('comment.id');

    // Leader replies to member's comment
    $this->actingAs($leader)
        ->postJson(route('api.rtk-calculator.projects.comments.store', ['projectId' => $project->id]), [
            'parent_id' => $commentId,
            'body' => 'Sudah dicek, mengikuti tren BPS 2020-2024.',
        ])
        ->assertCreated()
        ->assertJsonPath('comment.parent_id', $commentId);

    // List comments includes nested reply
    $this->actingAs($member)
        ->getJson(route('api.rtk-calculator.projects.comments.index', ['projectId' => $project->id]))
        ->assertOk()
        ->assertJsonCount(1, 'comments')
        ->assertJsonCount(1, 'comments.0.replies');

    // Leader resolves the comment
    $this->actingAs($leader)
        ->patchJson(route('api.rtk-calculator.projects.comments.resolve', [
            'projectId' => $project->id,
            'commentId' => $commentId,
        ]))
        ->assertOk()
        ->assertJsonPath('comment.status', 'resolved');

    expect(RtkComment::find($commentId)->status)->toBe('resolved');

    // Non-member cannot comment or list comments
    $this->actingAs($outsider)
        ->postJson(route('api.rtk-calculator.projects.comments.store', ['projectId' => $project->id]), [
            'body' => 'Komentar ilegal',
        ])
        ->assertForbidden();
});

it('calculates all 9 projections via API endpoint with 12/12 passing checks', function () {
    $user = makeRtkUser('Analis RTK');
    $golden = json_decode(file_get_contents(__DIR__.'/../Fixtures/kaltara_golden.json'), true);

    $response = $this->actingAs($user)
        ->postJson(route('api.rtk-calculator.calculate'), [
            'raw' => $golden['RAW'],
            'params' => $golden['P'],
            'target' => $golden['target'],
        ])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(12, 'konsistensi');

    $konsistensi = $response->json('konsistensi');
    expect(collect($konsistensi)->every(fn (array $c) => $c['lulus'] === true))->toBeTrue();
});

it('renders card-based Proyeksi RTK page with leader, members, and progress for ASN users, and blocks swasta/non-ASN users', function () {
    $leader = makeRtkUser('Budi Santoso', InstitutionType::PROVINSI);
    $member1 = makeRtkUser('Siti Rahma', InstitutionType::PROVINSI);
    $member2 = makeRtkUser('Andi Wijaya', InstitutionType::KAB_KOTA);
    $swastaUser = makeRtkUser('Dewi Swasta', InstitutionType::SWASTA);
    $noSectorUser = makeRtkUser('User Tanpa Instansi', null);

    $project = makeRtkProject($leader, [$member1, $member2]);

    // Member sees leader, fellow members, progress, and Proyeksi RTK sidebar menu
    $this->actingAs($member1)
        ->get(route('user.tim-kerja.index'))
        ->assertOk()
        ->assertSee('Budi Santoso', false)
        ->assertSee('Siti Rahma', false)
        ->assertSee('Andi Wijaya', false)
        ->assertSee('Progres Waktu Proyek', false)
        ->assertSee('Status Data Proyeksi RTK', false)
        ->assertSee('Proyeksi RTK', false)
        ->assertDontSee('<table', false);

    // Swasta user is blocked from Proyeksi RTK page (403)
    $this->actingAs($swastaUser)
        ->get(route('user.tim-kerja.index'))
        ->assertForbidden();

    // Non-swasta user without filled institution_type can still access if in project
    $this->actingAs($noSectorUser)
        ->get(route('user.tim-kerja.index'))
        ->assertOk();
});

