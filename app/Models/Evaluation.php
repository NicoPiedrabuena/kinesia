<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['evaluation_date', 'reason', 'diagnosis', 'objective', 'observations'];

    protected function casts(): array
    {
        return ['evaluation_date' => 'date'];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function measurements(): HasMany
    {
        return $this->hasMany(EvaluationMeasurement::class);
    }

    public function scopeForProfessional(Builder $query, Professional $professional): Builder
    {
        return $query->whereHas('patient', fn ($query) => $query->forProfessional($professional));
    }
}
