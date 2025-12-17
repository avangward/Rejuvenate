<?php

namespace Rejuvenate\Core\Parser\Selector\Structure;

class SelectorSearch
{
    private $startTag;
    private $endTag;
    public function __construct(string $startTag, string $endTag)
    {
        $this->startTag = $startTag;
        $this->endTag = $endTag;
    }

    public function getStartTag(): string
    {
        return $this->startTag;
    }

    public function getEndTag(): string
    {
        return $this->endTag;
    }
}