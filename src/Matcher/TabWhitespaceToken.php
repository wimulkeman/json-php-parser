<?php

namespace Wimulkeman\JsonParser\Matcher;

use Wimulkeman\JsonParser\Token\Whitespace\SpaceWhitespaceToken;

/** @internal */
final class TabWhitespaceToken extends SpaceWhitespaceToken
{
    protected string $lexeme = "\t";
}
