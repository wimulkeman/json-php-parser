<?php

namespace Wimulkeman\JsonParser\Token\Whitespace;

use Wimulkeman\JsonParser\Token\WhitespaceScannableToken;

class LinebreakWhitespaceToken extends WhitespaceScannableToken
{
    protected string $lexeme = "\n";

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
