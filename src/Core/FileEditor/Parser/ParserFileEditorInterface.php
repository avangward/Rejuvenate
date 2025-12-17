<?php

namespace Rejuvenate\Core\FileEditor\Parser;

use Rejuvenate\Core\FileEditor\FileEditorInterface;
use Rejuvenate\Core\Parser\Result\ParserResultCollectionInterface;
use Rejuvenate\Core\Parser\Result\ParserResultInterface;

interface ParserFileEditorInterface extends FileEditorInterface
{
    public function getParserResultCollection(): ParserResultCollectionInterface;
    /**
     * @param callable(ParserResultInterface $match, int|string $match): void $callback
    */
    public function each(callable $callback): void;
}