<?php

namespace Modules\NotificationNew\Services;

use Modules\NotificationNew\Entities\NotificationTemplate;

class NotificationManager
{
    public function __construct(
        private TemplateEngine $engine,
        private ChannelResolver $resolver,
    ) {}

    public function notify(string $templateKey, array $data, array $recipients, array $meta = []): void
    {
        $template = NotificationTemplate::where('key', $templateKey)->firstOrFail();

        $message = $this->engine->render($template->content, $data);

        $channelsToSend = $meta['channels'] ?? $template->channels ?? [];
        foreach ($channelsToSend as $channelName) {
            $channel = $this->resolver->resolve($channelName);
            if (!$channel) {
                continue;
            }
            //it can be queued for later
            $channel->send($recipients, $message, $meta);
        }
    }
}
