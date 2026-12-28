<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentStatusNotification extends Notification implements ShouldQueue
{
    
    use Queueable;

    public function __construct(
        public Appointment $appointment,
        public string $eventType, // 'booked', 'confirmed', 'rescheduled', 'cancelled'
        public bool $makeVoiceCall = false
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['mail'];

        // Add SMS channel when phone number is present and event is booking/confirmation
        if (!empty($notifiable->phone) && in_array($this->eventType, ['booked', 'confirmed', 'rescheduled'], true)) {
            $channels[] = 'sms'; // custom channel class wired in AppServiceProvider
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $code = $this->appointment->appointment_code ?? ('APT-' . $this->appointment->id);
        $date = \Carbon\Carbon::parse($this->appointment->appointment_date)->format('d M Y');
        $time = $this->appointment->start_time
            ? \Carbon\Carbon::parse($this->appointment->start_time)->format('H:i')
            : 'Scheduled Session';

        $subject = match ($this->eventType) {
            'booked'      => "Booking Received ($code) — JCRC Lubowa",
            'confirmed'   => "Appointment Confirmed ($code) — JCRC Lubowa",
            'rescheduled' => "Appointment Rescheduled ($code) — JCRC Lubowa",
            'cancelled'   => "Appointment Cancelled ($code) — JCRC Lubowa",
            default       => "Appointment Update ($code) — JCRC Lubowa",
        };

        return (new MailMessage)
            ->subject($subject)
            ->greeting("Hello {$notifiable->name},")
            ->line("Appointment Code: **{$code}**")
            ->line("Status: **" . strtoupper($this->appointment->status) . "**")
            ->line("Date & Time: **{$date}** at **{$time}**")
            ->line('Location: JCRC Lubowa, Lubowa Hill, Kampala.')
            ->action('View My Bookings', route('patient.dashboard'));
    }

    public function toSmsMessage(object $notifiable): string
    {
        $code = $this->appointment->appointment_code ?? ('APT-' . $this->appointment->id);
        $date = \Carbon\Carbon::parse($this->appointment->appointment_date)->format('d M Y');

        return "JCRC Lubowa: Your appointment ({$code}) on {$date} is {$this->appointment->status}.";
    }
}