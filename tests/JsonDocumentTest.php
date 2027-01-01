<?php

namespace Tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Wimulkeman\JsonParser\Exception\JsonParserException;
use Wimulkeman\JsonParser\Exception\UntokenizableString;
use Wimulkeman\JsonParser\Parser;
use Wimulkeman\JsonParser\Token\ScannableToken;
use Wimulkeman\JsonParser\Token\StringToken;
use Wimulkeman\JsonParser\Tokenizer;

class JsonDocumentTest extends TestCase
{
    use StreamTrait;

    #[TestWith(['"foo"'])]
    #[TestWith(['""'])]
    #[TestWith(['true'])]
    #[TestWith(['false'])]
    #[TestWith(['null'])]
    #[TestWith(['{}'])]
    #[TestWith(['[]'])]
    #[TestWith(['[true]'])]
    #[TestWith(['["a","b"]'])]
    #[TestWith(['{"a":"b","c":"d"}'])]
    #[TestWith(['{"a":{}}'])]
    #[TestWith(['[{"a":"b"},{"c":"d"}]'])]
    #[TestWith([" {\n \"a\" : \"b\" } \n"])]
    public function testItAcceptsValidDocuments(string $json): void
    {
        $this->assertAccepted($json);
    }

    #[TestWith(['{'])]
    #[TestWith([']'])]
    #[TestWith(['[}'])]
    #[TestWith(['["a",]'])]
    #[TestWith(['{"a":"b",}'])]
    #[TestWith(['{"a":}'])]
    #[TestWith(['{true:"a"}'])]
    #[TestWith(['{"a":"b",true}'])]
    #[TestWith(['["a" "b"]'])]
    #[TestWith(['{} {}'])]
    #[TestWith(['"abc'])]
    #[TestWith(['tru'])]
    public function testItRejectsInvalidDocuments(string $json): void
    {
        $this->assertRejected($json);
    }

    #[Group('issue-1')]
    #[TestWith(['"0"'])]
    #[TestWith(['"10"'])]
    #[TestWith(['{"id":"a0"}'])]
    #[TestWith(['{"a0":"b"}'])]
    public function testItAcceptsStringsContainingZero(string $json): void
    {
        $this->assertAccepted($json);
    }

    #[Group('issue-2')]
    #[TestWith(['{"a":true}'])]
    #[TestWith(['{"a":false}'])]
    #[TestWith(['{"a":null}'])]
    #[TestWith(['[true,false]'])]
    #[TestWith(['["a",null]'])]
    public function testItAcceptsLiteralsAfterSeparators(string $json): void
    {
        $this->assertAccepted($json);
    }

    #[Group('issue-3')]
    #[TestWith(['[[]]'])]
    #[TestWith(['{"a":[]}'])]
    #[TestWith(['["a",["b"]]'])]
    public function testItAcceptsAnArrayAsLastItemInAContainer(string $json): void
    {
        $this->assertAccepted($json);
    }

    #[Group('issue-4')]
    #[TestWith(['{"a"}'])]
    #[TestWith(['{"a","b"}'])]
    #[TestWith(['{"a":"b":"c"}'])]
    #[TestWith(['{"a":"b","c"}'])]
    #[TestWith(['{"a":"b",{}}'])]
    public function testItRejectsMalformedObjects(string $json): void
    {
        $this->assertRejected($json);
    }

    #[Group('issue-5')]
    #[TestWith(["{\r\n}"])]
    #[TestWith(["\t{}"])]
    #[TestWith(["[\r\n\t\"a\"\r\n]"])]
    public function testItAcceptsTabsAndCarriageReturnsAsWhitespace(string $json): void
    {
        $this->assertAccepted($json);
    }

    #[Group('issue-6')]
    #[TestWith(['"a\\bb"', "a\x08b"])]
    #[TestWith(['"a\\fb"', "a\fb"])]
    #[TestWith(['"a\\nb"', "a\nb"])]
    #[TestWith(['"a\\rb"', "a\rb"])]
    #[TestWith(['"a\\tb"', "a\tb"])]
    #[TestWith(['"' . '\\' . 'u2764"', "\xE2\x9D\xA4"])]
    #[TestWith(['"' . '\\' . 'uD83E' . '\\' . 'uDD23"', "\xF0\x9F\xA4\xA3"])]
    public function testItDecodesStringEscapes(string $json, string $expected): void
    {
        $this->assertSame($expected, $this->scanString($json)->getLexeme());
    }

    #[Group('issue-6')]
    #[TestWith(['"\\x"'])]
    #[TestWith(['"' . '\\' . 'u12"'])]
    #[TestWith(['"' . '\\' . 'u12G4"'])]
    #[TestWith(["\"a\nb\""])]
    #[TestWith(["\"a\tb\""])]
    #[TestWith(["\"a\x00b\""])]
    #[TestWith(["\"a\x1Fb\""])]
    public function testItRejectsInvalidEscapesAndControlCharacters(string $json): void
    {
        $this->assertRejected($json);
    }

    #[Group('issue-7')]
    public function testItAcceptsAValidDocumentAfterAFailedParse(): void
    {
        $parser = $this->createParserWithFailedParse();

        $this->expectNotToPerformAssertions();
        $parser->parse($this->createStream('"x"'));
    }

    #[Group('issue-7')]
    public function testItRejectsAnInvalidDocumentAfterAFailedParse(): void
    {
        $parser = $this->createParserWithFailedParse();

        $this->expectException(RuntimeException::class);
        $parser->parse($this->createStream('"bar"}'));
    }

    #[Group('issue-8')]
    #[TestWith([''])]
    #[TestWith(['  '])]
    #[TestWith(["\n"])]
    #[TestWith(["\t"])]
    #[TestWith(["\r"])]
    #[TestWith([" \t\r\n"])]
    public function testItRejectsEmptyInput(string $json): void
    {
        $this->assertRejected($json);
    }

    #[Group('issue-9')]
    #[TestWith(["\"\xFF\""])]
    #[TestWith(["\"\xC0\x80\""])]
    #[TestWith(["\"\xE2\x82\""])]
    public function testItRejectsInvalidUtf8(string $json): void
    {
        $this->assertRejected($json);
    }

    #[Group('issue-10')]
    #[TestWith(['"bar"}', "sequence:\nbar}"])]
    #[TestWith(['["bar"', "sequence:\nbar"])]
    public function testItShowsThePrecedingTokenInBracketErrors(string $json, string $expected): void
    {
        $this->expectException(JsonParserException::class);
        $this->expectExceptionMessage($expected);

        $this->parse($json);
    }

    #[Group('issue-11')]
    public function testItSetsTheEndOffsetOfAString(): void
    {
        $this->assertSame(5, $this->scanString('"foo"')->getEndOffset());
    }

    #[Group('issue-12')]
    public function testItReportsThePositionOfAnUnknownCharacter(): void
    {
        $this->expectException(UntokenizableString::class);
        $this->expectExceptionMessage('position 5');

        $this->parse('["a",?]');
    }

    #[Group('issue-12')]
    public function testItThrowsAJsonParserExceptionForAnUnterminatedString(): void
    {
        $this->expectException(JsonParserException::class);

        $this->parse('"abc');
    }

    private function assertAccepted(string $json): void
    {
        $this->expectNotToPerformAssertions();

        $this->parse($json);
    }

    private function assertRejected(string $json): void
    {
        $this->expectException(RuntimeException::class);

        $this->parse($json);
    }

    private function parse(string $json): void
    {
        (new Parser(new Tokenizer()))->parse($this->createStream($json));
    }

    private function scanString(string $json): ScannableToken
    {
        $token = (new StringToken())->scan($this->createStream($json));
        if (null === $token) {
            $this->fail('The result of the scan should have been a token');
        }

        return $token;
    }

    private function createParserWithFailedParse(): Parser
    {
        $parser = new Parser(new Tokenizer());

        try {
            $parser->parse($this->createStream('{false}'));
        } catch (JsonParserException) {
            return $parser;
        }

        $this->fail('The first document should have been rejected');
    }
}
