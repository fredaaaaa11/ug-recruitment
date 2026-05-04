<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class QualifiedForTest extends Notification
{
    use Queueable;

    public function __construct(public Application $application) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $schedule = $this->application->posting->testSchedule;

        $mail = (new MailMessage)
            ->subject('Aptitude Test Invitation — ' . $this->application->posting->title)
            ->greeting('Dear ' . $notifiable->applicantProfile->fullName() . ',')
            ->line('Congratulations! You have been shortlisted for the aptitude test for the position of **' . $this->application->posting->title . '**.');

        if ($schedule) {
            $mail->line('**Date:** ' . $schedule->test_date->format('l, d F Y'))
                 ->line('**Time:** ' . $schedule->test_time)
                 ->line('**Venue/Platform:** ' . ($schedule->venue ?? $schedule->platform ?? 'To be advised'));
        }

        return $mail->line('Please ensure you are available at the above date and time.')
                    ->salutation('University of Ghana — Office of the Registrar');
    }
}