<?php

namespace Wimulkeman\JsonParser\Matcher;

use Wimulkeman\JsonParser\Token\StringToken;

class StringMatcher extends AbstractMatcher
{
    protected function getTokens(): array
    {
        return [
            new StringToken(),
        ];
    }
}
