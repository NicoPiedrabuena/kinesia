<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'first_name', 'last_name', 'birth_date', 'occupation', 'physical_activity',
        'sedentary_hours', 'sleep_hours', 'food_quality', 'injury_history',
        'medications', 'notes',
    ];

    protected $appends = ['age', 'full_name'];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'sedentary_hours' => 'decimal:1', 'sleep_hours' => 'decimal:1'];
    }

    protected function age(): Attribute
    {
        return Attribute::get(fn () => $this->birth_date?->age);
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => trim($this->first_name.' '.$this->last_name));
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForProfessional(Builder $query, Professional $professional): Builder
    {
        return $query->whereBelongsTo($professional);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function clinicalHistories(): HasMany
    {
        return $this->hasMany(ClinicalHistory::class);
    }

    public function histories(): HasMany
    {
        return $this->clinicalHistories();
    }

    public function routineAssignments(): HasMany
    {
        return $this->hasMany(RoutineAssignment::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
