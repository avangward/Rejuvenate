<?php

namespace Rejuvenate\Core\Finder;

use Rejuvenate\Core\Finder\Structure\File;
use Symfony\Component\Finder\Finder;

trait FinderProviderTrait
{
    protected array $files = [];
    public function getFiles():array {
        return $this->files;
    }

    public function in(string $path): Finder
    {
        return new Finder()->files()->name($this->finderFileName())->in($path);
    }

    public function loadFiles(string $path): void
    {
        foreach ($this->in($path) as $file) {
            $this->files[] = new File($file);
        };
    }
}