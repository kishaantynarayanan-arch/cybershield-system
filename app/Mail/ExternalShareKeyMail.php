<?php

namespace App\Mail;

use App\Models\EmployeeFile;
use App\Models\ExternalFileShare;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExternalShareKeyMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $sender;
    public EmployeeFile $file;
    public ExternalFileShare $externalShare;
    public string $shareKey;
    public string $unlockUrl;

    public function __construct(
        User $sender,
        EmployeeFile $file,
        ExternalFileShare $externalShare,
        string $shareKey,
        string $unlockUrl
    ) {
        $this->sender = $sender;
        $this->file = $file;
        $this->externalShare = $externalShare;
        $this->shareKey = $shareKey;
        $this->unlockUrl = $unlockUrl;
    }

    public function build()
    {
        return $this
            ->subject('CyberShield External Share Key')
            ->markdown('emails.external-share-key');
    }
}