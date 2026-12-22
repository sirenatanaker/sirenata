<?php

namespace Modules\SSO\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SsoClientProfile extends Model
{
    protected $table = 'sso_client_profiles';

    protected $fillable = [
        'client_id',
        'app_url',
        'description',
        'available_roles',
        'auto_approve',
        'created_by',
    ];

    protected $casts = [
        'available_roles' => 'array',
        'auto_approve' => 'boolean',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(SsoClient::class, 'client_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
