<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminRegistrationCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $admin;

    public function __construct(User $admin)
    {
        $this->admin = $admin;
    }

    public function build()
    {
        return $this
            ->subject('CyberShield Administrator Registration Successful')
            ->view('emails.admin-registration-created')
            ->with(['admin' => $this->admin]);
    }
}
