<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrganisationRegisteredMail extends Mailable
{
    use Queueable, SerializesModels;

    public $organisation;
    public $companyCode;

    public function __construct($organisation, $companyCode)
    {
        $this->organisation = $organisation;
        $this->companyCode = $companyCode;
    }

    public function build()
    {
        return $this->subject('Organisation Registration Successful - EchoAttend')
                    ->view('emails.organisation_registered');
    }
}
