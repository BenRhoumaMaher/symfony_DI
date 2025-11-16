<?php

namespace App\Service;

use App\Service\NotifierInterface;

class SmsNotifier implements NotifierInterface
{
    private SmsGateway $gateway;
    private ?SimpleLogger $logger = null;

    public function __construct(SmsGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function setLogger(SimpleLogger $logger)
    {
        $this->logger = $logger;
    }

    public function sendSms(string $phone, string $message)
    {
        if ($this->logger) {
            $this->logger->log("Sending SMS to $phone");
        }
        $this->gateway->send($phone, $message);
    }

    public function send(string $to, string $message): void
    {
        $this->sendSms($to, $message);
    }

    public function supports(string $type): bool
    {
        return $type === 'sms';
    }
}
