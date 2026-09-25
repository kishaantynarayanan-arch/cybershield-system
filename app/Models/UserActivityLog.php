<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'event_type',
        'file_id',
        'classification',
        'ip_address',
        'device',
        'bytes',
        'is_new_ip',
        'is_new_device',
        'metadata',
    ];

    protected $casts = [
        'bytes' => 'integer',
        'is_new_ip' => 'boolean',
        'is_new_device' => 'boolean',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function file()
    {
        return $this->belongsTo(EmployeeFile::class, 'file_id');
    }
}
