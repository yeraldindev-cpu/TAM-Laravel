<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $code;

    public function __construct($name, $code)
    {
        $this->name = $name;
        $this->code = $code;
    }

    public function build()
    {
        return $this->subject('Verifica tu cuenta - TAM')
                    ->view('emails.verify')
                    ->with(['name' => $this->name, 'code' => $this->code])
                    ->from(config('mail.from.address'), config('mail.from.name'));
    }
}
