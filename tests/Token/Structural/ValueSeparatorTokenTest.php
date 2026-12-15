<?php

namespace Tests\Token\Structural;

use Tests\Token\AbstractScanTokenTestCase;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Token\Structural\ValueSeparatorToken;

class ValueSeparatorTokenTest extends AbstractScanTokenTestCase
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
