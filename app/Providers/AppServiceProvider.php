<?php

namespace App\Providers;

use App\Notifications\Channels\SmsChannel;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Notification::resolved(function (ChannelManager $service) {
            $service->extend('sms', fn ($app) => $app->make(SmsChannel::class));
        });
    }
}