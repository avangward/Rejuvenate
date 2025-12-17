<?php

namespace Rejuvenate\Core;

interface CollectionAccessorInterface extends \IteratorAggregate, \Countable, \ArrayAccess
{
    public function add(mixed $value): bool;
    public function all(): array;
    public function first(): mixed;
    public function last(): mixed;
}