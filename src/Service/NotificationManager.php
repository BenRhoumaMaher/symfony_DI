<?php

namespace App\Service;

class NotificationManager
{
    private iterable $notifiers;

    public function __construct(iterable $notifiers)
    {
        $this->notifiers = $notifiers;
    }

    public function sendNotification(string $type, string $to, string $message)
    {
        foreach ($this->notifiers as $notifier) {
            if ($notifier->supports($type)) {
                $notifier->send($to, $message);
                return;
            }
        }
        echo "Error: No notifier found for type '$type'.<br>";
    }
}
