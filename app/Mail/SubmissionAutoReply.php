<?php

namespace App\Mail;

use App\Models\Submission;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Ziyaretçiye, formu doldurduğu dilde giden otomatik yanıt. */
class SubmissionAutoReply extends Mailable
{
    public function __construct(public Submission $submission)
    {
        $this->locale($submission->locale);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Talebinizi aldık').' · '.config('app.name'));
    }

    public function content(): Content
    {
        return new Content(view: 'mail.submission-auto-reply');
    }
}
