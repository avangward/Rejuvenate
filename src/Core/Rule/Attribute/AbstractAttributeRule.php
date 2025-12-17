<?php

namespace Rejuvenate\Core\Rule\Attribute;

abstract class AbstractAttributeRule
{
    public function __construct(
        public string $name,
        public string $version
    ) {}
}