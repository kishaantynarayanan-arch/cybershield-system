<?php

namespace App\Mail;

use App\Models\EmployeeFile;
use App\Models\FileShare;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FileAccessOneTimeKeyMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $employee;
    public EmployeeFile $file;
    public FileShare $share;
    public string $oneTimeKey;

    public function __construct(
        User $employee,
        EmployeeFile $file,
        FileShare $share,
        string $oneTimeKey
    ) {
        $this->employee = $employee;
        $this->file = $file;
        $this->share = $share;
        $this->oneTimeKey = $oneTimeKey;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'CyberShield - One-Time Decryption Key'
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.file-access-one-time-key',
            with: [
                'employee' => $this->employee,
                'file' => $this->file,
                'share' => $this->share,
                'oneTimeKey' => $this->oneTimeKey,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}