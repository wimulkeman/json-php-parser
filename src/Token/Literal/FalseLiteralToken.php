<?php

namespace Wimulkeman\JsonParser\Token\Literal;

use Wimulkeman\JsonParser\Token\LiteralScannableToken;
use Wimulkeman\JsonParser\Token\Stream\EndOfStreamToken;
use Wimulkeman\JsonParser\Token\Structural\ValueSeparatorToken;

class FalseLiteralToken extends LiteralScannableToken
{
    protected string $lexeme = 'false';
}
