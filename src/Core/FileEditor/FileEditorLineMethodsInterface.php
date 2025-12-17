<?php

namespace Rejuvenate\Core\FileEditor;

interface FileEditorLineMethodsInterface
{
    public function isLinesExists(int $startLine, int $endLine): bool;
    public function getLines(int $startLine, int $endLine): array;
    public function getLine(int $line): string|null;
    public function removeLines(int $startLine, int $endLine): void;
    public function addInsteadLines(int $startLine, int $endLine, array $content): void;
}