<?php

namespace App\Mail;

use App\Models\ManpowerRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Sent to the office inbox for every manpower request made through the website. */
class NewManpowerRequest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ManpowerRequest $request) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->request->email, $this->request->contact_person)],
            subject: 'New manpower request: '.$this->request->company_name.' ('.$this->request->country.')',
        );
    }

    public function content(): Content
    {
        $r = $this->request;

        return new Content(view: 'emails.submission', with: [
            'heading' => 'New manpower request',
            'intro' => 'An employer has requested manpower through the website. Reply to this email to contact them directly.',
            'rows' => [
                'Company' => $r->company_name,
                'Contact person' => $r->contact_person,
                'Work email' => $r->email,
                'Phone / WhatsApp' => $r->phone,
                'Project country' => $r->country,
                'Industry' => $r->industry,
                'Service scope' => $r->service_scope ? implode(', ', $r->service_scope) : null,
                'Positions / trades' => $r->positions,
                'Total headcount' => $r->headcount,
                'Required start date' => $r->start_date?->format('d M Y'),
                'Additional details' => $r->message,
                'Consent recorded' => $r->consent_at?->format('d M Y, H:i').' UTC from '.$r->consent_ip.' (policy '.$r->consent_version.')',
                'Reference' => 'Request #'.$r->id,
            ],
        ]);
    }
}
