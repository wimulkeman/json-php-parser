<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Wimulkeman\JsonParser\Token\Literal\FalseLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\NullLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\TrueLiteralToken;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Token\Stream\EndOfStreamToken;
use Wimulkeman\JsonParser\Token\StringToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginObjectToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndObjectToken;
use Wimulkeman\JsonParser\Token\Structural\NameSeparatorToken;
use Wimulkeman\JsonParser\Token\Structural\ValueSeparatorToken;
use Wimulkeman\JsonParser\Token\Whitespace\LinebreakWhitespaceToken;
use Wimulkeman\JsonParser\Token\Whitespace\SpaceWhitespaceToken;
use Wimulkeman\JsonParser\Tokenizer;

class TokenizerTest extends TestCase
{
    use StreamTrait;

    public function testItScansAndReturnsTheDifferentLanguageConstructsInSequenceOfEncountered(): void
    {
        $text = 'truetruefalsenull';

        $stream = $this->createStream($text);

        $tokenizer = new Tokenizer();

        $tokens = $tokenizer->scan($stream);

        $expectedTokens = [
            TrueLiteralToken::class,
            TrueLiteralToken::class,
            FalseLiteralToken::class,
            NullLiteralToken::class,
            EndOfStreamToken::class,
        ];

        $this->assertSame($expectedTokens, array_map(
            static fn (ScannableToken $token): string => $token::class,
            iterator_to_array($tokens, false)
        ));
    }

    public function testScanWithWhitespacesReturnedThroughSettingOptions(): void
    {
        $text = "false\nnull";

        $stream = $this->createStream($text);

        $tokenizer = new Tokenizer();
        $tokenizer->setOption(Tokenizer::STRIP_WHITESPACES, false);

        $tokens = $tokenizer->scan($stream);

        $expectedTokens = [
            FalseLiteralToken::class,
            LinebreakWhitespaceToken::class,
            NullLiteralToken::class,
            EndOfStreamToken::class,
        ];

        $this->assertSame($expectedTokens, array_map(
            static fn (ScannableToken $token): string => $token::class,
            iterator_to_array($tokens, false)
        ));
    }

    public function testScanWithStringAndLiteralTokens(): void
    {
        $text = 'false"test"null"15 \\" wheels""foo": "value"';

        $stream = $this->createStream($text);

        $tokenizer = new Tokenizer();
        $tokenizer->setOption(Tokenizer::STRIP_WHITESPACES, false);

        $tokens = $tokenizer->scan($stream);

        $expectedTokens = [
            FalseLiteralToken::class,
            StringToken::class,
            NullLiteralToken::class,
            StringToken::class,
            StringToken::class,
            NameSeparatorToken::class,
            SpaceWhitespaceToken::class,
            StringToken::class,
            EndOfStreamToken::class,
        ];

        $this->assertSame($expectedTokens, array_map(
            static fn (ScannableToken $token): string => $token::class,
            iterator_to_array($tokens, false)
        ));
    }

    public function testScanStructuralTokens(): void
    {
        $text = ',[]{}';

        $stream = $this->createStream($text);

        $tokenizer = new Tokenizer();

        $tokens = $tokenizer->scan($stream);

        $expectedTokens = [
            ValueSeparatorToken::class,
            BeginArrayToken::class,
            EndArrayToken::class,
            BeginObjectToken::class,
            EndObjectToken::class,
            EndOfStreamToken::class,
        ];

        $this->assertSame($expectedTokens, array_map(
            static fn (ScannableToken $token): string => $token::class,
            iterator_to_array($tokens, false)
        ));
    }
}
