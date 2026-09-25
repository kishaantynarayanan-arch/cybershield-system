<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeFile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'file_name',
        'file_path',
        'file_type',
        'classification',
        'classification_confidence',
        'is_encrypted',
        'encryption_key',

        'approval_status',

        // ClamAV malware scanning
        'malware_status',
        'malware_scan_result',
        'malware_detection',
        'malware_scanner',
        'malware_scanned_at',

        // AI analysis
        'sensitivity_score',
        'sensitivity_level',
        'ai_description',
        'ai_recommendation',
    ];

    protected $casts = [
        'is_encrypted' => 'boolean',
        'classification_confidence' => 'float',
        'sensitivity_score' => 'float',

        // ClamAV
        'malware_scanned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shares()
    {
        return $this->hasMany(FileShare::class);
    }

    public function accessRequests()
    {
        return $this->hasMany(
            AccessRequest::class,
            'file_id'
        );
    }

    public function securityAlerts()
    {
        return $this->hasMany(
            SecurityAlert::class,
            'file_id'
        );
    }
}