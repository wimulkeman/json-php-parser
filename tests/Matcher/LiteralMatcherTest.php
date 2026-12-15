<?php

namespace Tests\Matcher;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Tests\StreamTrait;
use Wimulkeman\JsonParser\Matcher\LiteralMatcher;
use Wimulkeman\JsonParser\Token\Literal\FalseLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\NullLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\TrueLiteralToken;

class LiteralMatcherTest extends TestCase
{
    use StreamTrait;

    public function testItScansTheDifferentTypesOfLanguageLiterals(): void
    {
        $falseStream = $this->createStream('false');
        $trueStream = $this->createStream('true');
        $nullStream = $this->createStream('null');
        $invalidStream = $this->createStream('invalid-value');

        $matcher = new LiteralMatcher();
        $this->assertInstanceOf(FalseLiteralToken::class, $matcher->scan($falseStream));
        $this->assertInstanceOf(TrueLiteralToken::class, $matcher->scan($trueStream));
        $this->assertInstanceOf(NullLiteralToken::class, $matcher->scan($nullStream));
        $this->assertNull($matcher->scan($invalidStream));
    }
}
