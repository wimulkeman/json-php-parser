<?php

namespace Wimulkeman\JsonParser\Token\Stream;

use Wimulkeman\JsonParser\Token\ScannableToken;

class EndOfStreamToken extends ScannableToken
{
    protected string $lexeme = '';

    public static function expectedNextTokens(): array
    {
        return [];
    }

    public static function allowedContainers(): array
    {
        return [];
    }
}
