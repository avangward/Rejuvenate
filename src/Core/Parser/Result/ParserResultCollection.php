<?php declare(strict_types=1);

namespace Rejuvenate\Core\Parser\Result;

use Rejuvenate\Core\CollectionAccessorInterface;
use Rejuvenate\Core\Finder\Structure\File;
use Rejuvenate\Core\Parser\Pattern\Matcher\MatcherInterface;

class ParserResultCollection implements ParserResultCollectionInterface, CollectionAccessorInterface
{
    /** @var array<string, ParserResult>  */
    private array $results = [];
    private File $file;
    private MatcherInterface $matcher;

    public function __construct(File $file, MatcherInterface $matcher)
    {
        $this->file = $file;
        $this->matcher = $matcher;
    }

    public function all(): array
    {
        return $this->results;
    }

    public function first(): ParserResultInterface|null
    {
        return $this->results[0] ?? null;
    }

    public function last(): ParserResultInterface|null
    {
        return $this->results[count($this->results) - 1] ?? null;
    }

    /** @param $value ParserResultInterface */
    public function add(mixed $value): bool
    {
        $this->results[] = $value;
        return true;
    }

    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->results);
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->results[$offset]);
    }

    public function offsetGet(mixed $offset): ParserResultInterface|null
    {
        return $this->results[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (!($value instanceof ParserResultInterface) || $offset) return;
        $this->results[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        for ($i = 0; $i < $this->count(); $i++) {
            if ($i === $offset) {
                unset($this->results[$i]);
            }
        }
    }

    public function count(): int
    {
        return count($this->results);
    }

    public function getFile(): File
    {
        return $this->file;
    }

    public function getMatcher(): MatcherInterface {
        return $this->matcher;
    }
}