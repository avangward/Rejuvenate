<?php

namespace Rejuvenate\Core\FileEditor;

class FileEditorOperation
{
    public function __construct(
        private int $line,
        private string $content,
        private string $operationName
    ) {}

    public function getLine(): int
    {
        return $this->line;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getOperationName(): string
    {
        return $this->operationName;
    }
}