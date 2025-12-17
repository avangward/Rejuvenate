<?php declare(strict_types=1);

namespace Rejuvenate\Core\FileEditor\Parser;

use Rejuvenate\Core\FileEditor\AbstractFileEditor;
use Rejuvenate\Core\Parser\Result\ParserResultCollectionInterface;

class ParserFileEditor extends AbstractFileEditor implements ParserFileEditorInterface
{
    private ParserResultCollectionInterface $parserResultCollection;
    public function __construct(ParserResultCollectionInterface $parserResultCollection)
    {
        parent::__construct($parserResultCollection->getFile());
        $this->parserResultCollection = $parserResultCollection;
    }

    public function getParserResultCollection(): ParserResultCollectionInterface
    {
        return $this->parserResultCollection;
    }

    public function each(callable $callback): void
    {
        foreach ($this->parserResultCollection as $key => $match) {
            $callback($match, $key);
        }
    }
}