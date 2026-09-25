<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalFileShare extends Model
{
    protected $fillable = [
        'file_share_id',
        'created_by',
        'share_key_hash',
        'expires_at',
        'last_verified_at',
        'revoked_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_verified_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function sourceShare()
    {
        return $this->belongsTo(
            FileShare::class,
            'file_share_id'
        );
    }

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }
}
