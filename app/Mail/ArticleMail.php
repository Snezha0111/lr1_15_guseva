<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Article;
use Illuminate\Mail\Mailables\Address;

class ArticleMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $article;
    /**
     * Create a new message instance.
     */
    public function __construct(Article $article)
    {
        // $this->to('gsnezhik87@mail.ru');
        $this->article=$article;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(env('MAIL_USERNAME', 'gsnezhik87@mail.ru')),
            subject: 'Article Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

        return new Content(
            view: 'mail.article',
            with: [
                'article' => $this->article,
            ],
        );


    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
