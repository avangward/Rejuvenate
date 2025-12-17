<?php

namespace Rejuvenate\Core\Parser\Pattern\Matcher;

use Rejuvenate\Core\Parser\Result\ParserResultCollectionInterface;

interface MatcherInterface
{
    public function match(ParserResultCollectionInterface $collection): bool;
    public function validateRegex(string|array $regex): bool;
    public function arguments(): array;
}