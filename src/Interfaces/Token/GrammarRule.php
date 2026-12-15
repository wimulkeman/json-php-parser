<?php

namespace Wimulkeman\JsonParser\Interfaces\Token;

interface GrammarRule
{
    /**
     * @return array<int, string>
     */
    public static function expectedNextTokens(): array;

    /**
     * @return array<int, string>
     */
    public static function allowedContainers(): array;

    public static function requiresContainer(): bool;

    public static function acceptsAllTokens(): bool;
}
