<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmployeeAccountCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $employee;
    public $password;

    /**
     * Create a new message instance.
     */
    public function __construct(User $employee, $password)
    {
        $this->employee = $employee;
        $this->password = $password;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this
            ->subject('CyberShield Employee Account Created')
            ->view('emails.employee-account-created')
            ->with([
                'employee' => $this->employee,
                'password' => $this->password,
                'plainPassword' => $this->password,
            ]);
    }
}