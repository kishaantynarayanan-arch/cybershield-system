<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityAlert extends Model
{
    use HasFactory;

    protected $table = 'security_alerts';

    protected $fillable = [
        'employee_id',
        'file_id',
        'previous_ip',
        'ip_address',
        'device',
        'alert_type',
        'description',
        'sensitivity_level',
        'sensitivity_score',
        'status',
        'investigation_report',
        'investigated_by',
        'investigated_at',
    ];

    protected $casts = [
        'sensitivity_score' => 'float',
        'investigated_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Employee Relationship
    |--------------------------------------------------------------------------
    */
    public function employee()
    {
        return $this->belongsTo(
            User::class,
            'employee_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | File Relationship
    |--------------------------------------------------------------------------
    */

    public function file()
    {
        return $this->belongsTo(
            EmployeeFile::class,
            'file_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Investigator Relationship
    |--------------------------------------------------------------------------
    */

    public function investigator()
    {
        return $this->belongsTo(
            User::class,
            'investigated_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Active Alerts
    |--------------------------------------------------------------------------
    */
    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            'New',
            'Investigated',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | High Risk Alerts
    |--------------------------------------------------------------------------
    */

    public function scopeHighRisk($query)
    {
        return $query->where(
            'sensitivity_level',
            'High'
        );
    }
}