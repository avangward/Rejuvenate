<?php

namespace Rejuvenate\Core\Parser\Selector;

use Rejuvenate\Core\Finder\Structure\File;
use Rejuvenate\Core\Parser\Selector\Structure\SelectorResult;
use Rejuvenate\Core\Parser\Selector\Structure\SelectorResultCollection;
use Rejuvenate\Core\Parser\Selector\Structure\SelectorSearch;

interface SelectorInterface
{
    public function getFile(): File;
    public function search(): SelectorSearch;
    public function selectAll(array $arguments): SelectorResultCollection;
    public function processSearch(array $arguments): SelectorSearch;
    public function validate(array $arguments): bool;
    public function getSelectorLines(array $arguments): array;
}