<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Routine extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'objective', 'start_date', 'end_date', 'status', 'is_template'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date', 'is_template' => 'boolean'];
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }

    public function days(): HasMany
    {
        return $this->hasMany(RoutineDay::class)->orderBy('position');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(RoutineAssignment::class);
    }

    public function scopeForProfessional(Builder $query, Professional $professional): Builder
    {
        return $query->whereBelongsTo($professional);
    }
}
