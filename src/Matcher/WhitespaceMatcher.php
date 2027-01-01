<?php

namespace Wimulkeman\JsonParser\Matcher;

use Wimulkeman\JsonParser\Token\Stream\EndOfStreamToken;
use Wimulkeman\JsonParser\Token\Whitespace\LinebreakWhitespaceToken;
use Wimulkeman\JsonParser\Token\Whitespace\SpaceWhitespaceToken;

class WhitespaceMatcher extends AbstractMatcher
{
    protected function getTokens(): array
    {
        return [
            new LinebreakWhitespaceToken(),
            new EndOfStreamToken(),
            new SpaceWhitespaceToken(),
            new CarriageReturnWhitespaceToken(),
            new TabWhitespaceToken(),
        ];
    }
}
