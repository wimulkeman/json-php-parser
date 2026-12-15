<?php

namespace Tests\Token\Structural\Bracket;

use Tests\Token\AbstractScanTokenTestCase;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndArrayToken;
use Wimulkeman\JsonParser\Token\Structural\BracketToken;

class EndArrayTokenTest extends AbstractScanTokenTestCase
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
        $this->assertSame('[', $this->initToken()->getCounterPartLexeme());
    }

    public function getTestString(): string
    {
        return "]";
    }
}
