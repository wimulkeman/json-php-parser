<?php

namespace Tests\Token\Structural\Bracket;

use Tests\Token\AbstractScanTokenTestCase;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginObjectToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndObjectToken;
use Wimulkeman\JsonParser\Token\Structural\BracketToken;

class BeginObjectTokenTest extends AbstractScanTokenTestCase
{
    public function initToken(): BracketToken
    {
        return new BeginObjectToken();
    }

    public function testItIsOpeningToken(): void
    {
        $this->assertTrue($this->initToken()->isOpening());
        $this->assertFalse($this->initToken()->isClosing());
    }

    public function testItKnowsItsClosingCounterPart(): void
    {
        $this->assertSame(EndObjectToken::class, $this->initToken()->counterPart());
        $this->assertSame('}', $this->initToken()->getCounterPartLexeme());
    }

    public function getTestString(): string
    {
        return "{";
    }
}
