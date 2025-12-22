<?php

namespace Rejuvenate\Shopware\Twig;

use Rejuvenate\Core\Rule\CompilerPass\AbstractCompilerPass;

class TwigCompilerPass extends AbstractCompilerPass
{
    public function __construct()
    {
        parent::__construct(TwigRuleContainer::class, TwigAttributeRule::class);
    }
}