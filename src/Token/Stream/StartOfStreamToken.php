<?php

namespace Wimulkeman\JsonParser\Token\Stream;

use Wimulkeman\JsonParser\Token\AbstractToken;
use Wimulkeman\JsonParser\Token\Literal\FalseLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\NullLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\TrueLiteralToken;
use Wimulkeman\JsonParser\Token\StringToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginObjectToken;

class StartOfStreamToken extends AbstractToken
{
    protected string $lexeme = '';

    public static function expectedNextTokens(): array
    {
        return [
            TrueLiteralToken::class,
            FalseLiteralToken::class,
            NullLiteralToken::class,
            StringToken::class,
            BeginObjectToken::class,
            BeginArrayToken::class,
            EndOfStreamToken::class,
        ];
    }

    public static function allowedContainers(): array
    {
        return [];
    }

    public static function acceptsAllTokens(): bool
    {
        return false;
    }
}
