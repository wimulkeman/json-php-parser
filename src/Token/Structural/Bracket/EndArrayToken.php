<?php

namespace Wimulkeman\JsonParser\Token\Structural\Bracket;

use Wimulkeman\JsonParser\Token\Stream\EndOfStreamToken;
use Wimulkeman\JsonParser\Token\Structural\BracketToken;
use Wimulkeman\JsonParser\Token\Structural\ValueSeparatorToken;

class EndArrayToken extends BracketToken
{
    protected string $lexeme = ']';

    public function isOpening(): bool
    {
        return false;
    }

    public function isClosing(): bool
    {
        return true;
    }

    public static function counterPart(): string
    {
        return BeginArrayToken::class;
    }

    public static function expectedNextTokens(): array
    {
        return [
            EndOfStreamToken::class,
            ValueSeparatorToken::class,
        ];
    }

    public static function allowedContainers(): array
    {
        return [static::counterPart()];
    }
}
