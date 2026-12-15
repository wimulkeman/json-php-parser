<?php

namespace Tests\Token\Stream;

use Tests\Token\AbstractScanTokenTestCase;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Token\Stream\EndOfStreamToken;

class EndOfStreamTokenTest extends AbstractScanTokenTestCase
{
    public function initToken(): ScannableToken
    {
        return new EndOfStreamToken();
    }

    public function getTestString(): string
    {
        return '';
    }
}
