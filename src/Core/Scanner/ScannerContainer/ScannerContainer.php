<?php declare(strict_types=1);

namespace Rejuvenate\Core\Scanner\ScannerContainer;

use Rejuvenate\Core\Exception\FolderDoesntExistsException;
use Rejuvenate\Core\Exception\KernelDirectoryDoesntExistsException;
use Rejuvenate\Core\Scanner\Scanner;
use Rejuvenate\Core\Scanner\ScannerInterface;
use Rejuvenate\Core\Trait\StatableTrait;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;

class ScannerContainer implements ScannerContainerInterface
{
    use StatableTrait;
    private string $kernelDirectory;
    private string $duplicateDirectory;
    private Filesystem $fileSystem;
    private ContainerInterface $container;

    /**
     * @throws KernelDirectoryDoesntExistsException
     */
    public function __construct(ContainerInterface $container, string $kernelDirectory, string $duplicateDirectory)
    {
        $this->fileSystem = new Filesystem();
        $this->container = $container;
        $this->kernelDirectory = $kernelDirectory;
        $this->duplicateDirectory = $duplicateDirectory;

        if (!$this->fileSystem->exists($this->kernelDirectory)) {
            throw new KernelDirectoryDoesntExistsException($this->kernelDirectory);
        }

        if (!$this->fileSystem->exists($this->duplicateDirectory)) {
            $this->fileSystem->mkdir($this->duplicateDirectory, 755);
        }
    }

    public function copy(string $copyFolderName): void
    {
        $duplicateFolderPath = $this->duplicateDirectory.DIRECTORY_SEPARATOR.$copyFolderName;
        if (is_dir($duplicateFolderPath)) {
            $this->changeState($duplicateFolderPath);
            return;
        }

        $this->fileSystem->mirror($this->kernelDirectory.DIRECTORY_SEPARATOR.$copyFolderName, $duplicateFolderPath);
        $this->changeState($duplicateFolderPath);
    }

    public function getScanner(string $folderName, bool $safeDuplicate = true): ?ScannerInterface
    {
        $path = $this->kernelDirectory.DIRECTORY_SEPARATOR.$folderName;

        if (!$this->getKernelDirectoryFolders()->name($folderName)->hasResults()) {
            throw new FolderDoesntExistsException($path);
        }

        if ($safeDuplicate) {
            $this->copy($folderName);
        }

        $path = $this->changeState(null) ?? $path;

        return new Scanner($path, $this->container);
    }

    public function getKernelDirectory(): string
    {
        return $this->kernelDirectory;
    }

    public function getKernelDirectoryFolders(): Finder
    {
        return new Finder()->in($this->kernelDirectory)->depth(0)->directories();
    }
}