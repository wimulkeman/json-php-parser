<?php

namespace Wimulkeman\JsonParser\Token\Structural;

use Wimulkeman\JsonParser\Token\StructuralScannableToken;

abstract class BracketToken extends StructuralScannableToken
{
    abstract public function isOpening(): bool;

    abstract public function isClosing(): bool;

    /**
     * @return class-string<BracketToken>
     */
    abstract public static function counterPart(): string;

    final public function getCounterPartLexeme(): string
    {
        $counterPart = static::counterPart();

        return (new $counterPart())->getLexeme();
    }
}
