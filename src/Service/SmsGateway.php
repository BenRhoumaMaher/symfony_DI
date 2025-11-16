<?php

namespace App\Service;

interface SmsGateway
{
    public function send(string $to, string $message): void;
}
