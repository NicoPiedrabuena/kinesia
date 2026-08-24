<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'category', 'body_area', 'description', 'instructions', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(ExerciseMedia::class);
    }

    public function routineEntries(): HasMany
    {
        return $this->hasMany(RoutineExercise::class);
    }

    public function scopeAvailableTo(Builder $query, Professional $professional): Builder
    {
        return $query->where(fn (Builder $query) => $query
            ->whereNull('professional_id')->orWhere('professional_id', $professional->id));
    }
}
