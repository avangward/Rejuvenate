<?php

namespace Rejuvenate\Shopware\Twig\Matcher\Decorator;

use Rejuvenate\Core\Parser\Pattern\Matcher\AbstractMatcher;
use Rejuvenate\Core\Parser\Pattern\Matcher\Matcher;
use Rejuvenate\Core\Parser\Pattern\Matcher\MatcherInterface;
use Rejuvenate\Core\Parser\Result\ParserResultCollectionInterface;

class SwIncludeDecorateMatcher extends AbstractMatcher
{
    private MatcherInterface $macther;
    public function __construct(string|MatcherInterface $matcher)
    {
        $this->matcher = is_string($matcher) ? new Matcher($matcher) : $matcher;
    }

    public function match(ParserResultCollectionInterface $collection): bool
    {
        return $this->matcher->match($collection);
    }

    public function arguments(): array
    {
        return array_map(function (string $argument) {
            return '~^\\s*\\{%\\s+[a-zA-Z0-9_:]*include\\s+[\'"]' . preg_quote(substr(trim($argument), 1, -1), '~') . '[\'"].*~';
        }, $this->matcher->arguments());
    }
}