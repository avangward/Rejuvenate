<?php

namespace Rejuvenate\Core\Parser\Pattern;

use Rejuvenate\Core\Action\ActionInterface;
use Rejuvenate\Core\Parser\Pattern\Matcher\MatcherInterface;

interface PatternInterface
{
    public function getMatcher(): MatcherInterface;
    /**  @return array<string,ActionInterface> */
    public function getActions(): array;
    public function setMatcher(MatcherInterface $matcher): self;
    /**  @param array<string,ActionInterface> $actions */
    public function setActions(array $actions): self;
}