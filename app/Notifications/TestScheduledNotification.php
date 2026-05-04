<?php

namespace App\Notifications;

use App\Models\Application;
use App\Models\TestSchedule;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TestScheduledNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Application $application,
        public TestSchedule $schedule
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Test Scheduled — ' . $this->application->posting->title)
            ->greeting('Dear ' . $notifiable->applicantProfile->fullName() . ',')
            ->line('Your aptitude test has been scheduled.')
            ->line('**Date:** ' . $this->schedule->test_date->format('l, d F Y'))
            ->line('**Time:** ' . $this->schedule->test_time)
            ->line('**Venue/Platform:** ' . ($this->schedule->venue ?? $this->schedule->platform ?? 'TBA'))
            ->salutation('University of Ghana — Office of the Registrar');
    }
}