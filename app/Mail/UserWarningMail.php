<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserWarningMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $advertencia;
    public $strikesCount;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $advertencia, $strikesCount)
    {
        $this->user = $user;
        $this->advertencia = $advertencia;
        $this->strikesCount = $strikesCount;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Aviso Importante sobre tu cuenta en Chambitas',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.user_warning',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
