<?php

namespace Wimulkeman\JsonParser\Matcher;

use Wimulkeman\JsonParser\Token\Literal\FalseLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\NullLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\TrueLiteralToken;

class LiteralMatcher extends AbstractMatcher
{
    protected function getTokens(): array
    {
        return [
            new TrueLiteralToken(),
            new FalseLiteralToken(),
            new NullLiteralToken(),
        ];
    }
}
