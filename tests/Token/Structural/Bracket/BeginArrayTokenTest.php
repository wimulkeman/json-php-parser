<?php

namespace Tests\Token\Structural\Bracket;

use Tests\Token\AbstractScanTokenTestCase;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndArrayToken;
use Wimulkeman\JsonParser\Token\Structural\BracketToken;

class BeginArrayTokenTest extends AbstractScanTokenTestCase
{
    public function initToken(): BracketToken
    {
        return new BeginArrayToken();
    }

    public function testItIsOpeningToken(): void
    {
        $this->assertTrue($this->initToken()->isOpening());
        $this->assertFalse($this->initToken()->isClosing());
    }

    public function testItKnowsItsClosingCounterPart(): void
    {
        $this->assertSame(EndArrayToken::class, $this->initToken()->counterPart());
        $this->assertSame(']', $this->initToken()->getCounterPartLexeme());
    }

    public function getTestString(): string
    {
        return "[";
    }
}
