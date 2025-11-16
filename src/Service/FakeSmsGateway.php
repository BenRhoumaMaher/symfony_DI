<?php

namespace App\Service;

class FakeSmsGateway implements SmsGateway
{
    private string $adminPhone;

    public function __construct(string $adminPhone)
    {
        $this->adminPhone = $adminPhone;
    }
    public function send(string $to, string $message): void
    {
        echo "--- FAKE SMS (from $this->adminPhone) ---<br>";
        echo "To: $to <br>";
        echo "Message: $message <br>";
        echo "------------------<br>";
    }
}
