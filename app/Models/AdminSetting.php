<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminSetting extends Model
{
    protected $fillable = [

        'user_id',

        'employee_notification',

        'security_alert_notification',

        'approval_notification',

        'auto_logout'

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}