<?php

namespace Rejuvenate\Core\Parser\Selector;

use Rejuvenate\Core\Exception\SelectorValidateException;
use Rejuvenate\Core\Finder\Structure\File;
use Rejuvenate\Core\Parser\Selector\Structure\SelectorResult;
use Rejuvenate\Core\Parser\Selector\Structure\SelectorResultCollection;
use Rejuvenate\Core\Parser\Selector\Structure\SelectorSearch;

abstract class AbstractSelector implements SelectorInterface
{
    private File $file;
    private SelectorSearch $pattern;
    public function __construct(File $file)
    {
        $this->file = $file;
        $this->pattern = $this->search();
    }

    public function getFile(): File
    {
        return $this->file;
    }

    /**
     * @throws SelectorValidateException
     */
    public function processSearch(array $arguments): SelectorSearch
    {
        if (!$this->validate($arguments)) {
            throw new SelectorValidateException($arguments, static::class);
        }

        $startPattern = $this->pattern->getStartTag();
        $endPattern = $this->pattern->getEndTag();

        foreach ($arguments as $key => $value) {
            $startPattern = str_replace($key, $value, $startPattern);
            $endPattern = str_replace($key, $value, $endPattern);
        }

        return new SelectorSearch($startPattern, $endPattern);
    }

    /**
     * @throws SelectorValidateException
     */
    public function getSelectorLines(array $arguments): array
    {
        $completedSearch = $this->processSearch($arguments);
        $otherSearchs = $this->processSearch(array_map(fn($item) => "[a-zA-Z0-9_-]+", $arguments));

        $content = $this->file->getContent();
        $selectedContent = [];
        $stackOfOtherBlocksInBlock = [];

        $startLine = $endLine = -1;
        foreach ($content as $line => $lineContent) {
            if (($startLine == -1 && $endLine == -1) && (preg_match($completedSearch->getStartTag(), $lineContent) && preg_match($completedSearch->getEndTag(), $lineContent))) {
                $selectedContent[] = [$line, $line];
                $startLine = $endLine = -1;
                continue;
            }

            if ($startLine == -1 && preg_match($completedSearch->getStartTag(), $lineContent)) {
                $startLine = $line;
                continue;
            }

            if ($startLine != -1 && preg_match($otherSearchs->getStartTag(), $lineContent, $matches)) {
                $stackOfOtherBlocksInBlock[] = true;
                continue;
            }

            if ($endLine == -1 && $startLine != -1 && preg_match($completedSearch->getEndTag(), $lineContent)) {
                if (count($stackOfOtherBlocksInBlock) == 0) $endLine = $line;
                array_pop($stackOfOtherBlocksInBlock);
            }

            if ($startLine != -1 && $endLine != -1) {
                $selectedContent[] = [$startLine, $endLine];
                $startLine = $endLine = -1;
            }
        }

        return $selectedContent;
    }

    /**
     * @throws SelectorValidateException
     */
    public function selectAll(array $arguments): SelectorResultCollection
    {
        $fileContent = $this->getFile()->getContent();
        $lines = $this->getSelectorLines($arguments);

        $collection = new SelectorResultCollection();
        foreach ($lines as $key => $line) {
            $content = [];
            for ($i = $line[0]; $i <= $line[1]; $i++) {
                $content[] = $fileContent[$i];
            }

            $collection->add(new SelectorResult($line, $content));
        }

        return $collection;
    }
}