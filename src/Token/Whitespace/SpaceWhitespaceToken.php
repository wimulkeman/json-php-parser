<?php

namespace Wimulkeman\JsonParser\Token\Whitespace;

use Wimulkeman\JsonParser\Token\WhitespaceScannableToken;

class SpaceWhitespaceToken extends WhitespaceScannableToken
{
    protected string $lexeme = ' ';

    public static function acceptsAllTokens(): bool
    {
        return true;
    }

    public static function expectedNextTokens(): array
    {
        return [];
    }

    public static function allowedContainers(): array
    {
        return [];
    }
}
