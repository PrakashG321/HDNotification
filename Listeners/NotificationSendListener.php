<?php

namespace Modules\NotificationNew\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Modules\NotificationNew\Services\NotificationManager;

class NotificationSendListener implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct(protected NotificationManager $notificationManager) {}

    /**
     * Handle the event.
     */
    public function handle(object $eventData): void
    {
        $this->notificationManager->notify(
            $eventData->templateKey,
            $eventData->data,
            $eventData->recipients,
            $eventData->meta ?? []
        );
    }
}
