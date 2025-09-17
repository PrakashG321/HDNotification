<?php

namespace Modules\NotificationNew\Services;

use Modules\NotificationNew\Contract\NotificationChannel;

class ChannelResolver
{
    public function resolve(string $name): ?NotificationChannel
    {
        $channels = config('notification_channels');
        $key = strtolower($name);
        if (!array_key_exists($key, $channels)) {
            return null;
        }
        return resolve($channels[$key]);
    }
}
