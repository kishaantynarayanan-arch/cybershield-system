<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AccessRequest extends Model
{
    protected $fillable = [
        'employee_id',
        'file_id',
        'reason',
        'status',
        'reviewed_by',
        'requested_at',
        'reviewed_at',
        'remarks'
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function file()
    {
        return $this->belongsTo(EmployeeFile::class, 'file_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}