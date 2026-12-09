<?php

namespace Modules\Project\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectRtkData extends Model
{
    protected $table = 'project_rtk_data';

    protected $fillable = [
        'project_id',
        'nama_daerah',
        'tahun_hist_awal',
        'tahun_hist_akhir',
        'tahun_proj_awal',
        'tahun_proj_akhir',
        'jml_sheet',
        'data',
        'size_bytes',
        'updated_by',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
