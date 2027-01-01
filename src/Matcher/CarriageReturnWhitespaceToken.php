<?php

namespace Wimulkeman\JsonParser\Matcher;

use Wimulkeman\JsonParser\Token\Whitespace\LinebreakWhitespaceToken;

/** @internal */
final class CarriageReturnWhitespaceToken extends LinebreakWhitespaceToken
{
    protected string $lexeme = "\r";
}
