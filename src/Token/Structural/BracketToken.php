<?php

namespace Wimulkeman\JsonParser\Token\Structural;

use Wimulkeman\JsonParser\Token\StructuralScannableToken;

abstract class BracketToken extends StructuralScannableToken
{
    abstract public function isOpening(): bool;

    abstract public function isClosing(): bool;

    abstract public static function counterPart(): string;
}
