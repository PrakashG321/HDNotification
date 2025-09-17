<?php

use Modules\NotificationNew\Channels\EmailChannel;
use Modules\NotificationNew\Channels\SlackChannel;
use Modules\NotificationNew\Channels\SMSChannel;

return [
    'email' => EmailChannel::class,
    'sms' => SMSChannel::class,
    'slack' => SlackChannel::class
];
