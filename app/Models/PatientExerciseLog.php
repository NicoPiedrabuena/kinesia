<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientExerciseLog extends Model
{
    protected $fillable = ['routine_exercise_id', 'scheduled_date', 'status', 'completed_at'];

    protected function casts(): array
    {
        return ['scheduled_date' => 'date', 'completed_at' => 'datetime'];
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(RoutineAssignment::class, 'routine_assignment_id');
    }

    public function routineExercise(): BelongsTo
    {
        return $this->belongsTo(RoutineExercise::class);
    }
}
