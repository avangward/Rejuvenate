<?php

namespace Rejuvenate\Core\Parser\Selector\Structure;

class SelectorResult
{
    private array $lines;
    private array $content;
    public function __construct(array $lines, array $content)
    {
        $this->lines = $lines;
        $this->content = $content;
    }

    public function getLines(): array
    {
        return $this->lines;
    }

    public function getContent(): array
    {
        return $this->content;
    }

    public function getImplodedContent(): string
    {
        return implode("\n", $this->content);
    }
}