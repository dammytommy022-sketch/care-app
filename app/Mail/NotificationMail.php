<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

   
    public $applicant_name, $job_role;

    public function __construct($applicant_name, $job_role)
    {
        $this->applicant_name = $applicant_name;
        $this->job_role = $job_role;
    }

    public function build()
    {
        return $this->subject('We’ve Received Your Application')
                    ->view('emails.notification')
                    ->with([
                        'applicant_name' => $this->applicant_name,
                        'job_role' => $this->job_role
                    ]);
    }

   
}
