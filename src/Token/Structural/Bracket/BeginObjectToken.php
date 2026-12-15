<?php

namespace Wimulkeman\JsonParser\Token\Structural\Bracket;

use Wimulkeman\JsonParser\Token\StringToken;
use Wimulkeman\JsonParser\Token\Structural\BracketToken;

class BeginObjectToken extends BracketToken
{
    protected string $lexeme = '{';

    public function isOpening(): bool
    {
        return true;
    }

    public function isClosing(): bool
    {
        return false;
    }

    public static function counterPart(): string
    {
        return EndObjectToken::class;
    }

    public static function expectedNextTokens(): array
    {
        return [
            StringToken::class,
            static::counterPart(),
        ];
    }

    public static function allowedContainers(): array
    {
        return [];
    }
}
