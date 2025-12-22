<?php

namespace Rejuvenate\Shopware\Twig\Rules\SW610;

use Rejuvenate\Base\Action\Replace\ReplaceInMatchAction;
use Rejuvenate\Core\Parser\Pattern\Pattern;
use Rejuvenate\Core\Rule\AbstractRule;
use Rejuvenate\Shopware\Twig\TwigAttributeRule;

#[TwigAttributeRule("twig-filters", "6.1.0")]
class FilterRules extends AbstractRule
{
    public function patterns(): array
    {
        return [
            new Pattern("~\|wordwrap~", new ReplaceInMatchAction("|u.wordwrap")),
            new Pattern("~\|truncate~", new ReplaceInMatchAction("|u.truncate")),
            new Pattern("~\|localizeddate~", new ReplaceInMatchAction("|format_date"))
        ];
    }
}