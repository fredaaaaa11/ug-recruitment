<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ApplicationUnsuccessful extends Notification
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
            ->subject('Application Outcome — ' . $this->application->posting->title)
            ->greeting('Dear ' . $notifiable->applicantProfile->fullName() . ',')
            ->line('Thank you for applying for the position of **' . $this->application->posting->title . '** at the University of Ghana.')
            ->line('After careful consideration, we regret to inform you that your application was not successful at this stage.')
            ->line('We encourage you to apply for future opportunities.')
            ->salutation('University of Ghana — Office of the Registrar');
    }
}