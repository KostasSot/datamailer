<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Step2DataMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The data from the form submission.
     * * @var array
     */
    public $data;

    /**
     * Create a new message instance.
     *
     * @param array $data Contains 'string1', 'string2', and 'integerValue'
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Final Step Submission (Integer)',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        // Points to resources/views/emails/step2-data.blade.php
        return new Content(
            view: 'emails.step2-data',
        );
    }
}
