<?php

namespace App\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Queueable;

class ContactMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $contact;

    // ✅ Receive contact data
    public function __construct($contact)
    {
        $this->contact = $contact;
    }

    // ✅ Build email
    public function build()
    {
        return $this->subject('New Contact Message')
                    ->view('emails.contact');
    }
}