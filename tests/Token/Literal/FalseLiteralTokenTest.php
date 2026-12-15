<?php

namespace Tests\Token\Literal;

use Tests\Token\AbstractScanTokenTestCase;
use Wimulkeman\JsonParser\Token\Literal\FalseLiteralToken;
use Wimulkeman\JsonParser\Token\ScannableToken;

class FalseLiteralTokenTest extends AbstractScanTokenTestCase
{
    public function initToken(): ScannableToken
    {
        return new FalseLiteralToken();
    }

    public function getTestString(): string
    {
        return 'false';
    }
}
