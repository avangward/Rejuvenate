<?php declare(strict_types=1);

namespace Rejuvenate\Core\Parser\Result;

use Rejuvenate\Core\Finder\Structure\File;
use Rejuvenate\Core\Parser\Pattern\Matcher\MatcherInterface;

interface ParserResultCollectionInterface
{
    public function getFile(): File;
    public function getMatcher(): MatcherInterface;
}