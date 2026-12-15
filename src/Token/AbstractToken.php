<?php

namespace Wimulkeman\JsonParser\Token;

use Wimulkeman\JsonParser\Interfaces\Token\GrammarRule;
use Wimulkeman\JsonParser\Interfaces\Token\StreamPositionInterface;

abstract class AbstractToken implements StreamPositionInterface, GrammarRule
{
    protected string $lexeme;
    protected int $startOffset;
    protected int $endOffset;

    final public function getLexeme(): string
    {
        return $this->lexeme;
    }

    final protected function setStartOffset(int $start): void
    {
        $this->startOffset = $start;
    }

    final public function getStartOffset(): int
    {
        return $this->startOffset;
    }

    final protected function setEndOffset(int $end): void
    {
        $this->endOffset = $end;
    }

    final public function getEndOffset(): int
    {
        return $this->endOffset;
    }

    final public static function requiresContainer(): bool
    {
        return count(static::allowedContainers()) > 0;
    }

    abstract public static function acceptsAllTokens(): bool;

    abstract public static function expectedNextTokens(): array;

    abstract public static function allowedContainers(): array;
}
