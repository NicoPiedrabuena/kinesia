<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientFeedback extends Model
{
    protected $table = 'patient_feedback';

    protected $fillable = ['performed_at', 'pain_before', 'pain_after', 'difficulty', 'comment'];

    protected function casts(): array
    {
        return ['performed_at' => 'datetime'];
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(RoutineAssignment::class, 'routine_assignment_id');
    }
}
