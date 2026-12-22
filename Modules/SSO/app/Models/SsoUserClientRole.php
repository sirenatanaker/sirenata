<?php

namespace Modules\SSO\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SsoUserClientRole extends Model
{
    protected $table = 'sso_user_client_roles';

    protected $fillable = [
        'user_id',
        'client_id',
        'roles',
        'is_active',
    ];

    protected $casts = [
        'roles' => 'array',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(SsoClient::class, 'client_id', 'id');
    }
}
