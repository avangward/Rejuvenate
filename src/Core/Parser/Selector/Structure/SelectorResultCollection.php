<?php

namespace Rejuvenate\Core\Parser\Selector\Structure;

use Rejuvenate\Core\CollectionAccessorInterface;

class SelectorResultCollection implements CollectionAccessorInterface
{
    /** @var array<string, SelectorResult> */
    private array $results = [];

    /** @return array<string, SelectorResult> */
    public function all(): array
    {
        return $this->results;
    }

    /** @param $value SelectorResult */
    public function add(mixed $value): bool
    {
        $this->results[] = $value;
        return true;
    }

    public function first(): ?SelectorResult
    {
        return $this->results[0] ?? null;
    }

    public function last(): ?SelectorResult
    {
        return $this->results[count($this->results) - 1] ?? null;
    }

    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->results);
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->results[$offset]);
    }

    public function offsetGet(mixed $offset): SelectorResult|null
    {
        return $this->results[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (!($value instanceof SelectorResult) || $offset) return;
        $this->results[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        if (isset($this->results[$offset])) unset($this->results[$offset]);
    }

    public function count(): int
    {
        return count($this->results);
    }
}