<?php

namespace App\Mail;

use App\Models\AdoptionRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdoptionRequestSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public AdoptionRequest $adoption;

    public function __construct(AdoptionRequest $adoption)
    {
        $this->adoption = $adoption;
    }

    public function build()
    {
        return $this
            ->subject('PAWS Adoption Request Received')
            ->view('emails.adoption-request-submitted');
    }
}