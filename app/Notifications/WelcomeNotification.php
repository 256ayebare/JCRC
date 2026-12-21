<?php

namespace App\Notifications;

use App\Support\Facility;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Sent by email when a patient creates an account. */
class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        $this->afterCommit();
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $facility = app(Facility::class);

        $mail = (new MailMessage)
            ->subject('Welcome to '.$facility->shortName().' online appointments')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Your account at the '.$facility->name().' has been created. You can now book, reschedule and cancel your clinic appointments online.')
            ->line('Your sign-in email is '.$notifiable->email.'.')
            ->action('Book an appointment', route('patient.book'))
            ->line('If you did not create this account, please contact the clinic.')
            ->salutation('Regards, '.$facility->name());

        if ($phone = $facility->get('facility_phone')) {
            $mail->line('For questions, call '.$phone.'.');
        }

        return $mail;
    }
}
