<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AppointmentMade extends Notification
{
    use Queueable;

    public function __construct(
        public Appointment $appointment,
        public string $plainPin
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $posting = $this->appointment->application->posting;

        return (new MailMessage)
            ->subject('Appointment Offer — ' . $posting->title)
            ->greeting('Dear ' . $notifiable->applicantProfile->fullName() . ',')
            ->line('Congratulations! You have been offered the position of **' . $posting->title . '** at the University of Ghana.')
            ->line('**Staff ID:** ' . $this->appointment->generated_staff_id)
            ->line('**Temporary PIN:** ' . $this->plainPin)
            ->line('Please log in to the portal to accept your appointment and complete your onboarding.')
            ->action('Log in to Portal', url('/login'))
            ->line('Your PIN must be changed after your first login.')
            ->salutation('University of Ghana — Office of the Registrar');
    }
}