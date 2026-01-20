<?php

namespace App\Mail;

use App\Models\Protocole;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Mail envoyé à tous les membres lors de la création d'une réunion
 */
class MeetingCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Protocole $protocole;

    public function __construct(Protocole $protocole)
    {
        $this->protocole = $protocole;
    }

    public function build()
    {
        return $this->subject('Nouvelle réunion du club')
            ->view('emails.meeting_created')
            ->with(['protocole' => $this->protocole]);
    }
}
