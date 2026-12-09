<?php

namespace Modules\Project\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;
use Modules\LMS\Models\Course;

class Project extends Model
{
    use HasFactory;

    public const ROLE_LEADER = 'leader';
    public const ROLE_MEMBER = 'member';

    public const STATUS_DRAFT = 'Draft';
    public const STATUS_WAITING_TEAM = 'Menunggu Tim';
    public const STATUS_ON_PROGRESS = 'On Progress';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_EXPIRED = 'Kedaluwarsa';

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'duration',
        'team_leader',
        'team_members',
        'type',
        'status',
        'sk_document',
        'created_by',
        'prerequisite_course_id',
        'prerequisite_course_ids',
        'is_prerequisite_active',
        'approved_at', 
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'team_members' => 'array',
        'prerequisite_course_ids' => 'array',
        'is_prerequisite_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Project $project) {
            // Normalisasi daftar anggota: pastikan array unik, string UUID, dan tidak menduplikasi team_leader
            $leaderId = $project->team_leader ? (string) $project->team_leader : null;
            $rawMembers = $project->team_members;

            if (is_string($rawMembers)) {
                $rawMembers = json_decode($rawMembers, true) ?? [];
            }

            if (is_array($rawMembers)) {
                $normalized = array_values(array_unique(array_filter(
                    array_map(static fn ($id) => trim((string) $id), $rawMembers),
                    static fn (string $id) => $id !== '' && $id !== $leaderId
                )));

                $project->team_members = $normalized;
            }
        });

        static::saved(function (Project $project) {
            if ($project->wasRecentlyCreated || $project->wasChanged(['team_leader', 'team_members'])) {
                $project->syncParticipantsFromAttributes();
            }
        });
    }

    /**
     * Accessor Status: Pengecekan otomatis 14 hari tanpa command/scheduler.
     */
    public function getStatusAttribute($value)
    {
        // Jika status di database 'Menunggu Tim' dan approved_at sudah terisi
        if ($value === 'Menunggu Tim' && $this->approved_at) {
            // Hitung selisih hari dari approved_at ke hari ini
            if (now()->diffInDays($this->approved_at) >= 14) {
                // Otomatis update status ke database saat data diakses
                $this->attributes['status'] = 'Kedaluwarsa';
                $this->saveQuietly();

                return 'Kedaluwarsa';
            }
        }

        return $value;
    }

    /**
     * Helper Atribut untuk mengambil sisa hari penentuan tim
     */
    public function getSisaHariPenentuanTimAttribute()
    {
        if ($this->status !== 'Menunggu Tim' || !$this->approved_at) {
            return 0;
        }

        $deadline = $this->approved_at->copy()->addDays(14);
        $sisaHari = now()->diffInDays($deadline, false);

        return $sisaHari > 0 ? (int) $sisaHari : 0;
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'team_leader');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Seluruh peserta proyek (Ketua Tim + Anggota Tim) melalui tabel pivot project_members.
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_members')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Hanya Anggota Tim (non-ketua) melalui tabel pivot project_members.
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_members')
            ->withPivot('role')
            ->wherePivot('role', self::ROLE_MEMBER)
            ->withTimestamps();
    }

    /**
     * Seluruh data proyeksi RTK milik proyek ini.
     */
    public function rtkData(): HasMany
    {
        return $this->hasMany(ProjectRtkData::class);
    }

    /**
     * Scope proyek yang diikuti user (baik sebagai Ketua Tim maupun Anggota).
     */
    public function scopeForUser(Builder $query, User|string $user): Builder
    {
        $userId = $user instanceof User ? (string) $user->getKey() : (string) $user;

        return $query->where(function (Builder $q) use ($userId) {
            if (Schema::hasTable('project_members')) {
                $q->whereHas('participants', fn (Builder $sub) => $sub->where('users.id', $userId))
                    ->orWhere('team_leader', $userId)
                    ->orWhereJsonContains('team_members', $userId);
            } else {
                $q->where('team_leader', $userId)
                    ->orWhereJsonContains('team_members', $userId);
            }
        });
    }

    /**
     * Sinkronisasi tabel pivot project_members dari atribut team_leader & team_members.
     */
    public function syncParticipantsFromAttributes(): void
    {
        if (! Schema::hasTable('project_members')) {
            return;
        }

        $syncPayload = [];
        $leaderId = $this->team_leader ? (string) $this->team_leader : null;

        $rawMembers = is_array($this->team_members)
            ? $this->team_members
            : (json_decode((string) ($this->team_members ?? '[]'), true) ?? []);

        $candidateIds = [];
        if ($leaderId) {
            $candidateIds[] = $leaderId;
        }
        foreach ($rawMembers as $memberId) {
            $memberId = trim((string) $memberId);
            if ($memberId !== '' && $memberId !== $leaderId) {
                $candidateIds[] = $memberId;
            }
        }

        $validUserIds = empty($candidateIds)
            ? []
            : User::whereIn('id', array_values(array_unique($candidateIds)))
                ->pluck('id')
                ->map(static fn ($id) => (string) $id)
                ->flip()
                ->all();

        if ($leaderId && isset($validUserIds[$leaderId])) {
            $syncPayload[$leaderId] = ['role' => self::ROLE_LEADER];
        }

        foreach ($rawMembers as $memberId) {
            $memberId = trim((string) $memberId);
            if ($memberId !== '' && $memberId !== $leaderId && isset($validUserIds[$memberId])) {
                $syncPayload[$memberId] = ['role' => self::ROLE_MEMBER];
            }
        }

        $this->participants()->sync($syncPayload);
    }

    /**
     * Menentukan peran user pada proyek ini: 'leader', 'member', atau null.
     */
    public function roleFor(User|string|null $user): ?string
    {
        if ($user === null) {
            return null;
        }

        $userId = $user instanceof User ? (string) $user->getKey() : (string) $user;
        if ($userId === '') {
            return null;
        }

        if ($this->relationLoaded('participants')) {
            $participant = $this->participants->firstWhere('id', $userId);
            if ($participant?->pivot?->role) {
                return (string) $participant->pivot->role;
            }
        }

        if ($this->team_leader && (string) $this->team_leader === $userId) {
            return self::ROLE_LEADER;
        }

        $members = is_array($this->team_members) ? $this->team_members : [];
        if (in_array($userId, array_map('strval', $members), true)) {
            return self::ROLE_MEMBER;
        }

        if (Schema::hasTable('project_members')) {
            $pivotRole = $this->participants()
                ->where('users.id', $userId)
                ->value('project_members.role');

            if ($pivotRole) {
                return (string) $pivotRole;
            }
        }

        return null;
    }

    public function isLeader(User|string|null $user): bool
    {
        return $this->roleFor($user) === self::ROLE_LEADER;
    }

    public function isMember(User|string|null $user): bool
    {
        return $this->roleFor($user) === self::ROLE_MEMBER;
    }

    public function hasParticipant(User|string|null $user): bool
    {
        return $this->roleFor($user) !== null;
    }

    /**
     * Apakah user boleh membuka & melihat lembar kerja / data proyeksi proyek ini?
     * (Ketua Tim atau Anggota saat proyek berstatus On Progress atau Completed)
     */
    public function canViewProjection(User|string|null $user): bool
    {
        if (! $this->hasParticipant($user)) {
            return false;
        }

        return in_array($this->status, [self::STATUS_ON_PROGRESS, self::STATUS_COMPLETED], true);
    }

    /**
     * Apakah user boleh mengubah / menyimpan / menghapus proyeksi proyek ini?
     * (Khusus Ketua Tim ketika proyek masih berstatus On Progress)
     */
    public function canEditProjection(User|string|null $user): bool
    {
        return $this->isLeader($user) && $this->status === self::STATUS_ON_PROGRESS;
    }

    public function prerequisiteCourse()
    {
        return $this->belongsTo(Course::class, 'prerequisite_course_id');
    }

    public function prerequisiteCourseIds(): array
    {
        $courseIds = $this->prerequisite_course_ids ?? [];

        if (! is_array($courseIds)) {
            $courseIds = [$courseIds];
        }

        if ($this->prerequisite_course_id && ! in_array($this->prerequisite_course_id, $courseIds, true)) {
            $courseIds[] = $this->prerequisite_course_id;
        }

        return array_values(array_unique(array_filter($courseIds)));
    }

    public function getProgressAttribute()
    {
        if ($this->status === 'Draft' || !$this->start_date || !$this->end_date) {
            return 0;
        }

        $now = now();

        if ($now->lessThan($this->start_date)) {
            return 0;
        }

        if ($now->greaterThan($this->end_date)) {
            return 100;
        }

        $totalDuration = $this->start_date->diffInDays($this->end_date);
        $elapsedDuration = $this->start_date->diffInDays($now);

        if ($totalDuration <= 0) {
            return 100;
        }

        return round(($elapsedDuration / $totalDuration) * 100);
    }
}
