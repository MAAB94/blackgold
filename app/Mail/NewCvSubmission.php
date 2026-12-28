<?php

namespace App\Mail;

use App\Models\CvSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

/** Sent to the office inbox for every CV submitted through the website, with the CV attached. */
class NewCvSubmission extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public CvSubmission $submission) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->submission->email, $this->submission->full_name)],
            subject: 'New CV: '.$this->submission->full_name.' ('.$this->submission->trade.')',
        );
    }

    public function content(): Content
    {
        $s = $this->submission;

        return new Content(view: 'emails.submission', with: [
            'heading' => 'New CV submitted',
            'intro' => 'A candidate has submitted a CV through the website. Their CV is attached. Reply to this email to contact them directly.',
            'rows' => [
                'Full name' => $s->full_name,
                'Email' => $s->email,
                'Phone / WhatsApp' => $s->phone,
                'Trade / position' => $s->trade,
                'Years of experience' => $s->experience_years,
                'Preferred country' => $s->preferred_country,
                'Current country / availability' => $s->availability,
                'Applied for job' => $s->jobOpening?->title,
                'Consent to process data' => $s->consent ? 'Yes' : 'No',
                'Consent to share CV with employers' => $s->consent_share ? 'Yes' : 'No',
                'Consent recorded' => $s->consent_at?->format('d M Y, H:i').' UTC from '.$s->consent_ip.' (policy '.$s->consent_version.')',
                'Reference' => 'CV #'.$s->id,
            ],
        ]);
    }

    public function attachments(): array
    {
        $ext = pathinfo($this->submission->cv_path, PATHINFO_EXTENSION);

        return [
            Attachment::fromStorageDisk('local', $this->submission->cv_path)
                ->as('CV - '.Str::slug($this->submission->full_name).'.'.$ext),
        ];
    }
}
