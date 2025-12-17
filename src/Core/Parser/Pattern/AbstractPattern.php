<?php

namespace Rejuvenate\Core\Parser\Pattern;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\Parser\Pattern\Matcher\MatcherInterface;

abstract class AbstractPattern implements PatternInterface
{
    private MatcherInterface $matcher;
    private array $actions = [];
    /** @param ActionInterface[] $actions */
    public function __construct(MatcherInterface $matcher, array $actions) {
        $this->matcher = $matcher;
        $this->actions = $actions;
    }

    public function getMatcher(): MatcherInterface
    {
        return $this->matcher;
    }

    public function setMatcher(MatcherInterface $matcher): self
    {
        $this->matcher = $matcher;
        return $this;
    }

    public function getActions(): array
    {
        return $this->actions;
    }

    public function setActions(array $actions): self
    {
        $this->actions = $actions;
    }
}