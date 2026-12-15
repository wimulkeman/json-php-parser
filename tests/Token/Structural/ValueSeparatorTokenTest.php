<?php

namespace Tests\Token\Structural;

use Tests\Token\AbstractScanTokenTest;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Token\Structural\ValueSeparatorToken;

class ValueSeparatorTokenTest extends AbstractScanTokenTest
{
    public function initToken(): ScannableToken
    {
        return new ValueSeparatorToken();
    }

    public function getTestString(): string
    {
        return ',';
    }
}
