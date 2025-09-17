<?php

namespace Modules\NotificationNew\Services;

class TemplateEngine
{
    public function render(string $template, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $template = str_replace("{{{$key}}}", $value, $template);
        }
        return $template;
    }
}
