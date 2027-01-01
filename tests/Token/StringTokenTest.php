<?php

namespace Tests\Token;

use PHPUnit\Framework\Attributes\DataProvider;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Token\StringToken;

class StringTokenTest extends AbstractScanTokenTestCase
{
    public function initToken(): ScannableToken
    {
        return new StringToken();
    }

    public function getTestString(): string
    {
        return '"foo"';
    }

    #[DataProvider('scannerInput')]
    public function testScanLexemeResult(string $input, ?string $expected): void
    {
        $token = $this->initToken();
        $result = $token->scan($this->createStream($input));

        if (null === $expected) {
            $this->assertNull($result);

            return;
        }

        if (null === $result) {
            $this->fail('The result of the scan should have been a token');
        }

        $this->assertEquals($expected, $result->getLexeme());
    }

    /**
     * @return array<string, array<int, string|null>>
     */
    public static function scannerInput(): array
    {
        return [
            'non-string input' => [
                '{',
                null,
            ],
            'string input with one word' => [
                '"test"',
                'test',
            ],
            'string input with two words' => [
                '"foo bar"',
                'foo bar',
            ],
            'escaping escape symbol' => [
                '"\\\\"',
                '\\',
            ],
            'escaping wrapping symbol' => [
                '"15\\" wheels"',
                '15" wheels',
            ],
            'escaping escape and wrapping symbol' => [
                '"15\\" wheels \\\\ special livery"',
                '15" wheels \\ special livery',
            ],
            'only scanning for the first string' => [
                '"test""foo"',
                'test',
            ],
        ];
    }

    public function testStringEndOffset(): void
    {
        $result = $this->initToken()->scan($this->createStream('"foo"'));
        $this->assertInstanceOf(StringToken::class, $result);
        $this->assertSame('foo', $result->getLexeme());
        $this->assertSame(5, $result->getEndOffset());
    }
}
