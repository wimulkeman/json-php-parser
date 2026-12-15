<?php

namespace Tests\Matcher;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Tests\StreamTrait;
use Wimulkeman\JsonParser\Matcher\StringMatcher;
use Wimulkeman\JsonParser\Token\StringToken;

class StringMatcherTest extends TestCase
{
    use StreamTrait;

    public function testItScansStrings(): void
    {
        $stringStream = $this->createStream('"test"');
        $invalidStream = $this->createStream('invalid-value');

        $matcher = new StringMatcher();
        $this->assertInstanceOf(StringToken::class, $matcher->scan($stringStream));
        $this->assertNull($matcher->scan($invalidStream));
    }
}
