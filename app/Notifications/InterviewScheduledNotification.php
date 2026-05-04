<?php

namespace App\Notifications;

use App\Models\Application;
use App\Models\InterviewSchedule;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class InterviewScheduledNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Application $application,
        public InterviewSchedule $schedule
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Interview Scheduled — ' . $this->application->posting->title)
            ->greeting('Dear ' . $notifiable->applicantProfile->fullName() . ',')
            ->line('Your interview has been scheduled for the position of **' . $this->application->posting->title . '**.')
            ->line('**Date:** ' . $this->schedule->interview_date->format('l, d F Y'))
            ->line('**Time:** ' . $this->schedule->interview_time)
            ->line('**Venue:** ' . $this->schedule->venue)
            ->line('Please come with all original certificates and copies of supporting documents.')
            ->salutation('University of Ghana — Office of the Registrar');
    }
}