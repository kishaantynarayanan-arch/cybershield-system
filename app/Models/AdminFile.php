<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminFile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'admin_id',
        'file_name',
        'file_path',
        'file_type',
        'classification',
        'is_encrypted',
        'sensitivity_score',
        'sensitivity_level',
        'ai_description',
        'ai_recommendation',
        'classification_confidence',
    ];

    protected $casts = [
        'is_encrypted' =>
            'boolean',

        'sensitivity_score' =>
            'float',

        'classification_confidence' =>
            'float',
    ];

    /*
    |--------------------------------------------------------------------------
    | ADMIN RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function admin()
    {
        return $this->belongsTo(
            User::class,
            'admin_id'
        );
    }
}