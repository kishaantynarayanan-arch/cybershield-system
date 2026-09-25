<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'file_id',
        'access_request_id',
        'title',
        'message',
        'type',
        'is_read',
        'is_resolved',
        'resolved_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_resolved' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function file()
    {
        return $this->belongsTo(EmployeeFile::class, 'file_id');
    }

    public function accessRequest()
    {
        return $this->belongsTo(
            AccessRequest::class,
            'access_request_id'
        );
    }
}