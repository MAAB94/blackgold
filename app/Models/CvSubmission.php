<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CvSubmission extends Model
{
    protected $fillable = [
        'job_opening_id', 'full_name', 'email', 'phone', 'trade',
        'experience_years', 'preferred_country', 'availability', 'cv_path', 'consent',
        'consent_share', 'consent_at', 'consent_ip', 'consent_version',
    ];

    protected function casts(): array
    {
        return ['consent' => 'boolean', 'consent_share' => 'boolean', 'consent_at' => 'datetime'];
    }

    public function jobOpening(): BelongsTo
    {
        return $this->belongsTo(JobOpening::class);
    }
}
