<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RigInquiry extends Model
{
    protected $fillable = [
        'type', 'rig_ref', 'company_name', 'contact_person', 'email', 'whatsapp',
        'country', 'location', 'rig_type', 'hp_rating', 'depth_rating', 'rig_status',
        'mobilization_date', 'spud_window', 'contract_duration', 'services', 'spec_path',
        'message', 'consent', 'consent_at', 'consent_ip', 'consent_version',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
            'mobilization_date' => 'date',
            'consent' => 'boolean',
            'consent_at' => 'datetime',
        ];
    }

    public function isOwner(): bool
    {
        return $this->type === 'owner';
    }
}
