<?php

namespace Modules\NotificationNew\Channels;

use Illuminate\Support\Facades\Log;
use Modules\NotificationNew\Contract\NotificationChannel;

class EmailChannel implements NotificationChannel
{
    public function send(array $recipients, string $message, array $meta = []): void
    {
        Log::info('Sending email notification', [
            'recipients' => $recipients,
            'message'    => $message,
        ]);
    }
}
