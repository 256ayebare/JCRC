<?php

namespace App\Jobs;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PlaceAppointmentVoiceCallJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public function __construct(public int $appointmentId) {}

    public function handle(): void
    {
        $appointment = Appointment::with('patient')->find($this->appointmentId);
        $rawPhone = $appointment?->patient?->phone;

        if (!$appointment || !$rawPhone) {
            return;
        }

        $phone = $this->formatUgPhone($rawPhone);

        // Example: replace with your chosen Voice API credentials in config/services.php
        $apiKey = config('services.africastalking.key');
        $username = config('services.africastalking.username');
        $callerId = config('services.africastalking.voice_from');

        if (!$apiKey || !$username || !$callerId) {
            Log::info("Simulated voice call to {$phone} for appointment #{$appointment->id}");
            return;
        }

        Http::asForm()
            ->withHeaders([
                'apiKey' => $apiKey,
                'Accept' => 'application/json',
            ])
            ->post('https://voice.africastalking.com/call', [
                'username' => $username,
                'to'       => $phone,
                'from'     => $callerId,
            ]);
    }

    private function formatUgPhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            return '+256' . substr($digits, 1);
        }
        return str_starts_with($digits, '+') ? $digits : '+' . $digits;
    }
}