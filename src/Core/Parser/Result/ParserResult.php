<?php declare(strict_types=1);

namespace Rejuvenate\Core\Parser\Result;

use Rejuvenate\Core\Finder\Structure\File;

class ParserResult implements ParserResultInterface
{
    private string $match;
    private int $offSet;
    private int $line;
    private string $contentLine;
    private string $regex;
    public function __construct(array $match, File $file, string $regex) {

        $this->offSet = $match[1];
        $this->match = $match[0];

        $this->regex = $regex;

        $this->line = substr_count($file->getStringContent(), "\n", 0, $this->offSet) + 1;

        $lines = $file->getContent();
        $lineNumber = $this->line - 1;
        $this->contentLine =  $lines[$lineNumber] ?? '';
    }

    public function getLine(): int
    {
        return $this->line;
    }

    public function getRegex(): string
    {
        return $this->regex;
    }

    public function getContentLine(): string
    {
        return $this->contentLine;
    }

    public function getMatch(): string
    {
        return $this->match;
    }

    public function getOffSet(): int
    {
        return $this->offSet;
    }

    public function getTrimContentLine(): string
    {
        return trim($this->contentLine);
    }
}