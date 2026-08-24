<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoutineExercise extends Model
{
    protected $fillable = ['exercise_id', 'position', 'sets', 'repetitions', 'weight', 'duration_seconds', 'rest_seconds', 'instructions'];

    protected function casts(): array
    {
        return ['weight' => 'decimal:2'];
    }

    public function day(): BelongsTo
    {
        return $this->belongsTo(RoutineDay::class, 'routine_day_id');
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}
