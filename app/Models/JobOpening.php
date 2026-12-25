<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class JobOpening extends Model
{
    protected $fillable = [
        'title', 'trade', 'country', 'industry', 'vacancies',
        'salary_range', 'closing_date', 'summary', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'closing_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /** Active jobs whose closing date has not passed. */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('closing_date')->orWhereDate('closing_date', '>=', now()));
    }
}
