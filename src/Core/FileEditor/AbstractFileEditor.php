<?php declare(strict_types=1);

namespace Rejuvenate\Core\FileEditor;

use Rejuvenate\Core\Finder\Structure\File;

abstract class AbstractFileEditor implements FileEditorInterface
{
    private FileEditorOperation|null $lastOperation = null;
    private File $file;
    private int $lineOffset = 0;
    public function __construct(File $file)
    {
        $this->file = $file;
    }

    public function getFile(): File
    {
        return $this->file;
    }

    public function edit(string $content): self
    {
        $this->file->setContent(explode("\n", $content));

        $this->lastOperation = new FileEditorOperation(0, $content, "edit");

        return $this;
    }

    public function replace(int $line, string $content): self
    {
        $line--;
        $fileContent = $this->file->getContent();
        if (!isset($fileContent[$line])) return $this;

        $explodedContent = explode("\n", $content);

        for ($i = $line; $i < $line + count($explodedContent); $i++) {
            if ($i == $line) {
                $fileContent[$line] = $explodedContent[$i - $line];
                continue;
            }

            array_splice($fileContent, $i, 0, $explodedContent[$i - $line]);
        }

        $this->file->setContent($fileContent);

        $this->lastOperation = new FileEditorOperation($line, $content, "replace");

        return $this;
    }

    public function remove(int $line): FileEditorInterface
    {
        $line--;
        $content = $this->file->getContent();
        if (!isset($content[$line])) return $this;
        unset($content[$line]);

        $this->file->setContent($content);

        $this->lastOperation = new FileEditorOperation($line, "", "remove");

        return $this;
    }

    public function add(int $line, string $content): FileEditorInterface
    {
        $fileContent = $this->file->getContent();
        array_splice($fileContent, $line + $this->lineOffset, 0, explode("\n", $content));
        $this->lineOffset += count(explode("\n", $content));
        $this->file->setContent($fileContent);

        $this->lastOperation = new FileEditorOperation($line + $this->lineOffset, $content, "add");

        return $this;
    }

    public function clear(): FileEditorInterface
    {
        $this->edit("");

        $this->lastOperation = new FileEditorOperation(0, "", "clear");

        return $this;
    }

    public function save(): File
    {
        return $this->saveIn($this->file->getPath());
    }

    public function saveIn(string $path): File
    {
        $content = $this->file->getContent();
        if ($path != $this->file->getPath()) {
            file_put_contents($path, implode("\n", $content));
            $this->file->setContent($this->file->getOldContent());
            return new File(new \SplFileInfo($path));
        }

        $this->file->setContent($content);
        $this->file->save();
        return $this->file;
    }

    public function getLines(int $startLine, int $endLine): array
    {
        $lines = [];
        $content = $this->file->getContent();

        if (!$this->isLinesExists($startLine, $endLine)) return [];

        for ($i = $startLine; $i <= $endLine; $i++) {
            $lines[] = $content[$i];
        }

        return $lines;
    }

    public function getLine(int $line): string|null
    {
        $lines = $this->getLines($line, $line);
        return empty($lines) ? null : $lines[0];
    }

    public function removeLines(int $startLine, int $endLine): void
    {
        $content = $this->file->getContent();
        if (!$this->isLinesExists($startLine, $endLine)) return;

        for ($i = $startLine; $i <= $endLine; $i++) {
            unset($content[$i]);
        }

        $this->file->setContent($content);
    }

    public function isLinesExists(int $startLine, int $endLine): bool
    {
        $content = $this->file->getContent();
        return isset($content[$startLine]) && isset($content[$endLine]);
    }

    public function addInsteadLines(int $startLine, int $endLine, array $content): void
    {
        $lines = $this->file->getContent();

        if (!$this->isLinesExists($startLine, $endLine)) {
            return;
        }

        $length = $endLine - $startLine + 1;
        array_splice($lines, $startLine, $length, $content);

        $this->file->setContent($lines);
    }

    public function has(string $content): bool
    {
        return str_contains($this->file->getStringContent(), $content);
    }

    public function getLastOperation(): FileEditorOperation|null
    {
        return $this->lastOperation;
    }

    public function getOffSet(): int
    {
        return $this->lineOffset;
    }
}