<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nombre;
    public $password;

    /**
     * Create a new message instance.
     */
    public function __construct($nombre, $password)
    {
        $this->nombre = $nombre;
        $this->password = $password;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Contraseña de Acceso')
                    ->view('emails.PasswordMail');
    }
}
