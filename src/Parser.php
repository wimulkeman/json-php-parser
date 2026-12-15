<?php

namespace Wimulkeman\JsonParser;

use LogicException;
use Wimulkeman\JsonParser\Exception\JsonParserException;
use Wimulkeman\JsonParser\Exception\Parser\InvalidGrammarSequence;
use Wimulkeman\JsonParser\Exception\Parser\MissingClosingBracket;
use Wimulkeman\JsonParser\Exception\Parser\MissingOpeningBracket;
use Wimulkeman\JsonParser\Interfaces\Token\GrammarRule;
use Wimulkeman\JsonParser\Token\AbstractToken;
use Wimulkeman\JsonParser\Token\Stream\StartOfStreamToken;
use Wimulkeman\JsonParser\Token\Structural\BracketToken;
use Wimulkeman\JsonParser\Token\WhitespaceScannableToken;

class Parser
{
    private Tokenizer $tokenizer;
    /** @var array<int, BracketToken> */
    private array $openContainers = [];

    public function __construct(Tokenizer $tokenizer)
    {
        $this->tokenizer = $tokenizer;
    }

    /**
     * @param resource $stream
     * @return void
     */
    public function parse($stream): void
    {
        $tokens = $this->tokenizer->scan($stream);

        $previousToken = new StartOfStreamToken();
        foreach ($tokens as $currentToken) {
            if (false === $this->checkGrammarSequence($currentToken, $previousToken)) {
                throw new InvalidGrammarSequence($currentToken, $previousToken);
            }

            if (!$currentToken instanceof WhitespaceScannableToken) {
                $previousToken = $currentToken;
            }

            if (false === $this->checkContainer($currentToken)) {
                throw new MissingOpeningBracket($currentToken, $previousToken);
            }

            if ($currentToken instanceof BracketToken) {
                $this->handleBracketToken($currentToken, $previousToken);
            }
        }

        if (isset($currentToken) && count($this->openContainers) > 0) {
            throw new MissingClosingBracket($currentToken, $previousToken, array_pop($this->openContainers));
        }
    }

    /**
     * @throws JsonParserException
     */
    public function checkGrammarSequence(GrammarRule $currentToken, GrammarRule $previousToken): bool
    {
        if ($currentToken instanceof WhitespaceScannableToken
            || $previousToken instanceof WhitespaceScannableToken
        ) {
            return true;
        }

        return in_array(get_class($currentToken), $previousToken::expectedNextTokens(), true);
    }

    private function checkContainer(AbstractToken $currentToken): bool
    {
        if (false === $currentToken::requiresContainer()) {
            return true;
        }

        $currentContainer = end($this->openContainers);
        if ($currentContainer === false) {
            return false;
        }

        $currentContainerClass = get_class($currentContainer);
        if (!in_array($currentContainerClass, $currentToken::allowedContainers(), true)) {
            return false;
        }

        return true;
    }

    private function handleBracketToken(BracketToken $currentToken, AbstractToken $previousToken): void
    {
        if ($currentToken->isOpening()) {
            $this->openContainers[] = $currentToken;

            return;
        }

        if (false === $currentToken->isClosing()) {
            throw new LogicException(
                sprintf(
                    'The token "%s" should be either an opening or a closing bracket',
                    get_class($currentToken)
                )
            );
        }

        $openContainer = array_pop($this->openContainers);
        if (null === $openContainer) {
            throw new MissingOpeningBracket($currentToken, $previousToken);
        }

        if ($currentToken::counterPart() !== get_class($openContainer)) {
            throw new MissingOpeningBracket($currentToken, $previousToken);
        }
    }
}
