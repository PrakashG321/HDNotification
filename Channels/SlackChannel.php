<?php

namespace Modules\NotificationNew\Channels;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\NotificationNew\Contract\NotificationChannel;

class SlackChannel implements NotificationChannel
{
    public function send(array $recipients, string $message, array $meta = []): void
    {
        Log::info("slack sent");
    }
}
