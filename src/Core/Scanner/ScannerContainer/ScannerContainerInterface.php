<?php declare(strict_types=1);

namespace Rejuvenate\Core\Scanner\ScannerContainer;

use Rejuvenate\Core\Scanner\ScannerInterface;
use Symfony\Component\Finder\Finder;

interface ScannerContainerInterface
{
    public function getScanner(string $folderName, bool $safeDuplicate = true): ?ScannerInterface;
    public function copy(string $copyFolderName): void;
    public function getKernelDirectory(): string;
    public function getKernelDirectoryFolders(): Finder;
}