<?php

namespace App\Service;

class SimpleLogger
{
    public function log(string $message): void
    {
        echo "LOGGER: $message <br>";
    }
}
