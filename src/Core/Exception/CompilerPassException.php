<?php

namespace Rejuvenate\Core\Exception;

use Rejuvenate\Core\Rule\RuleInterface;

class CompilerPassException extends \Exception
{
    const PATTERN = "[ Rejuvenate|CompilerPass ] Class {{ name }} is not implemented by: {{ ruleClass }}";
    public function __construct(string $name)
    {
        parent::__construct(str_replace(["{{ name }}", "{{ ruleClass }}"], [$name, RuleInterface::class], static::PATTERN));
    }
}