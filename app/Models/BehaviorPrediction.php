<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BehaviorPrediction extends Model
{
    protected $fillable = [
        'user_id',
        'file_id',
        'prediction',
        'risk_level',
        'risk_score',
        'confidence',
        'class_probabilities',
        'top_behavior_signals',
        'model_version',
        'features',
        'predicted_at',
    ];

    protected $casts = [
        'risk_score' => 'float',
        'confidence' => 'float',
        'class_probabilities' => 'array',
        'top_behavior_signals' => 'array',
        'features' => 'array',
        'predicted_at' => 'datetime',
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