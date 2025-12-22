<?php

namespace Rejuvenate\Shopware\Twig;

use Rejuvenate\Core\Parser\AbstractParser;

class TwigParser extends AbstractParser
{
    public function getContainerClass(): string
    {
        return TwigRuleContainer::class;
    }

    public function finderFileName(): string
    {
        return "*.html.twig";
    }
}