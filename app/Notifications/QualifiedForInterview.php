<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class QualifiedForInterview extends Notification
{
    use Queueable;

    public function __construct(public Application $application) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Interview Invitation — ' . $this->application->posting->title)
            ->greeting('Dear ' . $notifiable->applicantProfile->fullName() . ',')
            ->line('Congratulations! You have passed the aptitude test and have been invited for an interview for the position of **' . $this->application->posting->title . '**.')
            ->line('You will be notified of the interview date and time shortly.')
            ->salutation('University of Ghana — Office of the Registrar');
    }
}