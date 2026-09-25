<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrLoginChallenge extends Model
{
    protected $fillable = [
        'user_id',
        'token',
        'status',
        'expires_at',
        'approved_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Employee
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Check Whether QR Is Still Valid
    |--------------------------------------------------------------------------
    */

    public function isValid()
    {
        return $this->status === 'pending'
            && $this->expires_at->isFuture();
    }
}