<?php

namespace Tests\Token\Structural;

use Tests\Token\AbstractScanTokenTestCase;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Token\Structural\NameSeparatorToken;

class NameSeparatorTokenTest extends AbstractScanTokenTestCase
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
