<?php

namespace Wimulkeman\JsonParser\Matcher;

use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginObjectToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndObjectToken;
use Wimulkeman\JsonParser\Token\Structural\NameSeparatorToken;
use Wimulkeman\JsonParser\Token\Structural\ValueSeparatorToken;

class StructuralMatcher extends AbstractMatcher
{
    protected function getTokens(): array
    {
        return [
            new NameSeparatorToken(),
            new ValueSeparatorToken(),
            new BeginArrayToken(),
            new EndArrayToken(),
            new BeginObjectToken(),
            new EndObjectToken(),
        ];
    }
}
