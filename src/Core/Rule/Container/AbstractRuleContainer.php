<?php

namespace Rejuvenate\Core\Rule\Container;

use Rejuvenate\Core\CollectionAccessorInterface;
use Rejuvenate\Core\Rule\RuleInterface;

use Traversable;

abstract class AbstractRuleContainer implements RuleContainerInterface, CollectionAccessorInterface
{
    /**
     * @var array<string, RuleInterface>
     */
    private array $container = [];

    public function all(): array
    {
        return $this->container;
    }

    /** @param $value RuleInterface */
    public function add(mixed $value): bool
    {
        if ($this->hasByClass($value::class)) return false;
        $this->container[] = $value;
        return true;
    }

    public function first(): ?RuleInterface
    {
        return $this->container[0] ?? null;
    }

    public function last(): ?RuleInterface
    {
        return $this->container[count($this->container) - 1] ?? null;
    }

    public function hasByClass(string $class): bool
    {
        return array_any($this->container, fn($rule) => $rule instanceof $class);
    }

    public function getIterator(): Traversable
    {
        return new \ArrayIterator($this->container);
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    public function offsetGet(mixed $offset): RuleInterface|null
    {
        return $this->container[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (!($value instanceof RuleInterface) || $offset) return;
        $this->container[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        if (isset($this->container[$offset])) unset($this->container[$offset]);
    }

    public function count(): int
    {
        return count($this->container);
    }

    public function getRuleByClass(string $class): ?RuleInterface
    {
        return array_find($this->container, fn($rule) => $rule instanceof $class);
    }
}