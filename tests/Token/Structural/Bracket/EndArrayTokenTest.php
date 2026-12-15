<?php

namespace Tests\Token\Structural\Bracket;

use Tests\Token\AbstractScanTokenTest;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndArrayToken;
use Wimulkeman\JsonParser\Token\Structural\BracketToken;

class EndArrayTokenTest extends AbstractScanTokenTest
{
    public function initToken(): BracketToken
    {
        return new EndArrayToken();
    }

    public function testItIsOpeningToken(): void
    {
        $this->assertFalse($this->initToken()->isOpening());
        $this->assertTrue($this->initToken()->isClosing());
    }

    public function testItKnowsItsClosingCounterPart(): void
    {
        $this->assertSame(BeginArrayToken::class, $this->initToken()->counterPart());
    }

    public function getTestString(): string
    {
        return "]";
    }
}
