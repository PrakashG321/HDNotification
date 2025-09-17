<?php

namespace Modules\NotificationNew\Contract;

interface NotificationChannel
{
    public function send(array $recipients, string $message, array $meta = []): void;
}
