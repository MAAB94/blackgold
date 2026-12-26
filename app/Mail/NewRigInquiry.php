<?php

namespace App\Mail;

use App\Models\RigInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

/** Sent to the office inbox for every Rig Hub inquiry: a rig listed by its owner, or a charter request. */
class NewRigInquiry extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public RigInquiry $inquiry) {}

    public function envelope(): Envelope
    {
        $i = $this->inquiry;
        $subject = $i->isOwner()
            ? 'Rig Hub, rig listed: '.$i->rig_type.' '.$i->hp_rating.' ('.$i->country.') from '.$i->company_name
            : 'Rig Hub, charter request: '.$i->rig_type.' ('.$i->country.') from '.$i->company_name;

        return new Envelope(
            replyTo: [new Address($i->email, $i->contact_person)],
            subject: $subject.($i->rig_ref ? ' re '.$i->rig_ref : ''),
        );
    }

    public function content(): Content
    {
        $i = $this->inquiry;

        return new Content(view: 'emails.submission', with: [
            'heading' => $i->isOwner() ? 'New rig listed on the Rig Hub' : 'New rig charter request',
            'intro' => $i->isOwner()
                ? 'A drilling contractor has submitted a rig for the Rig Hub. Verify it before you publish it as an anonymous listing in config/bg-rig-hub.php. Reply to this email to contact them directly.'
                : 'An operator has asked for a rig through the Rig Hub. Reply to this email to contact them directly. Do not pass the rig owner\'s details on until both sides have agreed.',
            'rows' => [
                'Form' => $i->isOwner() ? 'A: Rig owner (list an idle rig)' : 'B: Operator / client (charter a rig)',
                'Rig reference asked about' => $i->rig_ref,
                'Company' => $i->company_name,
                'Contact person' => $i->contact_person,
                'Corporate email' => $i->email,
                'WhatsApp' => $i->whatsapp,
                $i->isOwner() ? 'Country' : 'Target country' => $i->country,
                $i->isOwner() ? 'Current rig location' : 'Oilfield / location' => $i->location,
                'Rig type' => $i->rig_type,
                'HP rating' => $i->hp_rating,
                'Depth rating' => $i->depth_rating,
                'Current status' => $i->rig_status,
                'Earliest mobilization' => $i->mobilization_date?->format('d M Y'),
                'Expected spud / start window' => $i->spud_window,
                'Estimated contract duration' => $i->contract_duration,
                'Additional services needed' => $i->services ? implode(', ', $i->services) : null,
                'Spec sheet' => $i->spec_path ? 'Attached' : null,
                'Notes' => $i->message,
                'Consent recorded' => $i->consent_at?->format('d M Y, H:i').' UTC from '.$i->consent_ip.' (policy '.$i->consent_version.')',
                'Reference' => 'Rig Hub inquiry #'.$i->id,
            ],
        ]);
    }

    public function attachments(): array
    {
        if (! $this->inquiry->spec_path) {
            return [];
        }

        return [
            Attachment::fromStorageDisk('local', $this->inquiry->spec_path)
                ->as('Spec sheet - '.Str::slug($this->inquiry->company_name).'.pdf'),
        ];
    }
}
