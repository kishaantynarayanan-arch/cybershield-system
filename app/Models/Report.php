<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\SecurityAlert;

class Report extends Model
{
    protected $fillable = [
        'employee_id',
        'security_alert_id',
        'sensitivity_score',
        'sensitivity_level',
        'remarks',
        'result',
        'action_taken',
        'status',
        'reviewed_by',
        'reviewed_at'
    ];

    // Employee involved in the report
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id')->withTrashed();
    }

    // Related security alert
    public function securityAlert()
    {
        return $this->belongsTo(SecurityAlert::class);
    }

    // Administrator who reviewed the report
    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by')->withTrashed();
    }
}