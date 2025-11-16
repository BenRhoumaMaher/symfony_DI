<?php

namespace App\Service;

class MessageIDGenerator
{
    private int $id = 0;

    public function getNextId(): int
    {
        $this->id = $this->id + 1;
        return $this->id;
    }
}
