<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ContactFormMail extends Mailable
{
    public function __construct(
        public string $fullName,
        public string $email,
        public ?string $companyName,
        public string $messageBody,
    ) {
    }

    public function build()
    {
        return $this
            ->subject("New Contact Us message from {$this->fullName}")
            ->replyTo($this->email, $this->fullName)
            ->view('emails.contact');
    }
}
