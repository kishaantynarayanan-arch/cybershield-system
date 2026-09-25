<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


use App\Models\EmployeeFile;
use App\Models\AccessRequest;
use App\Models\AdminSetting;
use App\Models\Report;
use App\Models\SecurityAlert;
use App\Models\UserActivityLog;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'otp',
        'otp_verified',
        'requires_qr',
        'profile_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'otp_verified' => 'boolean',
        'requires_qr' => 'boolean',
        ];
    }

public function files()
{
    return $this->hasMany(EmployeeFile::class);
}

public function securityAlerts()
{
    return $this->hasMany(SecurityAlert::class, 'employee_id');
}

public function activityLogs()
{
    return $this->hasMany(UserActivityLog::class, 'user_id');
}

public function accessRequests()
{
    return $this->hasMany(AccessRequest::class, 'employee_id');
}

    public function adminSetting()
    {
        return $this->hasOne(AdminSetting::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'employee_id');
    }

    public function submittedReports()
    {
        return $this->hasMany(Report::class, 'security_officer_id');
    }

        public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
    
}