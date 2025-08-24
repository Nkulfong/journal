<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Edition;

class NewEditionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $editionTitle;
    public $editionUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(Edition $edition)
    {
        $this->editionTitle = $edition->title;
        $this->editionUrl = route('editions.show', $edition->slug);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Une nouvelle édition est disponible !')
                    // Utiliser markdown() au lieu de view() pour les composants
                    ->markdown('emails.new-edition')
                    ->with([
                        'editionTitle' => $this->editionTitle,
                        'editionUrl' => $this->editionUrl,
                    ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Edition Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            // Utiliser 'markdown:' au lieu de 'view:' pour les composants
            markdown: 'emails.new-edition',
            with: [
                'editionTitle' => $this->editionTitle,
                'editionUrl' => $this->editionUrl,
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
        return [];
    }
}
