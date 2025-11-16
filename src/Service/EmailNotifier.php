<?php

namespace App\Service;

class EmailNotifier implements NotifierInterface
{
    public function send(string $to, string $message): void
    {
        echo "--- REAL EMAIL ---<br>";
        echo "To: $to <br>";
        echo "Message: $message <br>";
        echo "------------------<br>";
    }

    public function supports(string $type): bool
    {
        return $type === 'email';
    }
}
