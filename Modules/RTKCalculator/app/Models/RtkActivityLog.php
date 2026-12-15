<?php

namespace Modules\RTKCalculator\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectRtkData;

class RtkActivityLog extends Model
{
    public $timestamps = false;

    protected $table = 'rtk_activity_logs';

    protected $fillable = [
        'project_id',
        'rtk_data_id',
        'user_id',
        'action',
        'summary',
        'meta',
        'created_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'created_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function rtkData(): BelongsTo
    {
        return $this->belongsTo(ProjectRtkData::class, 'rtk_data_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
