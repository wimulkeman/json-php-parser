<?php

namespace Wimulkeman\JsonParser;

use Wimulkeman\JsonParser\Interfaces\Token\Scannable;
use Wimulkeman\JsonParser\Matcher\AbstractMatcher;
use Wimulkeman\JsonParser\Matcher\LiteralMatcher;
use Wimulkeman\JsonParser\Matcher\StringMatcher;
use Wimulkeman\JsonParser\Matcher\StructuralMatcher;
use Wimulkeman\JsonParser\Matcher\WhitespaceMatcher;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Traits\StreamResourceTrait;

class TokenMatcher implements Scannable
{
    use StreamResourceTrait;

    /** @var array<int, AbstractMatcher> */
    private array $matchers;

    public function __construct()
    {
        $this->matchers = [
            new LiteralMatcher(),
            new WhitespaceMatcher(),
            new StringMatcher(),
            new StructuralMatcher(),
        ];
    }

    final public function scan($stream): ?ScannableToken
    {
        $startPosition = $this->getCurrentStreamPosition($stream);

        foreach ($this->matchers as $matcher) {
            $token = $matcher->scan($stream);
            if (null === $token) {
                fseek($stream, $startPosition);

                continue;
            }

            return $token;
        }

        fseek($stream, $startPosition);

        return null;
    }
}
