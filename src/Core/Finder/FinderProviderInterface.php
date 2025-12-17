<?php

namespace Rejuvenate\Core\Finder;

use Rejuvenate\Core\Finder\Structure\File;
use Symfony\Component\Finder\Finder;

interface FinderProviderInterface
{
    public function in(string $path): Finder;
    /** @return array<string, File> */
    public function getFiles(): array;
    public function loadFiles(string $path): void;
    public function finderFileName(): string;
}