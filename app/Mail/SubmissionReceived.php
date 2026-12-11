<?php

namespace App\Mail;

use App\Models\Submission;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Firmaya giden bildirim: tüm form alanları + panel bağlantısı. Her zaman Türkçe. */
class SubmissionReceived extends Mailable
{
    public function __construct(public Submission $submission) {}

    public function envelope(): Envelope
    {
        $types = ['quote' => 'Fason teklif talebi', 'dealer' => 'Bayilik başvurusu', 'distributor' => 'Distribütörlük başvurusu', 'contact' => 'İletişim mesajı'];

        return new Envelope(
            replyTo: [new Address($this->submission->email, $this->submission->name)],
            subject: ($types[$this->submission->type] ?? 'Yeni başvuru').': '.($this->submission->company ?: $this->submission->name),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.submission-received');
    }
}
