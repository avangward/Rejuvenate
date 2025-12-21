<?php declare(strict_types=1);

namespace Rejuvenate\Core\FileEditor;

use Rejuvenate\Core\Finder\Structure\File;

interface FileEditorInterface extends FileEditorLineMethodsInterface
{
    public function getFile(): File;
    public function edit(string $content): self;
    public function replace(int $line, string $content): self;
    public function remove(int $line): self;
    public function add(int $line, string $content): self;
    public function clear(): self;
    public function save(): File;
    public function saveIn(string $path): File;
    public function has(string $content): bool;
    public function getLastOperation(): FileEditorOperation|null;
    public function getOffSet(): int;
}