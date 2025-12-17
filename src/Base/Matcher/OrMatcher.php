<?php

namespace Rejuvenate\Base\Matcher;

use Rejuvenate\Core\Parser\Pattern\Matcher\AbstractMatcher;
use Rejuvenate\Core\Parser\Result\ParserResultCollectionInterface;

class OrMatcher extends AbstractMatcher
{
    private array $regex;
    public function __construct(...$regex)
    {
        $this->regex = $regex[0];
        $this->validateRegex($this->regex);
    }

    public function match(ParserResultCollectionInterface $collection): bool
    {
        return !empty(array_intersect($this->regex, array_unique(array_map(fn($r) => $r->getRegex(), $collection->all()))));
    }

    public function arguments(): array
    {
        return $this->regex;
    }
}