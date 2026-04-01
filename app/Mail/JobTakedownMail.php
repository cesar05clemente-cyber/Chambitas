<?php

namespace App\Mail;

use App\Models\User;
use App\Modules\ServicesAndProposals\Models\SolicitudServicio;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobTakedownMail extends Mailable
{
    use Queueable, SerializesModels;

    public $client;
    public $job;
    public $categoria_infraccion;
    public $motivo_admin;

    /**
     * Create a new message instance.
     */
    public function __construct(User $client, SolicitudServicio $job, string $categoria_infraccion, string $motivo_admin)
    {
        $this->client = $client;
        $this->job = $job;
        $this->categoria_infraccion = $categoria_infraccion;
        $this->motivo_admin = $motivo_admin;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Aviso Importante: Tu publicación ha sido dada de baja',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.job_takedown',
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
