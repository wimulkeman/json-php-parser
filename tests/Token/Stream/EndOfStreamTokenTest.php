<?php

namespace Tests\Token\Whitespace;

use Tests\Token\AbstractScanTokenTest;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Token\Stream\EndOfStreamToken;

class EndOfStreamTokenTest extends AbstractScanTokenTest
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
