<?php

namespace Wimulkeman\JsonParser\Matcher;

use Wimulkeman\JsonParser\Interfaces\Token\Scannable;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Traits\StreamResourceTrait;

abstract class AbstractMatcher implements Scannable
{
    use StreamResourceTrait;

    /**
     * @return array<ScannableToken>
     */
    abstract protected function getTokens(): array;

    final public function scan($stream): ?ScannableToken
    {
        $startPosition = $this->getCurrentStreamPosition($stream);

        foreach ($this->getTokens() as $matcher) {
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
