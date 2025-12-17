<?php

namespace Rejuvenate\Core\Parser\Pattern\Matcher;

use Rejuvenate\Core\Parser\Result\ParserResultCollectionInterface;

class Matcher extends AbstractMatcher
{
    public function __construct(private string $regex) {
        $this->validateRegex($regex);
    }

    public function match(ParserResultCollectionInterface $collection): bool
    {
        return true;
    }

    public function arguments(): array
    {
        return [$this->regex];
    }
}