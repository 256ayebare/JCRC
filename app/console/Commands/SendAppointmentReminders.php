<?php

namespace App\Console\Commands;

use App\Jobs\PlaceAppointmentVoiceCallJob;
use App\Models\Appointment;
use App\Notifications\AppointmentStatusNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendAppointmentRemindersCommand extends Command
{
    protected $signature = 'appointments:send-reminders {--dry-run : Preview appointments without sending}';

    protected $description = 'Send pre-visit reminders for upcoming JCRC Lubowa appointments in Africa/Kampala time';

    public function handle(): int
    {
        $tz = 'Africa/Kampala';
        $targetDate = Carbon::now($tz)->addDay()->toDateString();

        $appointments = Appointment::with(['patient', 'service', 'staff'])
            ->whereDate('appointment_date', $targetDate)
            ->whereIn('status', ['pending', 'confirmed', 'rescheduled'])
            ->whereNull('reminder_sent_at')
            ->get();

        if ($appointments->isEmpty()) {
            $this->info("No upcoming appointments found for {$targetDate} ({$tz}).");
            return self::SUCCESS;
        }

        foreach ($appointments as $appointment) {
            if ($this->option('dry-run')) {
                $this->line("[DRY-RUN] Would remind {$appointment->appointment_code} ({$appointment->patient?->name})");
                continue;
            }

            if ($appointment->patient) {
                $appointment->patient->notify(
                    new AppointmentStatusNotification(
                        $appointment,
                        eventType: 'reminder',
                        makeVoiceCall: $appointment->status === 'confirmed'
                    )
                );

                if ($appointment->status === 'confirmed' && !empty($appointment->patient->phone)) {
                    PlaceAppointmentVoiceCallJob::dispatch($appointment->id);
                }
            }

            $appointment->forceFill(['reminder_sent_at' => Carbon::now($tz)])->save();
        }

        $this->info("Processed {$appointments->count()} reminder(s) for {$targetDate}.");
        return self::SUCCESS;
    }
}