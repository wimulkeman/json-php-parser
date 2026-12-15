<?php

namespace Wimulkeman\JsonParser\Exception\Parser;

use Wimulkeman\JsonParser\Exception\JsonParserException;
use Wimulkeman\JsonParser\Token\AbstractToken;

class InvalidGrammarSequence extends JsonParserException
{
    public function __construct(AbstractToken $currentToken, AbstractToken $previousToken)
    {
        parent::__construct(
            $this->createErrorMessage($currentToken, $previousToken)
        );
    }

    private function createErrorMessage(AbstractToken $currentToken, AbstractToken $previousToken): string
    {
        $previousLexeme = $previousToken->getLexeme();
        if (strlen($previousLexeme) === 0) {
            $previousLexeme = ' ';
        }

        $currentLexeme = $currentToken->getLexeme();

        $error = sprintf("Unexpected token found at position %s.\n", $currentToken->getStartOffset());
        $error .= sprintf("The expected tokens are [%s]\n", implode(', ', $previousToken::expectedNextTokens()));
        $error .= sprintf("The error occurred on the following sequence:\n%s%s\n", $previousLexeme, $currentLexeme);
        $error .= sprintf('%s/\\', str_repeat(' ', strlen($previousLexeme) - 1));

        return $error;
    }
}
