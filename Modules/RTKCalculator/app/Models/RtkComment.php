<?php

namespace Modules\RTKCalculator\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectRtkData;

class RtkComment extends Model
{
    protected $table = 'rtk_comments';

    protected $fillable = [
        'project_id',
        'rtk_data_id',
        'user_id',
        'parent_id',
        'indicator_id',
        'characteristic_id',
        'table_code',
        'row_label',
        'year',
        'body',
        'status',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'year' => 'integer',
        'resolved_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function rtkData(): BelongsTo
    {
        return $this->belongsTo(ProjectRtkData::class, 'rtk_data_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('created_at');
    }
}
