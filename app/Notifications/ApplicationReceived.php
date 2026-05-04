<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ApplicationReceived extends Notification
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
            ->subject('Application Received — ' . $this->application->posting->title)
            ->greeting('Dear ' . $notifiable->applicantProfile->fullName() . ',')
            ->line('We have received your application for the position of **' . $this->application->posting->title . '** in the ' . $this->application->posting->department . '.')
            ->line('Your application is under review. You will be notified of the next steps.')
            ->line('Application Reference: #' . $this->application->id)
            ->salutation('University of Ghana — Office of the Registrar');
    }
}