<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $name;
    public string $code;

    public function __construct(string $name, string $code)
    {
        $this->name = $name;
        $this->code = $code;
    }

    public function build(): self
    {
        return $this->subject('Codigo de recuperacion de contrasena - TAM')
            ->view('emails.password-reset-code')
            ->with([
                'name' => $this->name,
                'code' => $this->code,
            ])
            ->from(config('mail.from.address'), config('mail.from.name'));
    }
}
