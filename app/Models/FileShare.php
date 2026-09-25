<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileShare extends Model
{
    protected $fillable = [
        'file_id',
        'owner_id',
        'shared_user_id',
        'permission',
        'start_date',
        'expiry_date',
        'reason',
        'status',
        'source',

        // One-time decryption access
        'one_time_key_hash',
        'key_attempted_at',
        'key_attempt_count',
        'key_locked_at',
        'key_used_at',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'expiry_date' => 'datetime',
        'key_attempted_at' => 'datetime',
        'key_attempt_count' => 'integer',
        'key_locked_at' => 'datetime',
        'key_used_at' => 'datetime',
    ];

    public function file()
    {
        return $this->belongsTo(
            EmployeeFile::class,
            'file_id'
        );
    }

    public function owner()
    {
        return $this->belongsTo(
            User::class,
            'owner_id'
        );
    }

    public function sharedUser()
    {
        return $this->belongsTo(
            User::class,
            'shared_user_id'
        );
    }
}
