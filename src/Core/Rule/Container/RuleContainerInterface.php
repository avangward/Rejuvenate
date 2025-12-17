<?php declare(strict_types=1);

namespace Rejuvenate\Core\Rule\Container;

use Rejuvenate\Core\Rule\RuleInterface;

interface RuleContainerInterface
{
    public function hasByClass(string $class): bool;
    public function getRuleByClass(string $class): ?RuleInterface;
}