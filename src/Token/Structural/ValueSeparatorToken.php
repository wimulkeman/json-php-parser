<?php

namespace Wimulkeman\JsonParser\Token\Structural;

use Wimulkeman\JsonParser\Token\StringToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginObjectToken;
use Wimulkeman\JsonParser\Token\StructuralScannableToken;

class ValueSeparatorToken extends StructuralScannableToken
{
    protected string $lexeme = ',';

    public static function expectedNextTokens(): array
    {
        return [
            StringToken::class,
            BeginObjectToken::class,
            BeginArrayToken::class,
        ];
    }

    public static function allowedContainers(): array
    {
        return [
            BeginObjectToken::class,
            BeginArrayToken::class,
        ];
    }
}
