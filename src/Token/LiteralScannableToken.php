<?php

namespace Wimulkeman\JsonParser\Token;

use Wimulkeman\JsonParser\Token\Stream\EndOfStreamToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndObjectToken;
use Wimulkeman\JsonParser\Token\Structural\ValueSeparatorToken;

abstract class LiteralScannableToken extends ScannableToken
{
    public static function expectedNextTokens(): array
    {
        return [
            EndOfStreamToken::class,
            ValueSeparatorToken::class,
            EndObjectToken::class,
            EndArrayToken::class,
        ];
    }

    public static function allowedContainers(): array
    {
        return [];
    }
}
