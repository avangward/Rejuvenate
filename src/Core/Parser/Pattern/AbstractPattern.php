<?php

namespace Rejuvenate\Core\Parser\Pattern;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\Parser\Pattern\Matcher\Matcher;
use Rejuvenate\Core\Parser\Pattern\Matcher\MatcherInterface;

abstract class AbstractPattern implements PatternInterface
{
    private MatcherInterface $matcher;
    private array $actions = [];
    /** @param ActionInterface[] $actions */
    public function __construct(MatcherInterface|string $matcher, ActionInterface|array $actions) {
        $this->matcher = $this->convertToMatcher($matcher);
        $this->actions = $this->convertToActions($actions);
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

    private function convertToMatcher(string|MatcherInterface $matcher): MatcherInterface
    {
        if ($matcher instanceof MatcherInterface) {
            return $matcher;
        } else {
            return new Matcher($matcher);
        }
    }

    private function convertToActions(array|ActionInterface $action): array
    {
        if ($action instanceof ActionInterface) {
            return [$action];
        }

        return $action;
    }
}