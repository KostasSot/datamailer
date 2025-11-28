<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Step1DataMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     *
     * @param array $data Contains string1 and string2
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'Multi-Step Form: Step 1 Submission (Strings)',
        );
    }

    public function content()
    {
        // This will look for resources/views/emails/step1-data.blade.php
        return new Content(
            view: 'emails.step1-data',
        );
    }
}
