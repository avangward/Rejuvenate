<?php

namespace Rejuvenate\Core\Rule;

use Rejuvenate\Core\Parser\Pattern\PatternInterface;

interface RuleInterface
{
    /**
     *@return array<string, PatternInterface>
     */
    public function patterns(): array;

    public function getName(): string;
    public function setName(string $name): void;
    public function getVersion(): string;
    public function setVersion(string $version): void;
}