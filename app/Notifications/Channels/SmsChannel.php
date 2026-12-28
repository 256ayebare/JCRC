<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        if (!method_exists($notification, 'toSmsMessage') || empty($notifiable->phone)) {
            return;
        }

        $message = $notification->toSmsMessage($notifiable);
        $phone = $this->formatUgPhone($notifiable->phone);

        $username = config('services.africastalking.username');
        $apiKey = config('services.africastalking.api_key');
        $from = config('services.africastalking.from');

        if (!$username || !$apiKey) {
            Log::info("Simulated SMS to {$phone}: {$message}");
            return;
        }

        $payload = [
            'username' => $username,
            'to'       => $phone,
            'message'  => $message,
        ];

        if (!empty($from)) {
            $payload['from'] = $from;
        }

        $response = Http::asForm()
            ->withHeaders([
                'apiKey' => $apiKey,
                'Accept' => 'application/json',
            ])
            ->post('https://api.sandbox.africastalking.com/version1/messaging', $payload);

        if ($response->failed()) {
            Log::error('SMS gateway request failed', [
                'phone'  => $phone,
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
        }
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