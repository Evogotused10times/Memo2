<?php

namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Application;

class ApplicationStatusToApplicant extends Mailable {
    use Queueable, SerializesModels;
    public $application;
    public function __construct(Application $application){ $this->application = $application; }
    public function build(){
        return $this->subject("MemoraBeth: Application Update - {$this->application->status}")
                    ->view('emails.applicant.status');
    }
}
