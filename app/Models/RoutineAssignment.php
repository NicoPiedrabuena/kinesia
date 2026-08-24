<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoutineAssignment extends Model
{
    protected $fillable = ['patient_id', 'start_date', 'end_date', 'status'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function routine(): BelongsTo
    {
        return $this->belongsTo(Routine::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PatientExerciseLog::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(PatientFeedback::class);
    }
}
