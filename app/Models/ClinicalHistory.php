<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicalHistory extends Model
{
    use HasFactory;

    protected $fillable = ['entry_date', 'title', 'notes'];

    protected function casts(): array
    {
        return ['entry_date' => 'date'];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function scopeForProfessional(Builder $query, Professional $professional): Builder
    {
        return $query->whereHas('patient', fn ($query) => $query->forProfessional($professional));
    }
}
