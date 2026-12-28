<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManpowerRequest extends Model
{
    protected $fillable = [
        'company_name', 'contact_person', 'email', 'phone', 'country',
        'industry', 'service_scope', 'positions', 'headcount', 'start_date', 'message',
        'consent', 'consent_at', 'consent_ip', 'consent_version',
    ];

    protected function casts(): array
    {
        return ['service_scope' => 'array', 'start_date' => 'date', 'consent' => 'boolean', 'consent_at' => 'datetime'];
    }
}
