<?php

namespace Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Wimulkeman\JsonParser\Exception\Parser\InvalidGrammarSequence;
use Wimulkeman\JsonParser\Exception\Parser\MissingClosingBracket;
use Wimulkeman\JsonParser\Exception\Parser\MissingOpeningBracket;
use Wimulkeman\JsonParser\Interfaces\Token\GrammarRule;
use Wimulkeman\JsonParser\Parser;
use Wimulkeman\JsonParser\Token\AbstractToken;
use Wimulkeman\JsonParser\Token\Literal\FalseLiteralToken;
use Wimulkeman\JsonParser\Token\Literal\TrueLiteralToken;
use Wimulkeman\JsonParser\Token\Stream\EndOfStreamToken;
use Wimulkeman\JsonParser\Token\Stream\StartOfStreamToken;
use Wimulkeman\JsonParser\Token\StringToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\BeginObjectToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndObjectToken;
use Wimulkeman\JsonParser\Token\Structural\NameSeparatorToken;
use Wimulkeman\JsonParser\Token\Whitespace\SpaceWhitespaceToken;
use Wimulkeman\JsonParser\Tokenizer;

class ParserTest extends TestCase
{
    use StreamTrait;

    private Parser $parser;

    public function setUp(): void
    {
        $this->parser = new Parser(new Tokenizer());
    }

    #[DataProvider('provideTokenSequences')]
    public function testItValidatesGrammarForSequences(GrammarRule $currentToken, GrammarRule $previousToken, bool $outcome): void
    {
        $this->assertSame($outcome, $this->parser->checkGrammarSequence($currentToken, $previousToken));
    }

    public function testItThrowsAnExceptionOnParsingInvalidGrammarSequences(): void
    {
        $this->expectException(InvalidGrammarSequence::class);

        $stream = $this->createStream('{false}');

        $this->parser->parse($stream);
    }

    public function testItIgnoresWhitespaceTokensWhileParsingForWhitespaceTokensAcceptEverything(): void
    {
        $parser = new Parser(
            new Tokenizer(
                [
                    Tokenizer::STRIP_WHITESPACES => false,
                ]
            )
        );

        $this->expectException(InvalidGrammarSequence::class);

        $stream = $this->createStream('{ false }');

        $parser->parse($stream);
    }

    public function testItDetectsMissingOpeningBracketWhenClosingAnObject(): void
    {
        $this->expectException(MissingOpeningBracket::class);

        $stream = $this->createStream('"bar"}');

        $this->parser->parse($stream);
    }

    public function testItDetectsMismatchedBracketWhenClosingAnArrayWithAnObjectBracket(): void
    {
        $this->expectException(MissingOpeningBracket::class);

        $stream = $this->createStream('["bar"}');

        $this->parser->parse($stream);
    }

    public function testItParsesObjectOpeningAndClosingAsValid(): void
    {
        $stream = $this->createStream('{"test":"foo"}');

        $this->expectNotToPerformAssertions();
        $this->parser->parse($stream);
    }

    public function testItParsesNestedContainers(): void
    {
        $stream = $this->createStream('[{"test":"foo"}]');

        $this->expectNotToPerformAssertions();
        $this->parser->parse($stream);
    }

    public function testItThrowsAnExceptionWhenTheContainerIsNotClosed(): void
    {
        $this->expectException(MissingClosingBracket::class);
        $this->expectExceptionMessage('The stream is missing the closing bracket "]"');

        $stream = $this->createStream('["bar"');

        $this->parser->parse($stream);
    }

    public function testItThrowsAnExceptionWhenTheNameSeparatorIsUsedOutsideOfAContainer(): void
    {
        $this->expectException(MissingOpeningBracket::class);

        $stream = $this->createStream('"foo":"bar"');

        $this->parser->parse($stream);
    }

    public function testItThrowsAnExceptionWhenTheValueSeparatorIsUsedOutsideOfAContainer(): void
    {
        $this->expectException(MissingOpeningBracket::class);

        $stream = $this->createStream('"foo","bar"');

        $this->parser->parse($stream);
    }

    public function testItThrowsAnExceptionWhenTheNameSeparatorIsUsedInAnArray(): void
    {
        $this->expectException(MissingOpeningBracket::class);

        $stream = $this->createStream('["foo":"bar"]');

        $this->parser->parse($stream);
    }

    public function testItThrowsAnExceptionWhenTheValueSeparatorIsUsedOutsideOfAnyContainer(): void
    {
        $this->expectException(MissingOpeningBracket::class);

        $stream = $this->createStream('"foo","bar"');

        $this->parser->parse($stream);
    }

    /**
     * @return array<string, array<int, AbstractToken|bool>>
     */
    public static function provideTokenSequences(): array
    {
        return [
            '"String" is permitted after "Stream: Start"' => [
                new StringToken(),
                new StartOfStreamToken(),
                true,
            ],
            '"Literal: True" is "not" permitted after "Literal: False"' => [
                new TrueLiteralToken(),
                new FalseLiteralToken(),
                false,
            ],
            '"Stream: End" is permitted after "Stream: Start"' => [
                new EndOfStreamToken(),
                new StartOfStreamToken(),
                true,
            ],
            '"All tokens" are permitted after "Whitespace: Space"' => [
                new NameSeparatorToken(),
                new SpaceWhitespaceToken(),
                true,
            ],
            '"All tokens" are permitted before "Whitespace: Space"' => [
                new SpaceWhitespaceToken(),
                new NameSeparatorToken(),
                true,
            ],
            '"Literal: False" is "not" permitted after "Structural: Begin Object"' => [
                new FalseLiteralToken(),
                new BeginObjectToken(),
                false,
            ],
            '"Literal: False" is permitted after "Whitespace: Space"' => [
                new FalseLiteralToken(),
                new SpaceWhitespaceToken(),
                true,
            ],
            '"Structural: Begin Object" is permitted after "Stream: Start"' => [
                new BeginObjectToken(),
                new StartOfStreamToken(),
                true,
            ],
            '"Structural: End Object" is permitted after "String"' => [
                new EndObjectToken(),
                new StringToken(),
                true,
            ],
            '"Structural: End Array" is permitted after "String"' => [
                new EndArrayToken(),
                new StringToken(),
                true,
            ],
        ];
    }
}
