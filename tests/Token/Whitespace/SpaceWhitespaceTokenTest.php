<?php

namespace Tests\Token\Whitespace;

use Tests\Token\AbstractScanTokenTestCase;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Token\Whitespace\SpaceWhitespaceToken;

class SpaceWhitespaceTokenTest extends AbstractScanTokenTestCase
{
    public function initToken(): ScannableToken
    {
        return new SpaceWhitespaceToken();
    }

    public function getTestString(): string
    {
        return " ";
    }
}
