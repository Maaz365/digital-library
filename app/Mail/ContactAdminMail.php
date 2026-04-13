<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ContactAdminMail extends Mailable
{
    public $user;
    public $messageText;

    public function __construct($user, $messageText)
    {
        $this->user = $user;
        $this->messageText = $messageText;
    }

    public function build()
    {
        return $this->subject('New Message from Inactive User')
            ->replyTo($this->user->email, $this->user->name) // ✅ THIS LINE
            ->view('emails.contact_admin');
    }
}
