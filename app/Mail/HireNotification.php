<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HireNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $hireData;

     public function __construct($hireData)
    {
        $this->hireData = $hireData;
    }

    public function build()
    {
        return $this->subject('New Hire Form Submission')
                    ->view('emails.hireForm');
    } 

    
}
