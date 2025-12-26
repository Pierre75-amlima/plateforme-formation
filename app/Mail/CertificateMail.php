<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Certificat;

class CertificateMail extends Mailable
{
    use Queueable, SerializesModels;

    public $certificat;

    /**
     * Create a new message instance.
     */
    public function __construct(Certificat $certificat)
    {
        $this->certificat = $certificat;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Félicitations ! Votre certificat de réussite',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.certificate',
            with: [
                'certificat' => $this->certificat,
                'user' => $this->certificat->user,
                'cour' => $this->certificat->cour,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];

        // Attacher le PDF du certificat si disponible
        if ($this->certificat->download_url) {
            $filePath = storage_path('app/public' . $this->certificat->download_url);
            if (file_exists($filePath)) {
                $attachments[] = \Illuminate\Mail\Mailables\Attachment::fromPath($filePath)
                    ->as($this->certificat->certificate_number . '.pdf')
                    ->withMime('application/pdf');
            }
        }

        return $attachments;
    }
}
