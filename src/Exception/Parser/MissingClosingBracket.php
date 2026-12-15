<?php

namespace Wimulkeman\JsonParser\Exception\Parser;

use Wimulkeman\JsonParser\Exception\JsonParserException;
use Wimulkeman\JsonParser\Token\AbstractToken;
use Wimulkeman\JsonParser\Token\Structural\BracketToken;

class MissingClosingBracket extends JsonParserException
{
    public function __construct(AbstractToken $currentToken, AbstractToken $previousToken, BracketToken $openContainer)
    {
        parent::__construct(
            $this->createErrorMessage($currentToken, $previousToken, $openContainer)
        );
    }

    private function createErrorMessage(AbstractToken $currentToken, AbstractToken $previousToken, BracketToken $openContainer): string
    {
        $previousLexeme = $previousToken->getLexeme();
        if (strlen($previousLexeme) === 0) {
            $previousLexeme = ' ';
        }

        $currentLexeme = $currentToken->getLexeme();

        $error = sprintf("Unexpected end of stream at position %s.\n", $currentToken->getStartOffset());
        $error .= sprintf("The stream is missing the closing bracket \"%s\"\n", $openContainer->getCounterPartLexeme());
        $error .= sprintf("The error occurred on the following sequence:\n%s%s\n", $previousLexeme, $currentLexeme);
        $error .= sprintf('%s/\\', str_repeat(' ', strlen($previousLexeme) - 1));

        return $error;
    }
}
