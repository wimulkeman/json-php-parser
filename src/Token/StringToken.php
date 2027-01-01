<?php

namespace Wimulkeman\JsonParser\Token;

use Wimulkeman\JsonParser\Exception\ContentNotAString;
use Wimulkeman\JsonParser\Token\Stream\EndOfStreamToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndArrayToken;
use Wimulkeman\JsonParser\Token\Structural\Bracket\EndObjectToken;
use Wimulkeman\JsonParser\Token\Structural\NameSeparatorToken;
use Wimulkeman\JsonParser\Token\Structural\ValueSeparatorToken;
use Wimulkeman\JsonParser\Traits\StreamResourceTrait;

class StringToken extends ScannableToken
{
    use StreamResourceTrait;

    protected string $lexeme = '';

    private string $wrappingCharacter = '"';
    private string $escapeCharacter = "\\";

    public function scan($stream): ?ScannableToken
    {
        $this->setStartOffset($this->getCurrentStreamPosition($stream));

        $lexemeLength = strlen($this->wrappingCharacter);
        $streamStart = $this->scanStream($stream, $lexemeLength);

        if ($this->wrappingCharacter !== $streamStart) {
            return null;
        }

        $escape = false;
        try {
            while ($character = $this->scanStream($stream, 1)) {
                if (false === $escape && $this->wrappingCharacter === $character) {
                    $this->setEndOffset($this->getCurrentStreamPosition($stream));

                    return $this;
                }

                if ($this->escapeCharacter === $character) {
                    if (false === $escape) {
                        $escape = true;

                        continue;
                    }
                }
                $escape = false;

                $this->lexeme .= $character;
            }
        } catch (ContentNotAString $exception) {
            return null;
        }

        return null;
    }

    public static function expectedNextTokens(): array
    {
        return [
            NameSeparatorToken::class,
            ValueSeparatorToken::class,
            EndOfStreamToken::class,
            EndObjectToken::class,
            EndArrayToken::class,
        ];
    }

    public static function allowedContainers(): array
    {
        return [];
    }
}
