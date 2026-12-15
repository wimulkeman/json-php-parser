<?php

namespace Wimulkeman\JsonParser\Token\Structural\Bracket;

use Wimulkeman\JsonParser\Token\Literal\FalseLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\NullLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\TrueLiteralToken;
use Wimulkeman\JsonParser\Token\StringToken;
use Wimulkeman\JsonParser\Token\Structural\BracketToken;

class BeginArrayToken extends BracketToken
{
    protected string $lexeme = '[';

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
        return EndArrayToken::class;
    }

    public static function expectedNextTokens(): array
    {
        return [
            StringToken::class,
            FalseLiteralToken::class,
            NullLiteralToken::class,
            TrueLiteralToken::class,
            BeginObjectToken::class,
            __CLASS__,
            static::counterPart(),
        ];
    }

    public static function allowedContainers(): array
    {
        return [];
    }
}
