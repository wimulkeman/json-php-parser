<?php

namespace Tests\Token\Structural\Bracket;

use Tests\Token\AbstractScanTokenTestCase;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginObjectToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndObjectToken;
use Wimulkeman\JsonParser\Token\Structural\BracketToken;

class EndObjectTokenTest extends AbstractScanTokenTestCase
{
    public function initToken(): BracketToken
    {
        return new EndObjectToken();
    }

    public function testItIsOpeningToken(): void
    {
        $this->assertFalse($this->initToken()->isOpening());
        $this->assertTrue($this->initToken()->isClosing());
    }

    public function testItKnowsItsClosingCounterPart(): void
    {
        $this->assertSame(BeginObjectToken::class, $this->initToken()->counterPart());
        $this->assertSame('{', $this->initToken()->getCounterPartLexeme());
    }

    public function getTestString(): string
    {
        return "}";
    }
}
