<?php

namespace Wimulkeman\JsonParser\Interfaces\Token;

interface StreamPositionInterface
{
    public function getStartOffset(): int;

    public function getEndOffset(): int;
}
