<?php

namespace App\Service;

interface NotifierInterface
{
    public function send(string $to, string $message): void;
    public function supports(string $type): bool;
}
