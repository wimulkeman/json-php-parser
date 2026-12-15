<?php

namespace Tests\Token;

use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Token\Structural\NameSeparatorToken;

class NameSeparatorTokenTest extends AbstractScanTokenTest
{
    public function initToken(): ScannableToken
    {
        return new NameSeparatorToken();
    }

    public function getTestString(): string
    {
        return ':';
    }
}
